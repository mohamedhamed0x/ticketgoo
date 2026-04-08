<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PromoCode;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function markOrderPaid(Order $order, $session): bool
    {
        if ($order->pay_status === 'paid') {
            return false;
        }

        $order->update([
            'pay_status' => 'paid',
            'stripe_transaction_id' => data_get($session, 'payment_intent'),
        ]);

        if ($order->promo_code_id) {
            PromoCode::whereKey($order->promo_code_id)->increment('used');
        }

        $order->statusNotes()->create([
            'status' => $order->status,
            'note' => 'Payment confirmed via Stripe.',
        ]);

        $this->sendConfirmationEmail($order);

        return true;
    }

    public function markOrderFailed(Order $order, string $reason): void
    {
        Log::warning('Order payment verification failed', [
            'order_id' => $order->id,
            'reason' => $reason,
        ]);

        $order->statusNotes()->create([
            'status' => $order->status,
            'note' => 'Payment verification failed: '.$reason,
        ]);
    }

    private function sendConfirmationEmail(Order $order): void
    {
        if (!$order->email) {
            return;
        }

        \App\Jobs\SendOrderConfirmationEmailJob::dispatch($order);
    }
}
