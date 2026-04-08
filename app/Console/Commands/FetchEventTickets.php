<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchEventTickets extends Command
{
    protected $signature = 'tickets:fetch {--delay=0}';

    protected $description = 'Fetch tickets for all upcoming events from FootballTicketNet';

    private int $failedEvents = 0;

    public function handle(): int
    {
        $this->info('Fetching tickets for all events...');

        $upcomingEventsQuery = Event::query()->where('full_date', '>=', now()->toISOString());

        $eventsCount = (clone $upcomingEventsQuery)
            ->whereNotNull('football_ticket_net_id')
            ->where('football_ticket_net_id', '!=', '')
            ->count();

        $skippedMissingExternalIdCount = (clone $upcomingEventsQuery)
            ->where(function ($query) {
                $query->whereNull('football_ticket_net_id')
                    ->orWhere('football_ticket_net_id', '');
            })
            ->count();

        if ($eventsCount === 0) {
            if ($skippedMissingExternalIdCount > 0) {
                $this->warn("Skipped {$skippedMissingExternalIdCount} upcoming event(s) without FootballTicketNet ID.");
            }

            $this->warn('No upcoming events with FootballTicketNet ID found.');

            return Command::SUCCESS;
        }

        if ($skippedMissingExternalIdCount > 0) {
            $this->warn("Skipped {$skippedMissingExternalIdCount} upcoming event(s) without FootballTicketNet ID.");
        }

        $bar = $this->output->createProgressBar($eventsCount);
        $bar->start();

        $upcomingEventsQuery
            ->whereNotNull('football_ticket_net_id')
            ->where('football_ticket_net_id', '!=', '')
            ->each(function ($event) use ($bar) {
                $this->fetchAndStoreTickets($event->football_ticket_net_id, $event->id);
                $bar->advance();
                //                sleep(1); // استراحة ثانية بعد كل طلب
            });

        $bar->finish();
        $this->newLine(2);
        $this->info('Ticket fetching completed.');
        if ($this->failedEvents > 0) {
            $this->warn("{$this->failedEvents} event(s) failed while fetching tickets.");
        }

        return Command::SUCCESS;
    }

    private function fetchAndStoreTickets(?string $externalEventId, int $eventId): void
    {
        if (blank($externalEventId)) {
            Log::warning("Skipping ticket fetch for event #{$eventId}: missing FootballTicketNet external ID.");
            $this->failedEvents++;

            return;
        }

        $user = config('services.football_ticket_net.user');
        $action = 'get_event';
        $timestamp = time();
        $apiKey = config('services.football_ticket_net.key');

        if (empty($user) || empty($apiKey)) {
            Log::error('FootballTicketNet credentials are missing.');
            $this->failedEvents++;

            return;
        }

        $signatureString = "{$user}-{$action}-{$externalEventId}-{$timestamp}-{$apiKey}";
        $signature = hash('sha256', $signatureString);

        try {
            $response = Http::timeout(120)->get('https://www.footballticketnet.com/api', [
                'action' => $action,
                'u' => $user,
                'ts' => $timestamp,
                's' => $signature,
                'out' => 'json',
                'event_id' => $externalEventId,
            ]);

            $json = $response->json();

            if (! $response->successful() || ! $json || ! isset($json['data']['tickets']['data'])) {
                Log::warning("Failed to fetch tickets for event #$externalEventId - API issue");
                $this->failedEvents++;

                return;
            }

            foreach ($json['data']['tickets']['data'] as $ticket) {
                Ticket::updateOrCreate(
                    ['football_ticket_net_id' => $ticket['id']],
                    [
                        'event_id' => $eventId,
                        'price' => $ticket['price'],
                        'currency_code' => $ticket['currency_code'],
                        'fee' => $ticket['fee'],
                        'max_tickets' => (int) $ticket['max_tickets'],
                        'is_singles' => $ticket['is_singles'],
                        'is_sold_out' => $ticket['is_sold_out'],
                        'type' => $ticket['type'],
                        'split_type' => $ticket['split_type'],
                        'link' => $ticket['link'],
                        'description' => $ticket['description'],
                        'category' => $ticket['category'] ?? null,
                        'fee_for_quantities' => $ticket['fee_for_quantities'] ?? null,

                        // احتفاظ بـ custom_price كما هو لو موجود
                        'custom_price' => Ticket::where('football_ticket_net_id', $ticket['id'])->value('custom_price'),
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error("Error fetching tickets for event #$externalEventId: ".$e->getMessage());
            $this->failedEvents++;
        }
    }
}
