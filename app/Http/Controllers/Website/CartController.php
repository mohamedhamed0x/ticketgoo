<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{

    public function add(Request $request)
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $ticket = Ticket::withSum([
                'orderTickets as ordered_quantity' => fn ($q) => $q
                    ->whereHas('order', fn ($q) => $q->where('status', '!=', 'rejected')->where('pay_status', '!=', 'refunded')),
            ], 'quantity')->find($data['ticket_id']);

            if (!$ticket || $ticket->is_sold_out) {
                return response()->json([
                    'message' => __('Ticket is no longer available.'),
                ], 422);
            }

            $cart = session()->get('cart', []);
            $cartEventId = session('cart_event_id');

            // Clear cart if adding ticket from a different event
            if ($cartEventId && $cartEventId !== $ticket->event_id) {
                $cart = [];
            }

            $ticketId = (int) $data['ticket_id'];
            $quantity = (int) $data['quantity'];

            $available = $ticket->max_tickets === null
                ? null
                : max((int) $ticket->max_tickets - (int) ($ticket->ordered_quantity ?? 0), 0);

            if ($available !== null && $quantity > $available) {
                return response()->json([
                    'message' => __('Requested quantity is not available.'),
                ], 422);
            }

            if ($quantity === 0) {
                unset($cart[$ticketId]);
            } else {
                $cart[$ticketId] = $quantity;
            }

            session(['cart' => $cart, 'cart_event_id' => $ticket->event_id]);

            return response()->json([
                'message' => __('Ticket added to cart'),
                'cart' => $cart,
                'quantity' => $cart[$ticketId] ?? 0,
                'available' => $available,
            ]);
        } catch (\Throwable $e) {
            Log::error('Cart add failed', [
                'ticket_id' => $data['ticket_id'] ?? null,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => __('Something went wrong. Please try again.'),
            ], 500);
        }
    }
}
