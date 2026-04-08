<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public $categories;
    public int $totalTickets;

    public function __construct(Order $order)
    {
        $this->order = $order->loadMissing(['event', 'tickets.ticket', 'user']);
        $this->categories = $this->order->tickets
            ->map(fn ($orderTicket) => $orderTicket->ticket?->display_name ?? $orderTicket->ticket?->description)
            ->filter()
            ->unique()
            ->values();
        $this->totalTickets = (int) $this->order->tickets->sum('quantity');
    }

    public function build()
    {
        $subject = 'Your Ticketgoo Order Confirmation – # : ' . $this->order->id;

        return $this
            ->subject($subject)
            ->view('emails.order-confirmation')
            ->with([
                'order' => $this->order,
                'categories' => $this->categories,
                'totalTickets' => $this->totalTickets,
                'customerName' => $this->order->user?->name ?? $this->order->email,
            ]);
    }
}
