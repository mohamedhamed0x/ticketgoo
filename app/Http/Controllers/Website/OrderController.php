<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    /**
     * Display a listing of the authenticated user's orders.
     */
    public function index(Request $request)
    {
        $orders = Order::with([
                'event.league',
                'event.team1',
                'event.team2',
                'event.stadium',
                'tickets.ticket',
            ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('website.tickets-history', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['event.league', 'event.team1', 'event.team2', 'event.stadium', 'tickets.ticket', 'statusNotes', 'promoCode']);

        $tickets = $order->tickets->map(function ($orderTicket) {
            $ticket = $orderTicket->ticket;
            $ticket->quantity = $orderTicket->quantity;
            $ticket->total_price = $orderTicket->total_price;
            $ticket->final_price = $orderTicket->unit_price;
            return $ticket;
        });

        return view('website.order-status', [
            'order' => $order,
            'tickets' => $tickets,
            'total' => $order->total,
            'currencyCode' => $order->event->currency_code,
            'promoCode' => $order->promoCode?->code,
            'discount' => $order->discount,
            'finalTotal' => $order->final_total,
        ]);
    }

    public function downloadTicket(Order $order): StreamedResponse
    {
        $this->authorize('view', $order);

        if (! $order->hasTicketFile() || ! Storage::disk('public')->exists($order->ticket_file_path)) {
            abort(404);
        }

        $downloadName = $order->ticket_file_name ?: basename($order->ticket_file_path);

        return Storage::disk('public')->download($order->ticket_file_path, $downloadName);
    }
}

