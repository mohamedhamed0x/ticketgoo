<?php

namespace App\Services;

use App\Models\Ticket;

class CartService
{
    public function add(int $ticketId, int $quantity, int $eventId): array
    {
        $ticket = Ticket::findOrFail($ticketId);
        $cart = session('cart', []);
        $currentEventId = session('cart_event_id');

        if ($currentEventId && $currentEventId !== $eventId) {
            $cart = [];
        }

        $available = $ticket->available_tickets ?? $ticket->max_tickets ?? 4;
        $quantity = min($quantity, $available);

        if ($quantity <= 0) {
            unset($cart[$ticketId]);
        } else {
            $cart[$ticketId] = $quantity;
        }

        session(['cart' => $cart, 'cart_event_id' => $eventId]);

        return ['cart' => $cart, 'quantity' => $quantity, 'available' => $available];
    }

    public function clear(): void
    {
        session()->forget(['cart', 'cart_event_id', 'promo']);
    }

    public function getCart(): array
    {
        return session('cart', []);
    }

    public function getEventId(): ?int
    {
        return session('cart_event_id');
    }

    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }
}
