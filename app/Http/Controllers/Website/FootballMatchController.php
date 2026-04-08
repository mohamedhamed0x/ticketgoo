<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\Team;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FootballMatchController extends Controller
{
    public function index(Request $request)
    {
        $leagueId = $request->integer('league') ?: null;
        $teamId = $request->integer('team') ?: null;
        $opponentTeamId = $request->integer('opponent_team') ?: null;
        $selectedCategory = trim((string) $request->query('category', ''));

        $dateFilter = $request->query('date_filter');
        $validDateFilters = ['day', 'month', 'range'];

        if (! in_array($dateFilter, $validDateFilters, true)) {
            if ($request->filled('date')) {
                $dateFilter = 'day';
            } elseif ($request->filled('month')) {
                $dateFilter = 'month';
            } elseif ($request->filled('start_date') || $request->filled('end_date')) {
                $dateFilter = 'range';
            } else {
                $dateFilter = 'all';
            }
        }

        $selectedDate = $request->query('date');
        if (! $selectedDate || ! Carbon::hasFormat($selectedDate, 'Y-m-d')) {
            $selectedDate = now()->toDateString();
        }

        $selectedMonth = $request->query('month');
        if (! $selectedMonth || ! Carbon::hasFormat($selectedMonth, 'Y-m')) {
            $selectedMonth = now()->format('Y-m');
        }

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $validRange = false;
        $rangeStart = $startDate;
        $rangeEnd = $endDate;
        if ($startDate && $endDate && Carbon::hasFormat($startDate, 'Y-m-d') && Carbon::hasFormat($endDate, 'Y-m-d')) {
            $start = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $end = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
            if ($start->lte($end)) {
                $validRange = true;
                $rangeStart = $start->toDateString();
                $rangeEnd = $end->toDateString();
            }
        }

        $eventsQuery = Event::withoutFootballTicketNetId()->with([
            'league.gameType',
            'team1',
            'team2',
            'stadium',
            'tickets' => function ($query) {
                $query->where('is_sold_out', false);
            },
        ])
            ->whereHas('league', function ($query) {
                $query->whereHas('gameType', function ($query) {
                    $query->where('name->en', 'Football');
                });
            })
            ->when($leagueId, function ($query) use ($leagueId) {
                $query->where('league_id', $leagueId);
            })
            ->when($teamId && $opponentTeamId, function ($query) use ($teamId, $opponentTeamId) {
                $query->where(function ($matchQuery) use ($teamId, $opponentTeamId) {
                    $matchQuery->where(function ($pairQuery) use ($teamId, $opponentTeamId) {
                        $pairQuery->where('team1_id', $teamId)
                            ->where('team2_id', $opponentTeamId);
                    })->orWhere(function ($pairQuery) use ($teamId, $opponentTeamId) {
                        $pairQuery->where('team1_id', $opponentTeamId)
                            ->where('team2_id', $teamId);
                    });
                });
            })
            ->when($teamId && ! $opponentTeamId, function ($query) use ($teamId) {
                $query->where(function ($query) use ($teamId) {
                    $query->where('team1_id', $teamId)
                        ->orWhere('team2_id', $teamId);
                });
            })
            ->when(! $teamId && $opponentTeamId, function ($query) use ($opponentTeamId) {
                $query->where(function ($teamQuery) use ($opponentTeamId) {
                    $teamQuery->where('team1_id', $opponentTeamId)
                        ->orWhere('team2_id', $opponentTeamId);
                });
            })
            ->when($dateFilter === 'month', function ($query) use ($selectedMonth) {
                $month = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
                $query->whereBetween('date', [
                    $month->toDateString(),
                    $month->copy()->endOfMonth()->toDateString(),
                ]);
            })
            ->when($dateFilter === 'range' && $validRange, function ($query) use ($rangeStart, $rangeEnd) {
                $query->whereBetween('date', [$rangeStart, $rangeEnd]);
            })
            ->when($dateFilter === 'day', function ($query) use ($selectedDate) {
                $query->whereDate('date', $selectedDate);
            })

            ->whereHas('tickets', function ($query) use ($selectedCategory) {
                $query->where('is_sold_out', false);

                if ($selectedCategory !== '') {
                    $query->where(function ($categoryQuery) use ($selectedCategory) {
                        $categoryQuery->where('category->en', $selectedCategory)
                            ->orWhere('category->ar', $selectedCategory);
                    });
                }
            })
            ->whereHas('team1', function ($query) {
                $query->where('name->en', '!=', 'TBD');
            })
            ->whereHas('team2', function ($query) {
                $query->where('name->en', '!=', 'TBD');
            })
            ->whereNotNull('full_date')
            ->orderBy('full_date');

        $events = $eventsQuery->paginate(10)

            ->withQueryString();

        $events->each(function ($event) {
            $lowestTicket = $event->tickets->sortBy('final_price')->first();
            $event->starting_price = $lowestTicket?->final_price;
            $event->ticket_currency_code = $lowestTicket?->currency_code ?? $event->currency_code;
        });

        $gameTypes = GameType::all();
        $selectedGameType = $gameTypes->firstWhere('name', 'Football');

        $leagues = League::query()
            ->whereHas('gameType', function ($query) {
                $query->where('name->en', 'Football');
            })
            ->orderBy('name')
            ->get();

        $teams = Team::query()
            ->where(function ($query) {
                $query->whereHas('eventsAsTeam1.league.gameType', function ($gameTypeQuery) {
                    $gameTypeQuery->where('name->en', 'Football');
                })->orWhereHas('eventsAsTeam2.league.gameType', function ($gameTypeQuery) {
                    $gameTypeQuery->where('name->en', 'Football');
                });
            })
            ->orderBy('name')
            ->get();

        $opponentSourceEvents = Event::withoutFootballTicketNetId()
            ->select(['team1_id', 'team2_id'])
            ->whereHas('league', function ($query) {
                $query->whereHas('gameType', function ($gameTypeQuery) {
                    $gameTypeQuery->where('name->en', 'Football');
                });
            })
            ->when($leagueId, function ($query) use ($leagueId) {
                $query->where('league_id', $leagueId);
            })
            ->whereNotNull('team1_id')
            ->whereNotNull('team2_id')
            ->get();

        $rawOpponentIdsByTeam = [];
        foreach ($opponentSourceEvents as $pairEvent) {
            $homeTeamId = (int) $pairEvent->team1_id;
            $awayTeamId = (int) $pairEvent->team2_id;

            if ($homeTeamId <= 0 || $awayTeamId <= 0 || $homeTeamId === $awayTeamId) {
                continue;
            }

            $rawOpponentIdsByTeam[$homeTeamId] ??= [];
            $rawOpponentIdsByTeam[$awayTeamId] ??= [];

            $rawOpponentIdsByTeam[$homeTeamId][] = $awayTeamId;
            $rawOpponentIdsByTeam[$awayTeamId][] = $homeTeamId;
        }

        $teamNameById = $teams->mapWithKeys(function (Team $team) {
            return [$team->id => (string) $team->name];
        });

        $opponentOptionsByTeam = [];
        foreach ($rawOpponentIdsByTeam as $sourceTeamId => $opponentIds) {
            $opponentOptionsByTeam[(string) $sourceTeamId] = collect($opponentIds)
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->filter(fn ($id) => $teamNameById->has($id))
                ->map(fn ($id) => [
                    'id' => $id,
                    'name' => $teamNameById->get($id),
                ])
                ->values()
                ->all();
        }

        $selectedTeamOpponentIds = collect($opponentOptionsByTeam[(string) $teamId] ?? [])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $opponentTeams = $teamId
            ? $teams->whereIn('id', $selectedTeamOpponentIds)->sortBy('name')->values()
            : collect();

        $categories = Ticket::query()
            ->where('is_sold_out', false)
            ->whereNotNull('category')
            ->whereHas('event.league.gameType', function ($query) {
                $query->where('name->en', 'Football');
            })
            ->get(['category'])
            ->map(function (Ticket $ticket) {
                $category = $ticket->category;

                if (! is_array($category)) {
                    return null;
                }

                $value = trim((string) ($category['en'] ?? $category['ar'] ?? ''));
                $label = app()->getLocale() === 'ar'
                    ? trim((string) ($category['ar'] ?? $category['en'] ?? ''))
                    : trim((string) ($category['en'] ?? $category['ar'] ?? ''));

                if ($value === '' || $label === '') {
                    return null;
                }

                return [
                    'value' => $value,
                    'label' => $label,
                ];
            })
            ->filter()
            ->unique('value')
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $selectedLeague = $leagueId ? $leagues->firstWhere('id', $leagueId) : null;
        $selectedTeam = $teamId ? $teams->firstWhere('id', $teamId) : null;
        $selectedOpponentTeam = $opponentTeamId ? $teams->firstWhere('id', $opponentTeamId) : null;

        if ($dateFilter === 'range') {
            if ($validRange) {
                $startDate = $rangeStart;
                $endDate = $rangeEnd;
            } else {
                $startDate = null;
                $endDate = null;
                $dateFilter = 'all';
            }
        }

        return view('website.football-matches', compact(
            'events',
            'selectedLeague',
            'selectedTeam',
            'selectedOpponentTeam',
            'leagues',
            'teams',
            'opponentTeams',
            'opponentOptionsByTeam',
            'categories',
            'selectedCategory',
            'dateFilter',
            'selectedDate',
            'selectedMonth',
            'startDate',
            'endDate',
            'gameTypes',
            'selectedGameType'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        if (! $query) {
            return response()->json([]);
        }

        $leagues = League::query()
            ->where('name->en', 'like', "%{$query}%")
            ->get()
            ->map(function ($league) {
                return [
                    'type' => 'league',
                    'id' => $league->id,
                    'name' => $league->name,
                    'image' => $league->image ? url($league->image) : asset('website-assets/assets/images/logo.png'),
                ];
            });

        $teams = Team::query()
            ->where('name->en', 'like', "%{$query}%")
            ->get()
            ->map(function ($team) {
                return [
                    'type' => 'team',
                    'id' => $team->id,
                    'name' => $team->name,
                    'image' => $team->image ? url($team->image) : asset('website-assets/assets/images/logo.png'),
                ];
            });

        return response()->json($leagues->concat($teams)->values());
    }
}
