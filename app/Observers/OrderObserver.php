<?php

namespace App\Observers;

use App\Jobs\SendOrderStatusChangedEmailJob;
use App\Models\Order;

class OrderObserver
{
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $previousStatus = (string) $order->getOriginal('status');
        $currentStatus = (string) $order->status;

        if ($previousStatus === $currentStatus) {
            return;
        }

        SendOrderStatusChangedEmailJob::dispatch(
            $order,
            $previousStatus,
            $currentStatus,
            (string) ($order->status_note ?? '')
        );
    }
}
