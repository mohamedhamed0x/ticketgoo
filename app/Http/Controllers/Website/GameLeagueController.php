<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\GameType;
use App\Models\League;
use Illuminate\Http\Request;

class GameLeagueController extends Controller
{
    public function index(Request $request)
    {
        $gameTypes = GameType::all();
        $selectedGameType = $gameTypes->firstWhere('name', $request->query('game'));

        $leaguesQuery = League::query()
            ->orderByDesc('is_popular')
            ->orderBy('name');

        if ($selectedGameType) {
            $leaguesQuery->where('game_type_id', $selectedGameType->id);
        }

        $leagues = $leaguesQuery->paginate(9)->withQueryString();

        return view('website.game-leagues', [
            'leagues' => $leagues,
            'gameTypes' => $gameTypes,
            'selectedGameType' => $selectedGameType,
        ]);
    }

    public function show(League $league)
    {
        $league->load('gameType');
        
        $teams = \App\Models\Team::whereHas('eventsAsTeam1', function($q) use ($league) {
            $q->where('league_id', $league->id);
        })->orWhereHas('eventsAsTeam2', function($q) use ($league) {
            $q->where('league_id', $league->id);
        })->get();

        return view('website.league-teams', [
            'league' => $league,
            'teams' => $teams,
        ]);
    }
}

