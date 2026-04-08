<?php

use App\Models\{Admin, GameType, League, Stadium, Team, Event};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('updates event teams and flashes a success message', function () {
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
    $team3 = Team::create(['name' => ['en' => 'Team 3']]);

    $event = Event::create([
        'name' => ['en' => 'Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->put(route('dashboard.events.update', $event), [
        'name' => ['ar' => 'Arabic', 'en' => 'Updated Match'],
        'date' => null,
        'full_date' => null,
        'currency_code' => null,
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team2->id,
        'team2_id' => $team3->id,
        'is_popular' => true,
    ]);

    $response->assertRedirect(route('dashboard.events.index'));
    $response->assertSessionHas('alert.config');

    $event->refresh();
    expect($event->team1_id)->toBe($team2->id)
        ->and($event->team2_id)->toBe($team3->id);
});
