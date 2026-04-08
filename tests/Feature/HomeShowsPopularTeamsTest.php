<?php

use App\Models\GameType;
use App\Models\League;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Str;

it('shows only popular matches on the home page', function () {
    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $league = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'League'],
        'is_popular' => true,
    ]);

    $gameType->update(['home_league_ids' => [$league->id]]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $popularTeam1 = Team::create(['name' => ['en' => 'Popular 1'], 'is_popular' => true]);
    $popularTeam2 = Team::create(['name' => ['en' => 'Popular 2'], 'is_popular' => true]);
    $regularTeam = Team::create(['name' => ['en' => 'Regular'], 'is_popular' => false]);

    $popularEvent = Event::create([
        'name' => ['en' => 'Popular Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $popularTeam1->id,
        'team2_id' => $popularTeam2->id,
        'full_date' => now(),
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $popularEvent->id,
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

    Event::create([
        'name' => ['en' => 'Regular Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $popularTeam1->id,
        'team2_id' => $regularTeam->id,
        'full_date' => now(),
        'is_popular' => true,
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Popular 1');
    $response->assertSee('Popular 2');
    $response->assertDontSee('Regular');
});

