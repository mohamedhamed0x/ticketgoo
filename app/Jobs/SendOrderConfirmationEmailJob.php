<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Services\GraphMailService;
use Illuminate\Support\Facades\Log;

class SendOrderConfirmationEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $order;

    /**
     * Create a new job instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->afterCommit();
    }

    /**
     * Execute the job.
     */
    public function handle(GraphMailService $mailService): void
    {
        if (!$this->order->email) {
            return;
        }

        try {
            $this->order->loadMissing(['event.team1', 'event.team2', 'event.stadium', 'tickets.ticket', 'user']);

            $subject = 'Your TicketGoo booking is confirmed - Order #' . $this->order->id;
            $lineItems = $this->order->tickets
                ->map(function ($orderTicket) {
                    return [
                        'name' => $orderTicket->ticket?->display_name
                            ?? $orderTicket->ticket?->description
                            ?? ('Ticket #' . $orderTicket->ticket_id),
                        'quantity' => (int) $orderTicket->quantity,
                        'unit_price' => (float) $orderTicket->unit_price,
                        'total_price' => (float) $orderTicket->total_price,
                        'currency' => $orderTicket->ticket?->currency_code
                            ?? $this->order->event?->currency_code
                            ?? 'USD',
                    ];
                })
                ->values();

            $totalTickets = (int) $this->order->tickets->sum('quantity');
            $customerName = trim((string) ($this->order->first_name . ' ' . $this->order->last_name));

            if ($customerName === '') {
                $customerName = $this->order->user?->name ?? $this->order->email;
            }

            $eventTitle = trim((string) (
                ($this->order->event?->team1?->name ?? '')
                . (
                    ($this->order->event?->team1 || $this->order->event?->team2)
                        ? ' vs '
                        : ''
                )
                . ($this->order->event?->team2?->name ?? '')
            ));

            if ($eventTitle === '') {
                $eventTitle = $this->order->event?->name ?? 'Upcoming Match';
            }

            $mailService->sendMail(
                $this->order->email,
                $subject,
                view('emails.order-confirmation', [
                    'order' => $this->order,
                    'lineItems' => $lineItems,
                    'totalTickets' => $totalTickets,
                    'customerName' => $customerName,
                    'eventTitle' => $eventTitle,
                ])->render()
            );
        } catch (\Throwable $e) {
            Log::error('Order confirmation email failed via Job', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
