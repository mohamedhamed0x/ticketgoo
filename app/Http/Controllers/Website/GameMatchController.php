<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GameType;
use Illuminate\Http\Request;

class GameMatchController extends Controller
{
    public function index(Request $request)
    {
        $gameTypes = GameType::all();
        $selectedGameType = $gameTypes->firstWhere('name', $request->query('game'));

        if (!$selectedGameType) {
            $selectedGameType = $gameTypes->firstWhere('name', '!=', 'Football') ?? $gameTypes->first();
        }

        if ($selectedGameType && $selectedGameType->name === 'Football') {
            return redirect()->route('football.matches');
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
            ->whereHas('league', function ($query) use ($selectedGameType) {
                if ($selectedGameType) {
                    $query->where('game_type_id', $selectedGameType->id);
                }

                $query->where('is_popular', true);
            })
            ->whereHas('tickets', function ($query) {
                $query->where('is_sold_out', false);
            })
            ->whereHas('team1', function ($query) {
                $query->where('name->en', '!=', 'TBD');
            })
            ->whereHas('team2', function ($query) {
                $query->where('name->en', '!=', 'TBD');
            })
            ->whereNotNull('full_date');

        $events = $eventsQuery->paginate(10)->withQueryString();

        $events->each(function ($event) {
            $event->starting_price = $event->tickets->min('final_price');
        });

        return view('website.game-matches', [
            'events' => $events,
            'gameTypes' => $gameTypes,
            'selectedGameType' => $selectedGameType,
        ]);
    }
}

