<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\GraphMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendOrderStatusChangedEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $previousStatus,
        public string $currentStatus,
        public ?string $statusNote = null
    ) {
        $this->afterCommit();
    }

    public function handle(GraphMailService $mailService): void
    {
        if (! $this->order->email) {
            return;
        }

        try {
            $this->order->loadMissing(['event.team1', 'event.team2', 'event.stadium', 'user']);

            $customerName = trim((string) ($this->order->first_name . ' ' . $this->order->last_name));
            if ($customerName === '') {
                $customerName = $this->order->user?->name ?? $this->order->email;
            }

            $subject = sprintf(
                'Order #%d status updated: %s',
                $this->order->id,
                $this->labelForStatus($this->currentStatus)
            );

            $mailService->sendMail(
                $this->order->email,
                $subject,
                view('emails.order-status-updated', [
                    'order' => $this->order,
                    'customerName' => $customerName,
                    'previousStatusLabel' => $this->labelForStatus($this->previousStatus),
                    'currentStatusLabel' => $this->labelForStatus($this->currentStatus),
                    'statusNote' => trim((string) $this->statusNote),
                ])->render()
            );
        } catch (\Throwable $e) {
            Log::error('Order status update email failed.', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function labelForStatus(string $status): string
    {
        return match ($status) {
            'in_review' => 'In Review',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
            'delivered' => 'Delivered',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }
}
