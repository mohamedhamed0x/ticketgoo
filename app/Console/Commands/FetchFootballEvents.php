<?php
namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Event;
use App\Models\Team;
use App\Models\Stadium;
use App\Models\League;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FetchFootballEvents extends Command
{
    protected $signature = 'events:fetch';
    protected $description = 'Fetch football events and store them';

    public function handle()
    {
        $this->info('Fetching events from FootballTicketNet API...');

        $user = config('services.football_ticket_net.user');
        $action = 'list_events';
        $timestamp = time();
        $apiKey = config('services.football_ticket_net.key');

        if (empty($user) || empty($apiKey)) {
            $this->error('FootballTicketNet credentials are missing.');
            return 1;
        }

        $signatureString = "{$user}-{$action}-{$timestamp}-{$apiKey}";
        $signature = hash('sha256', $signatureString);

        $url = 'https://www.footballticketnet.com/api';

        try {
            $response = Http::timeout(30)->get($url, [
                'action' => $action,
                'u' => $user,
                'ts' => $timestamp,
                's' => $signature,
                'out' => 'json',
            ]);
        } catch (\Throwable $e) {
            Log::error('FetchFootballEvents network error', ['error' => $e->getMessage()]);
            $this->error('Failed to connect to FootballTicketNet API.');
            return 1;
        }


        $json = $response->json();

        if ($json === null) {
            $this->error('API response is not valid JSON or empty.');
            $this->line('Raw response body: ' . $response->body());
            return 1;
        }

        if (!isset($json['data']) || !is_array($json['data'])) {
            $this->error('API response does not contain expected "data" key.');
            $this->line('Full response JSON: ' . json_encode($json));
            return 1;
        }

        $events = $json['data'];

        if (empty($events)) {
            $this->warn('No events received.');
            return Command::SUCCESS;
        }

        $this->info("Processing " . count($events) . " events...");
        $bar = $this->output->createProgressBar(count($events));
        $bar->start();
        $failed = 0;

        foreach ($events as $item) {
            try {
                $fullDate = $item['fullDate'];
                $fullDate = (Str::contains($fullDate, ['TBA', 'TBD']) || !strtotime($fullDate))
                    ? null
                    : Carbon::parse($fullDate)->toIso8601String();

                $stadium = Stadium::updateOrCreate(
                    ['football_ticket_net_id' => $item['venue']['venue_id']],
                    [
                        'name' => ['en' => $item['venue']['venue_name']],
                        'city' => ['en' => $item['venue']['venue_city_name']],
                        'country' => ['en' => $item['venue']['venue_country_name']],
                        'image' => $item['venue']['venue_image'] ?? null,
                    ]
                );

                $league = League::updateOrCreate(
                    ['football_ticket_net_id' => $item['tour']['id']],
                    [
                        'name' => ['en' => $item['tour']['name']],
                        'nice_name' => ['en' => $item['tour']['nice_name'] ?? ''],
                        'image' => League::where('football_ticket_net_id', $item['tour']['id'])->value('image') ?? $item['tour']['image'] ?? null,
                    ]
                );

                $team1 = Team::updateOrCreate(
                    ['football_ticket_net_id' => $item['team1']['id']],
                    [
                        'name' => ['en' => $item['team1']['name']],
                        'nice_name' => ['en' => $item['team1']['t2_nice_name'] ?? ''],
                        'image' => $item['team1']['image'] ?? null,
                    ]
                );

                $team2 = Team::updateOrCreate(
                    ['football_ticket_net_id' => $item['team2']['id']],
                    [
                        'name' => ['en' => $item['team2']['name']],
                        'nice_name' => ['en' => $item['team2']['t2_nice_name'] ?? ''],
                        'image' => $item['team2']['image'] ?? null,
                    ]
                );

                Event::updateOrCreate(
                    ['football_ticket_net_id' => $item['id']],
                    [
                        'name' => ['en' => $item['name']],
                        'date' => $item['date'],
                        'full_date' => $fullDate,
                        'link' => $item['link'],
                        'currency_code' => $item['min_price']['currency_code'] ?? null,
                        'stadium_id' => $stadium->id,
                        'league_id' => $league->id,
                        'team1_id' => $team1->id,
                        'team2_id' => $team2->id,
                    ]
                );
            } catch (\Throwable $e) {
                $failed++;
                Log::error('Failed processing event payload', [
                    'event_id' => $item['id'] ?? null,
                    'error' => $e->getMessage(),
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Events fetched and stored successfully.');
        if ($failed > 0) {
            $this->warn("{$failed} event(s) failed during processing. Check logs for details.");
        }
        return Command::SUCCESS;
    }

    /**
     * Call FootballTicketNet API with signature
     */


}
