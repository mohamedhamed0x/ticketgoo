<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\News;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $gameTypes = Cache::rememberForever('game_types', function () {
            return GameType::all();
        });

        $selectedGameType = $gameTypes->firstWhere('name', request('game')) ?? $gameTypes->first();
        $gameTypeCacheKey = $selectedGameType?->id ?? 'all';

        $startingPriceSubquery = Ticket::selectRaw('IFNULL(custom_price, price)')
            ->whereColumn('event_id', 'events.id')
            ->where('is_sold_out', false)
            ->orderByRaw('IFNULL(custom_price, price) ASC')
            ->limit(1);

        $currencyCodeSubquery = Ticket::select('currency_code')
            ->whereColumn('event_id', 'events.id')
            ->where('is_sold_out', false)
            ->orderByRaw('IFNULL(custom_price, price) ASC')
            ->limit(1);

        $baseEventsQuery = Event::query()
            ->withoutFootballTicketNetId()
            ->with([
                'league',
                'team1',
                'team2',
                'stadium',
                'tickets' => function ($query) {
                    $query->where('is_sold_out', false)
                        ->withSum([
                            'orderTickets as ordered_quantity' => fn ($q) => $q
                                ->whereHas('order', fn ($orderQuery) => $orderQuery
                                    ->where('status', '!=', 'rejected')
                                    ->where('pay_status', '!=', 'refunded')),
                        ], 'quantity');
                },
            ])
            ->withCount([
                'orders as paid_orders_count' => fn ($query) => $query
                    ->where('pay_status', 'paid')
                    ->where('status', '!=', 'rejected'),
            ])
            ->addSelect(['events.*'])
            ->addSelect([
                'starting_price' => clone $startingPriceSubquery,
                'ticket_currency_code' => clone $currencyCodeSubquery,
            ])
            ->whereNotNull('full_date')
            ->where('full_date', '>=', now())
            ->whereHas('tickets', function ($q) {
                $q->where('is_sold_out', false);
            })
            ->when($selectedGameType, function ($q) use ($selectedGameType) {
                $q->whereHas('league', function ($q2) use ($selectedGameType) {
                    $q2->where('game_type_id', $selectedGameType->id);
                });
            });

        $featuredTicketEvents = Cache::remember('home_featured_ticket_events_'.$gameTypeCacheKey, now()->addMinutes(20), function () use ($baseEventsQuery) {
            return (clone $baseEventsQuery)
                ->orderByDesc('is_hot')
                ->orderBy('full_date')
                ->limit(12)
                ->get();
        });

        $hotEvents = Cache::remember('home_hot_events_'.$gameTypeCacheKey, now()->addMinutes(20), function () use ($baseEventsQuery) {
            return (clone $baseEventsQuery)
                ->where('is_hot', true)
                ->orderBy('full_date')
                ->limit(8)
                ->get();
        });

        $anticipatedEvent = $hotEvents->first() ?? $featuredTicketEvents->first();

        $popularLeagues = Cache::remember('popular_leagues_'.$gameTypeCacheKey, now()->addMinutes(30), function () use ($selectedGameType) {
            return League::where('is_popular', true)
                ->when($selectedGameType, function ($q) use ($selectedGameType) {
                    $q->where('game_type_id', $selectedGameType->id);
                })
                ->orderByDesc('is_popular')
                ->orderBy('name')
                ->get();
        });

        $news = Cache::remember('latest_news', now()->addMinutes(30), function () {
            return News::latest()->take(8)->get();
        });

        $popularTeams = Cache::remember('popular_teams_home', now()->addMinutes(30), function () {
            return Team::where('is_popular', true)
                ->orderByDesc('is_popular')
                ->orderBy('name')
                ->limit(20)
                ->get();
        });

        return view('website.home', compact(
            'gameTypes',
            'news',
            'selectedGameType',
            'popularLeagues',
            'anticipatedEvent',
            'popularTeams',
            'featuredTicketEvents',
            'hotEvents'
        ));
    }
}
