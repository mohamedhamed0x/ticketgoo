<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Middleware\Language;
use App\Services\ApiSportsFootballService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ApiSportsController extends Controller
{
    public function __construct(protected ApiSportsFootballService $apiSports)
    {
        $this->middleware(['auth:admin', 'verified', Language::class]);
    }

    /**
     * Display a snapshot of live API-Sports data in the dashboard.
     */
    public function index(Request $request)
    {
        $leagueId = (int) $request->input('league_id', config('services.api_sports_football.default_league'));
        $season = (int) $request->input('season', config('services.api_sports_football.default_season', now()->year));

        $fixtures = [];
        $standings = [];
        $error = null;

        try {
            $fixtures = $this->apiSports->fixtures([
                'league' => $leagueId,
                'season' => $season,
                'next' => 10,
            ]);

            $standings = $this->apiSports->standings($leagueId, $season);
        } catch (\Throwable $exception) {
            report($exception);
            $error = __('Unable to fetch data from API-Sports. Please verify your credentials and try again.');
        }

        $standingsTable = collect($standings)
            ->map(fn ($league) => Arr::get($league, 'league.standings', []))
            ->flatten(1)
            ->first() ?? [];

        return view('dashboard.api-sports.index', [
            'leagueId' => $leagueId,
            'season' => $season,
            'fixtures' => $fixtures,
            'standingsTable' => $standingsTable,
            'error' => $error,
        ]);
    }
}
