<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;

class NotificationService
{
    public function sendOtp(User $user, string $code): void
    {
        // TODO: Implement GraphMail sending logic
    }

    public function orderStatusUpdated(Order $order): void
    {
        // TODO: Implement order status notification logic
    }
}
