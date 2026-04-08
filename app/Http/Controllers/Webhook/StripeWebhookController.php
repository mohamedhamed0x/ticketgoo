<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\PaidCheckoutService;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function handle(Request $request, PaymentService $paymentService, PaidCheckoutService $paidCheckoutService): JsonResponse
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('Stripe-Signature');
        $secret = (string) config('services.stripe.webhook_secret');

        if ($secret === '') {
            Log::error('Stripe webhook secret is not configured.');
            return response()->json(['message' => 'Webhook is not configured'], 500);
        }

        try {
            $event = Webhook::constructEvent($payload, $signature, $secret);
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            Log::warning('Invalid Stripe webhook payload/signature', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Invalid webhook'], 400);
        }

        $eventType = (string) ($event->type ?? '');
        $session = $event->data->object ?? null;
        $orderId = (int) data_get($session, 'metadata.order_id');
        $checkoutToken = trim((string) data_get($session, 'metadata.checkout_token', ''));

        if ($orderId <= 0 && $checkoutToken === '') {
            return response()->json(['received' => true]);
        }

        if ($orderId > 0) {
            $order = Order::find($orderId);
            if (!$order) {
                Log::warning('Stripe webhook order not found', [
                    'order_id' => $orderId,
                    'event_type' => $eventType,
                ]);

                return response()->json(['received' => true]);
            }

            if (in_array($eventType, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
                $paymentService->markOrderPaid($order, $session);
            }

            if ($eventType === 'checkout.session.expired') {
                $paymentService->markOrderFailed($order, 'Checkout session expired.');
            }

            return response()->json(['received' => true]);
        }

        if (in_array($eventType, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            $paidCheckoutService->markCheckoutPaid($checkoutToken, $session);

            $checkoutPayload = $paidCheckoutService->getCheckout($checkoutToken);
            $authUserId = (int) data_get($checkoutPayload, 'authenticated_user_id', 0);
            $preferredUser = null;

            if ($authUserId > 0) {
                $preferredUser = User::find($authUserId);
            }

            $paidCheckoutService->finalizePaidCheckout($checkoutToken, $preferredUser);
        }

        if ($eventType === 'checkout.session.expired') {
            $paidCheckoutService->markCheckoutFailed($checkoutToken, 'Checkout session expired.');
        }

        return response()->json(['received' => true]);
    }
}
