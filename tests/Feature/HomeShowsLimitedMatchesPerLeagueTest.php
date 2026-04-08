<?php

use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Support\Str;

it('shows only the first ten matches per league on the home page', function () {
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

    for ($i = 1; $i <= 12; $i++) {
        $team1 = Team::create(['name' => ['en' => 'Team ' . $i]]);
        $team2 = Team::create(['name' => ['en' => 'Opponent ' . $i]]);

        $event = Event::create([
            'name' => ['en' => 'Match ' . $i],
            'stadium_id' => $stadium->id,
            'league_id' => $league->id,
            'team1_id' => $team1->id,
            'team2_id' => $team2->id,
            'date' => now()->addDays($i)->toDateTimeString(),
            'full_date' => now()->addDays($i)->toDateTimeString(),
        ]);

        Ticket::create([
            'event_id' => $event->id,
            'football_ticket_net_id' => 'T' . $i,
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
    }

    $response = $this->get('/');

    for ($i = 1; $i <= 10; $i++) {
        $response->assertSee('Team ' . $i);
    }

    $response->assertDontSee('Team 11');
    $response->assertDontSee('Team 12');
});
