<?php

use App\Models\{GameType, League, Stadium, StadiumMap, StadiumMapSection, Team, Event, Ticket};
use Illuminate\Support\Str;
use function Pest\Laravel\artisan;

it('assigns stadium section based on ticket description', function () {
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

    $map = StadiumMap::create([
        'stadium_id' => $stadium->id,
    ]);

    $section = StadiumMapSection::create([
        'stadium_map_id' => $map->id,
        'name' => 'A1',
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
        'description' => 'A1',
    ]);

    artisan('tickets:assign-sections')->assertExitCode(0);

    $ticket->refresh();

    expect($ticket->stadium_map_section_id)->toBe($section->id);
});

it('creates stadium section when description does not match existing', function () {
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

    $map = StadiumMap::create([
        'stadium_id' => $stadium->id,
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
        'description' => 'B1',
    ]);

    artisan('tickets:assign-sections')->assertExitCode(0);

    $ticket->refresh();

    $section = StadiumMapSection::where('stadium_map_id', $map->id)
        ->where('name', 'B1')
        ->first();

    expect($section)->not->toBeNull();
    expect($ticket->stadium_map_section_id)->toBe($section->id);
});
