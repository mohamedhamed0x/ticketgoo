<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\League;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $leagueId = $request->integer('league');

        $leagues = League::query()
            ->orderBy('name')
            ->get();

        $teamsQuery = Team::query()
            ->orderByDesc('is_popular')
            ->orderBy('name');

        if ($leagueId) {
            $teamsQuery->where(function ($query) use ($leagueId) {
                $query->whereHas('eventsAsTeam1', function ($eventsQuery) use ($leagueId) {
                    $eventsQuery->where('league_id', $leagueId);
                })->orWhereHas('eventsAsTeam2', function ($eventsQuery) use ($leagueId) {
                    $eventsQuery->where('league_id', $leagueId);
                });
            });
        }

        $teams = $teamsQuery->paginate(18)->withQueryString();

        return view('website.teams', [
            'teams' => $teams,
            'leagues' => $leagues,
            'selectedLeague' => $leagueId ? $leagues->firstWhere('id', $leagueId) : null,
        ]);
    }
}
