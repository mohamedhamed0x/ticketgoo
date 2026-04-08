<?php

use App\Models\{Admin, GameType, League, Stadium, Team, Event, Ticket};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

it('deletes stadium map and its sections', function () {
    Storage::fake('public');

    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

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

    $event = Event::create([
        'name' => ['en' => 'Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
    ]);

    Storage::disk('public')->put('stadiums/test.svg', '');

    $map = $stadium->map()->create([
        'svg_url' => 'storage/stadiums/test.svg',
    ]);

    $section = $map->sections()->create(['name' => 'A1']);

    $ticket = Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 'T1',
        'price' => 100,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 1,
        'is_singles' => true,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
        'stadium_map_section_id' => $section->id,
    ]);

    $this->actingAs($admin, 'admin');

    $this->delete(route('dashboard.stadiums.map.destroy', $stadium))
        ->assertRedirect(route('dashboard.stadiums.map.edit', $stadium));

    expect($stadium->map()->exists())->toBeFalse();
    expect($map->sections()->exists())->toBeFalse();
    expect($ticket->fresh()->stadium_map_section_id)->toBeNull();
    Storage::disk('public')->assertMissing('stadiums/test.svg');
});

