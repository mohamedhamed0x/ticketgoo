<?php

use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Support\Str;

use function Pest\Laravel\artisan;

it('does not crash when upcoming events are missing football ticket net ids', function () {
    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'Game'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $league = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'League'],
    ]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team 1']]);
    $team2 = Team::create(['name' => ['en' => 'Team 2']]);

    Event::create([
        'football_ticket_net_id' => null,
        'name' => ['en' => 'Match'],
        'date' => now()->addDay()->toDateString(),
        'full_date' => now()->addDay()->toIso8601String(),
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
    ]);

    artisan('tickets:fetch')->assertExitCode(0);

    expect(Ticket::count())->toBe(0);
});
