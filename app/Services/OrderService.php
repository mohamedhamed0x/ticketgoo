<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private PaymentService $paymentService,
        private PromoCodeService $promoCodeService,
        private NotificationService $notificationService,
    ) {}

    public function createFromCart(
        Event $event,
        array $cart,
        array $contactInfo,
        ?int $promoId,
        User $user
    ): Order {
        return DB::transaction(function () use ($event, $cart, $contactInfo, $promoId, $user) {
            $tickets = Ticket::whereIn('id', array_keys($cart))->get();
            $total = $this->calculateTotal($tickets, $cart);
            $discount = $this->promoCodeService->applyDiscount($promoId, $total);

            $order = Order::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'promo_code_id' => $discount->promoCodeId,
                'status' => 'in_review',
                'pay_status' => 'unpaid',
                'total' => $total,
                'discount' => $discount->amount,
                'final_total' => $total - $discount->amount,
                ...$contactInfo,
            ]);

            foreach ($tickets as $ticket) {
                // Ensure cart exists
                $quantity = $cart[$ticket->id];
                $order->tickets()->create([
                    'ticket_id' => $ticket->id,
                    'quantity' => $quantity,
                    'unit_price' => $ticket->final_price ?? $ticket->price,
                    'total_price' => ($ticket->final_price ?? $ticket->price) * $quantity,
                ]);
            }

            $order->statusNotes()->create(['status' => 'in_review']);

            return $order;
        });
    }

    public function updateStatus(Order $order, string $status, ?string $note = null): void
    {
        DB::transaction(function () use ($order, $status, $note) {
            $order->update(['status' => $status, 'status_note' => $note]);
            $order->statusNotes()->create(['status' => $status, 'note' => $note]);
        });

        $this->notificationService->orderStatusUpdated($order);
    }

    private function calculateTotal(Collection $tickets, array $cart): float
    {
        return $tickets->sum(fn($ticket) => ($ticket->final_price ?? $ticket->price) * ($cart[$ticket->id] ?? 0));
    }
}
