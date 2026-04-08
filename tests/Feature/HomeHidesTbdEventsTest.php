<?php

use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Support\Str;

it('does not show events with TBD teams on the home page', function () {
    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $league = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'League'],
    ]);

    $gameType->update(['home_league_ids' => [$league->id]]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team 1']]);
    $team2 = Team::create(['name' => ['en' => 'Team 2']]);

    $knownEvent = Event::create([
        'name' => ['en' => 'Known Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'full_date' => now(),
    ]);

    Ticket::create([
        'event_id' => $knownEvent->id,
        'football_ticket_net_id' => 'T1',
        'price' => 100,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
        'is_singles' => true,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
        'link' => 'link',
    ]);

    $tbdTeam = Team::create(['name' => ['en' => 'TBD']]);
    Event::create([
        'name' => ['en' => 'TBD Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $tbdTeam->id,
        'team2_id' => $team2->id,
        'full_date' => now(),
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Team 1');
    $response->assertDontSee('TBD');
});

