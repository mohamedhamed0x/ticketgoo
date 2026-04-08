<?php
use App\Models\{Event, Stadium, League, Team, GameType};

it('redirects to home when accessing contact info with empty cart', function () {
    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $gameType = GameType::create(['name' => ['en' => 'Type']]);
    $league = League::create([
        'name' => ['en' => 'League'],
        'game_type_id' => $gameType->id,
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team 1']]);
    $team2 = Team::create(['name' => ['en' => 'Team 2']]);

    $event = Event::create([
        'name' => ['en' => 'Event'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'currency_code' => 'USD',
    ]);

    $response = $this->withSession(['cart' => [], 'cart_event_id' => $event->id])
        ->get(route('ticket.contact-info', ['event' => $event->id]));

    $response->assertRedirect(route('home'));
});
