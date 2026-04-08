<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaidCheckoutService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

class PaymentCallbackController extends Controller
{
    public function verify(Request $request, PaymentService $paymentService, PaidCheckoutService $paidCheckoutService): RedirectResponse
    {
        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:255', 'regex:/^(cs_(test|live)_[A-Za-z0-9_]+|\{CHECKOUT_SESSION_ID\})$/'],
            'order' => ['nullable', 'integer'],
            'token' => ['nullable', 'string', 'max:80', 'alpha_num'],
        ]);

        $orderId = (int) ($validated['order'] ?? 0);
        $checkoutToken = trim((string) ($validated['token'] ?? ''));
        $sessionId = trim((string) ($validated['session_id'] ?? ''));

        if ($sessionId === '{CHECKOUT_SESSION_ID}' && $checkoutToken !== '') {
            $fallbackSessionId = (string) data_get($paidCheckoutService->getCheckout($checkoutToken), 'stripe_session_id', '');
            if ($fallbackSessionId !== '') {
                $sessionId = $fallbackSessionId;
            }
        }

        if ($orderId <= 0 && $checkoutToken === '') {
            return redirect()->route('home')
                ->with('error', __('Invalid payment callback.'));
        }

        if ($sessionId === '' || $sessionId === '{CHECKOUT_SESSION_ID}') {
            if ($orderId > 0) {
                $order = Order::find($orderId);
                if ($order) {
                    return redirect()->route('orders.payment-failed', $order)
                        ->with('error', __('We could not verify your payment. Please try again from your orders page.'));
                }
            }

            return redirect()->route('home')
                ->with('error', __('We could not verify your payment. Please try again from your orders page.'));
        }

        try {
            Stripe::setApiKey((string) config('services.stripe.secret'));
            $session = StripeSession::retrieve($sessionId);

            if ($orderId > 0) {
                $order = Order::findOrFail($orderId);

                if (! $request->user()) {
                    return redirect()->route('website.login')
                        ->with('error', __('Please sign in to continue payment verification.'));
                }

                abort_if($order->user_id !== auth()->id(), 403);

                $metadataOrderId = (string) data_get($session, 'metadata.order_id', '');
                if ($metadataOrderId !== '' && $metadataOrderId !== (string) $order->id) {
                    $paymentService->markOrderFailed($order, 'Session metadata mismatch.');

                    return redirect()->route('payment.status', $order)
                        ->with('error', __('Invalid payment session.'));
                }

                if ($session->payment_status === 'paid') {
                    $paymentService->markOrderPaid($order, $session);

                    session()->forget(['cart', 'cart_event_id', 'promo']);

                    return redirect()->route('orders.show', $order)
                        ->with('success', __('Payment confirmed successfully.'));
                }

                $paymentService->markOrderFailed($order, 'Stripe status: ' . $session->payment_status);

                return redirect()->route('orders.payment-failed', $order)
                    ->with('error', __('Payment is not completed.'));
            }

            $metadataToken = trim((string) data_get($session, 'metadata.checkout_token', ''));
            if ($metadataToken !== '' && ! hash_equals($metadataToken, $checkoutToken)) {
                $paidCheckoutService->markCheckoutFailed($checkoutToken, 'Checkout token metadata mismatch.');

                return redirect()->route('home')
                    ->with('error', __('Invalid payment session.'));
            }

            if ($session->payment_status !== 'paid') {
                $paidCheckoutService->markCheckoutFailed($checkoutToken, 'Stripe status: ' . $session->payment_status);

                $eventId = (int) data_get($session, 'metadata.event_id', 0);
                if ($eventId > 0) {
                    return redirect()->route('ticket.contact-info', ['event' => $eventId])
                        ->with('error', __('Payment is not completed.'));
                }

                return redirect()->route('home')
                    ->with('error', __('Payment is not completed.'));
            }

            $paidCheckoutService->markCheckoutPaid($checkoutToken, $session);
            $order = $paidCheckoutService->finalizePaidCheckout($checkoutToken, $request->user());

            if ($request->user()) {
                session()->forget(['cart', 'cart_event_id', 'promo', 'paid_checkout_token', 'paid_checkout_email']);

                if ($order) {
                    return redirect()->route('orders.show', $order)
                        ->with('success', __('Payment confirmed successfully.'));
                }

                return redirect()->route('website.tickets-history')
                    ->with('error', __('Payment succeeded but we could not prepare your order yet. Please contact support.'));
            }

            $request->session()->put('paid_checkout_token', $checkoutToken);
            $checkoutEmail = (string) data_get($session, 'customer_details.email', data_get($session, 'metadata.checkout_email', ''));
            $request->session()->put('paid_checkout_email', $checkoutEmail);
            $request->session()->forget(['cart', 'cart_event_id', 'promo']);

            $loginParams = [
                'checkout_paid' => 1,
                'checkout_token' => $checkoutToken,
            ];

            if ($order) {
                $loginParams['order'] = (int) $order->id;
            }

            if ($checkoutEmail !== '') {
                $loginParams['checkout_email'] = $checkoutEmail;
            }

            return redirect()->route('website.login', $loginParams)
                ->with('checkout_paid_requires_login', true)
                ->with('success', __('Payment completed successfully. Sign in to track your order.'));
        } catch (ApiErrorException $e) {
            Log::error('Stripe session retrieval failed', [
                'order_id' => $orderId > 0 ? $orderId : null,
                'checkout_token' => $checkoutToken !== '' ? $checkoutToken : null,
                'session_id' => $sessionId,
                'error' => $e->getMessage(),
            ]);

            if ($orderId > 0) {
                $order = Order::find($orderId);
                if ($order) {
                    return redirect()->route('orders.payment-failed', $order)
                        ->with('error', __('We could not verify your payment. If you were charged, contact support.'));
                }
            }

            return redirect()->route('home')
                ->with('error', __('We could not verify your payment. If you were charged, contact support.'));
        } catch (\Throwable $e) {
            Log::error('Unexpected payment verification error', [
                'order_id' => $orderId > 0 ? $orderId : null,
                'checkout_token' => $checkoutToken !== '' ? $checkoutToken : null,
                'session_id' => $sessionId,
                'error' => $e->getMessage(),
            ]);

            if ($orderId > 0) {
                $order = Order::find($orderId);
                if ($order) {
                    return redirect()->route('orders.payment-failed', $order)
                        ->with('error', __('Unable to verify payment right now. Please try again later.'));
                }
            }

            return redirect()->route('home')
                ->with('error', __('Unable to verify payment right now. Please try again later.'));
        }
    }

    public function status(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->pay_status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('success', __('Payment confirmed successfully.'));
        }

        return redirect()->route('orders.payment-failed', $order);
    }

    public function success(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        return redirect()->route('orders.show', $order)
            ->with('success', __('Payment confirmed successfully.'));
    }

    public function failed(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->pay_status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('success', __('Payment confirmed successfully.'));
        }

        $order->load(['event.team1', 'event.team2', 'event.stadium']);

        return view('website.payment-failed', ['order' => $order]);
    }

    public function retry(Order $order): RedirectResponse
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->pay_status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('success', __('Payment already confirmed for this order.'));
        }

        if (!config('services.stripe.secret')) {
            return back()->with('error', __('Payment gateway is not configured.'));
        }

        $order->loadMissing(['tickets.ticket']);

        try {
            Stripe::setApiKey((string) config('services.stripe.secret'));

            $lineItems = $order->tickets
                ->filter(fn ($orderTicket) => $orderTicket->ticket)
                ->map(function ($orderTicket) {
                    return [
                        'price_data' => [
                            'currency' => strtolower($orderTicket->ticket->currency_code ?? 'usd'),
                            'product_data' => [
                                'name' => $orderTicket->ticket->display_name,
                            ],
                            'unit_amount' => (int) round($orderTicket->unit_price * 100),
                        ],
                        'quantity' => $orderTicket->quantity,
                    ];
                })
                ->values()
                ->all();

            if (empty($lineItems)) {
                return back()->with('error', __('No tickets found for this order.'));
            }

            $successUrl = route('payment.verify', ['order' => $order->id]);
            $successUrl .= (str_contains($successUrl, '?') ? '&' : '?') . 'session_id={CHECKOUT_SESSION_ID}';

            $session = StripeSession::create([
                'line_items' => $lineItems,
                'mode' => 'payment',
                'metadata' => [
                    'order_id' => (string) $order->id,
                ],
                'success_url' => $successUrl,
                'cancel_url' => route('orders.payment-failed', ['order' => $order->id]),
            ]);

            return redirect()->away($session->url);
        } catch (\Throwable $e) {
            Log::error('Retry payment session creation failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('Could not start payment retry. Please try again.'));
        }

    }
}
