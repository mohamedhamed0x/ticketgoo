<?php

use App\Models\{Admin, GameType, League, Stadium, Team, Event};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('filters events by football_ticket_net_id presence', function () {
    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'Game'],
        'type' => '1v1',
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

    $withId = Event::create([
        'name' => ['en' => 'With ID'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'football_ticket_net_id' => 'FT1',
    ]);

    $withoutId = Event::create([
        'name' => ['en' => 'Without ID'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->get(route('dashboard.events.index'));
    $response->assertStatus(200);
    $response->assertSee('Without ID');
    $response->assertDontSee('With ID');

    $response = $this->get(route('dashboard.events.index', ['football_ticket_net_event' => 1]));
    $response->assertStatus(200);
    $response->assertSee('With ID');
    $response->assertDontSee('Without ID');
});

