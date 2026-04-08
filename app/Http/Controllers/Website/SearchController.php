<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\League;
use App\Models\Team;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $query = trim((string) $request->input('q', ''));
        $date = trim((string) $request->input('date', ''));
        $limit = $request->filled('limit') ? max(1, (int) $request->input('limit')) : null;
        $wantsJson = $request->expectsJson()
            || strtolower((string) $request->query('format')) === 'json'
            || $request->boolean('json');

        $requestedTypes = $this->resolveRequestedTypes($request);

        if (!$wantsJson) {
            $requestedTypes = ['events'];
        }

        if (empty($query) || strlen($query) < 2) {
            $emptyPayload = $this->emptyPayload($requestedTypes);

            if ($wantsJson) {
                return response()->json($emptyPayload);
            }

            return view('website.search-results', [
                'query' => $query,
                'date' => $date,
                'events' => collect($emptyPayload['events'] ?? []),
                'tickets' => collect($emptyPayload['tickets'] ?? []),
                'teams' => collect($emptyPayload['teams'] ?? []),
                'leagues' => collect($emptyPayload['leagues'] ?? []),
            ]);
        }

        $payload = $this->buildPayload(
            query: $query,
            date: $date,
            requestedTypes: $requestedTypes,
            limit: $limit,
        );

        if ($wantsJson) {
            return response()->json($payload);
        }

        return view('website.search-results', [
            'query' => $query,
            'date' => $date,
            'events' => collect($payload['events'] ?? []),
            'tickets' => collect($payload['tickets'] ?? []),
            'teams' => collect($payload['teams'] ?? []),
            'leagues' => collect($payload['leagues'] ?? []),
        ]);
    }

    private function buildPayload(string $query, string $date, array $requestedTypes, ?int $limit): array
    {
        $includeEvents = in_array('events', $requestedTypes, true);
        $includeTickets = in_array('tickets', $requestedTypes, true);
        $includeTeams = in_array('teams', $requestedTypes, true);
        $includeLeagues = in_array('leagues', $requestedTypes, true);

        $eventQuery = $this->baseEventQuery($query, $date);

        $payload = [];

        if ($includeEvents) {
            $payload['events'] = $this->searchEvents($eventQuery, $limit)->all();
        }

        if ($includeTickets) {
            $payload['tickets'] = $this->searchTickets($query, $date, $limit)->all();
        }

        if ($includeTeams) {
            $payload['teams'] = $this->searchTeams($query, $limit)->all();
        }

        if ($includeLeagues) {
            $payload['leagues'] = $this->searchLeagues($query, $limit)->all();
        }

        return $payload;
    }

    private function baseEventQuery(string $query, string $date): Builder
    {
        $eventQuery = Event::query()
            ->where(function (Builder $builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('name->en', 'LIKE', "%{$query}%")
                    ->orWhere('name->ar', 'LIKE', "%{$query}%");
            })
            ->with(['league', 'team1', 'team2', 'stadium']);

        if ($date !== '') {
            try {
                $parsedDate = Carbon::parse($date)->toDateString();
                $eventQuery->where(function (Builder $builder) use ($parsedDate) {
                    $builder->where('date', 'like', "{$parsedDate}%")
                        ->orWhere('full_date', 'like', "{$parsedDate}%");
                });
            } catch (\Throwable $e) {
                // Ignore invalid date input and keep keyword filtering only.
            }
        }

        return $eventQuery;
    }

    private function searchEvents(Builder $eventQuery, ?int $limit): Collection
    {
        return (clone $eventQuery)
            ->orderByRaw('COALESCE(full_date, date) asc')
            ->when($limit !== null, fn (Builder $builder) => $builder->limit($limit))
            ->get()
            ->map(function (Event $event) {
                $kickoffSource = $event->full_date ?: $event->date;
                $kickoff = null;

                if ($kickoffSource) {
                    try {
                        $kickoff = Carbon::parse($kickoffSource);
                    } catch (\Throwable $e) {
                        $kickoff = null;
                    }
                }

                $thumbnail = $this->resolveThumbnail([
                    data_get($event, 'image'),
                    data_get($event, 'league.image'),
                    data_get($event, 'team1.image'),
                    data_get($event, 'team2.image'),
                    data_get($event, 'stadium.image'),
                ]);

                return [
                    'id' => $event->id,
                    'name' => $event->name,
                    'url' => route('ticket.selection', ['event' => $event->id]),
                    'date' => $this->formatEventDate($event),
                    'thumbnail' => $thumbnail,
                    'kickoff_year' => $kickoff ? $kickoff->format('Y') : '--',
                    'kickoff_day' => $kickoff ? strtoupper($kickoff->format('M d')) : __('TBA'),
                    'kickoff_time' => $kickoff ? $kickoff->format('H:i') : '--:--',
                    'team1_name' => $this->resolveLocalizedName($event->team1, __('TBD')),
                    'team2_name' => $this->resolveLocalizedName($event->team2, __('TBD')),
                    'team1_image' => $this->resolveThumbnail([
                        data_get($event, 'team1.image'),
                    ]),
                    'team2_image' => $this->resolveThumbnail([
                        data_get($event, 'team2.image'),
                    ]),
                    'stadium_name' => $this->resolveLocalizedName($event->stadium, __('Stadium TBA')),
                    'league_name' => $this->resolveLocalizedName($event->league, __('League')),
                ];
            })
            ->values();
    }

    private function searchTickets(string $query, string $date, ?int $limit): Collection
    {
        return Ticket::query()
            ->where('is_sold_out', false)
            ->where(function (Builder $builder) use ($query) {
                $builder->where('description', 'LIKE', "%{$query}%")
                    ->orWhereHas('stadiumSection', function (Builder $sectionQuery) use ($query) {
                        $sectionQuery->where('name', 'LIKE', "%{$query}%");
                    })
                    ->orWhereHas('event', function (Builder $eventQuery) use ($query) {
                        $eventQuery->where('name', 'LIKE', "%{$query}%")
                            ->orWhere('name->en', 'LIKE', "%{$query}%")
                            ->orWhere('name->ar', 'LIKE', "%{$query}%");
                    });
            })
            ->when($date !== '', function (Builder $builder) use ($date) {
                try {
                    $parsedDate = Carbon::parse($date)->toDateString();
                    $builder->whereHas('event', function (Builder $eventBuilder) use ($parsedDate) {
                        $eventBuilder->where(function (Builder $dateBuilder) use ($parsedDate) {
                            $dateBuilder->where('date', 'like', "{$parsedDate}%")
                                ->orWhere('full_date', 'like', "{$parsedDate}%");
                        });
                    });
                } catch (\Throwable $e) {
                    // Ignore invalid date input and keep keyword filtering only.
                }
            })
            ->with(['stadiumSection', 'event.league', 'event.team1', 'event.team2', 'event.stadium'])
            ->orderByRaw('IFNULL(custom_price, price) asc')
            ->when($limit !== null, fn (Builder $builder) => $builder->limit($limit))
            ->get()
            ->map(function (Ticket $ticket) {
                $event = $ticket->event;

                return [
                    'id' => $ticket->id,
                    'name' => $ticket->display_name,
                    'event_id' => $event?->id,
                    'event_name' => $event?->name,
                    'event_url' => $event ? route('ticket.selection', ['event' => $event->id]) : null,
                    'price' => (float) $ticket->final_price,
                    'currency' => $ticket->currency_code,
                    'available_tickets' => $ticket->available_tickets,
                    'thumbnail' => $this->resolveThumbnail([
                        data_get($event, 'image'),
                        data_get($event, 'league.image'),
                        data_get($event, 'team1.image'),
                        data_get($event, 'team2.image'),
                        data_get($event, 'stadium.image'),
                    ]),
                ];
            })
            ->values();
    }

    private function searchTeams(string $query, ?int $limit): Collection
    {
        return Team::query()
            ->where(function (Builder $builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('name->en', 'LIKE', "%{$query}%")
                    ->orWhere('name->ar', 'LIKE', "%{$query}%")
                    ->orWhere('nice_name', 'LIKE', "%{$query}%")
                    ->orWhere('nice_name->en', 'LIKE', "%{$query}%")
                    ->orWhere('nice_name->ar', 'LIKE', "%{$query}%");
            })
            ->orderBy('name')
            ->when($limit !== null, fn (Builder $builder) => $builder->limit($limit))
            ->get()
            ->map(function (Team $team) {
                return [
                    'id' => $team->id,
                    'name' => $team->name,
                    'url' => route('football.matches', ['team' => $team->id]),
                    'thumbnail' => $this->resolveThumbnail([
                        data_get($team, 'image'),
                    ]),
                ];
            })
            ->values();
    }

    private function searchLeagues(string $query, ?int $limit): Collection
    {
        return League::query()
            ->where(function (Builder $builder) use ($query) {
                $builder->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('name->en', 'LIKE', "%{$query}%")
                    ->orWhere('name->ar', 'LIKE', "%{$query}%")
                    ->orWhere('nice_name', 'LIKE', "%{$query}%")
                    ->orWhere('nice_name->en', 'LIKE', "%{$query}%")
                    ->orWhere('nice_name->ar', 'LIKE', "%{$query}%");
            })
            ->orderBy('name')
            ->when($limit !== null, fn (Builder $builder) => $builder->limit($limit))
            ->get()
            ->map(function (League $league) {
                return [
                    'id' => $league->id,
                    'name' => $league->name,
                    'url' => route('football.matches', ['league' => $league->id]),
                    'thumbnail' => $this->resolveThumbnail([
                        data_get($league, 'image'),
                    ]),
                ];
            })
            ->values();
    }

    private function resolveRequestedTypes(Request $request): array
    {
        $allowed = ['events', 'tickets', 'teams', 'leagues'];
        $default = ['events', 'tickets'];
        $rawType = strtolower(trim((string) $request->input('type', 'all')));

        if ($rawType === '' || $rawType === 'all') {
            return $default;
        }

        $types = collect(explode(',', $rawType))
            ->map(fn (string $type) => trim($type))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $validTypes = array_values(array_intersect($allowed, $types));

        return empty($validTypes) ? $default : $validTypes;
    }

    private function emptyPayload(array $types): array
    {
        $payload = [];

        foreach ($types as $type) {
            $payload[$type] = [];
        }

        return $payload;
    }

    private function formatEventDate(Event $event): string
    {
        $dateSource = $event->full_date ?: $event->date;

        if (!$dateSource) {
            return __('Date TBA');
        }

        try {
            return Carbon::parse($dateSource)->format('M d, Y');
        } catch (\Throwable $e) {
            return (string) $dateSource;
        }
    }

    private function resolveThumbnail(array $candidates): string
    {
        foreach ($candidates as $candidate) {
            if (!is_string($candidate) || trim($candidate) === '') {
                continue;
            }

            $path = trim($candidate);

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            return url($path);
        }

        return asset('website-assets/assets/images/logo.png');
    }

    private function resolveLocalizedName(?object $entity, string $fallback): string
    {
        if (!$entity) {
            return $fallback;
        }

        if (method_exists($entity, 'getTranslation')) {
            $locale = app()->getLocale();
            $localized = $entity->getTranslation('name', $locale, false)
                ?: $entity->getTranslation('name', 'en', false);

            if (is_string($localized) && trim($localized) !== '') {
                return $localized;
            }
        }

        $name = data_get($entity, 'name');

        return is_string($name) && trim($name) !== '' ? $name : $fallback;
    }
}
