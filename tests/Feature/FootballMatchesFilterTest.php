<?php

use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use Illuminate\Support\Str;
use Carbon\Carbon;

it('filters events by league', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-01-01');

    $gameType = GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $league1 = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'League 1'],
        'is_popular' => true,
    ]);
    $league2 = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'League 2'],
        'is_popular' => true,
    ]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);

    $event1 = Event::create([
        'name' => ['en' => 'Match 1'],
        'stadium_id' => $stadium->id,
        'league_id' => $league1->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-01-01',
        'full_date' => '2025-01-01 18:00:00',
        'is_popular' => true,
    ]);

    $event2 = Event::create([
        'name' => ['en' => 'Match 2'],
        'stadium_id' => $stadium->id,
        'league_id' => $league2->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-01-02',
        'full_date' => '2025-01-02 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event1->id,
        'football_ticket_net_id' => 1,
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

    Ticket::create([
        'event_id' => $event2->id,
        'football_ticket_net_id' => 2,
        'price' => 120,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
        'is_singles' => true,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
        'link' => 'link',
    ]);

    $response = $this->get(route('football.matches', ['league' => $league1->id]));

    $response->assertStatus(200);
    $response->assertSee('2025-01-01');
    $response->assertDontSee('2025-01-02');
});

it('filters events by date', function () {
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

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);

    $event1 = Event::create([
        'name' => ['en' => 'Match 1'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-01-01',
        'full_date' => '2025-01-01 18:00:00',
        'is_popular' => true,
    ]);

    $event2 = Event::create([
        'name' => ['en' => 'Match 2'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-01-02',
        'full_date' => '2025-01-02 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event1->id,
        'football_ticket_net_id' => 3,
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

    Ticket::create([
        'event_id' => $event2->id,
        'football_ticket_net_id' => 4,
        'price' => 120,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
        'is_singles' => true,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
        'link' => 'link',
    ]);

    $response = $this->get(route('football.matches', ['date' => '2025-01-01']));

    $response->assertStatus(200);
    $response->assertSee('2025-01-01');
    $response->assertDontSee('2025-01-02');
});

it('filters events by team', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-01-01');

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

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);
    $team3 = Team::create(['name' => ['en' => 'Team C'], 'is_popular' => true]);

    $event1 = Event::create([
        'name' => ['en' => 'Match 1'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-01-01',
        'full_date' => '2025-01-01 18:00:00',
        'is_popular' => true,
    ]);

    $event2 = Event::create([
        'name' => ['en' => 'Match 2'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team3->id,
        'team2_id' => $team2->id,
        'date' => '2025-02-01',
        'full_date' => '2025-02-01 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event1->id,
        'football_ticket_net_id' => 5,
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

    Ticket::create([
        'event_id' => $event2->id,
        'football_ticket_net_id' => 6,
        'price' => 120,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
        'is_singles' => true,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
        'link' => 'link',
    ]);

    $response = $this->get(route('football.matches', ['team' => $team1->id]));

    $response->assertStatus(200);
    $response->assertSee('2025-01-01');
    $response->assertDontSee('2025-02-01');
});

it('shows all matches when date filter is missing', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-02-15');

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

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);

    $eventToday = Event::create([
        'name' => ['en' => 'Today Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-02-15',
        'full_date' => '2025-02-15 18:00:00',
        'is_popular' => true,
    ]);

    $eventTomorrow = Event::create([
        'name' => ['en' => 'Tomorrow Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-02-16',
        'full_date' => '2025-02-16 18:00:00',
        'is_popular' => true,
    ]);

    collect([$eventToday, $eventTomorrow])->each(function ($event, $index) {
        Ticket::create([
            'event_id' => $event->id,
            'football_ticket_net_id' => 8 + $index,
            'price' => 80,
            'currency_code' => 'USD',
            'fee' => 0,
            'max_tickets' => 10,
            'is_singles' => true,
            'is_sold_out' => false,
            'type' => 'regular',
            'split_type' => 'none',
            'link' => 'link',
        ]);
    });

    $response = $this->get(route('football.matches'));

    $response->assertStatus(200);
    $response->assertSee('2025-02-15');
    $response->assertSee('2025-02-16');
});

it('shows popular leagues and teams in filters', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-01-01');

    $gameType = GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $popularLeague = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'Popular League'],
        'is_popular' => true,
    ]);
    $regularLeague = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'Regular League'],
        'is_popular' => false,
    ]);

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $popularTeam = Team::create(['name' => ['en' => 'Popular Team'], 'is_popular' => true]);
    $regularTeam = Team::create(['name' => ['en' => 'Regular Team'], 'is_popular' => false]);

    $event = Event::create([
        'name' => ['en' => 'Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $popularLeague->id,
        'team1_id' => $popularTeam->id,
        'team2_id' => $popularTeam->id,
        'date' => '2025-01-01',
        'full_date' => '2025-01-01 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 7,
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

    $response = $this->get(route('football.matches'));

    $response->assertStatus(200);
    $response->assertSee('Popular League');
    $response->assertDontSee('Regular League');
    $response->assertSee('Popular Team');
    $response->assertDontSee('Regular Team');
});

it('preserves existing filters in sidebar links', function () {

    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-03-01');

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

    $team = Team::create(['name' => ['en' => 'Team'], 'is_popular' => true]);

    $response = $this->get(route('football.matches', ['date' => '2025-03-10']));

    $response->assertStatus(200);
    $response->assertSee(e(route('football.matches', ['date' => '2025-03-10', 'league' => $league->id])), false);
    $response->assertSee(e(route('football.matches', ['date' => '2025-03-10', 'team' => $team->id])), false);
    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);

    $eventWithTicket = Event::create([
        'name' => ['en' => 'Match 1'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-03-01',
        'currency_code' => 'USD',
        'full_date' => '2025-03-01 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $eventWithTicket->id,
        'football_ticket_net_id' => 1,
        'price' => 50,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
        'is_singles' => true,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
        'link' => 'link',
    ]);

    $eventWithoutTicket = Event::create([
        'name' => ['en' => 'Match 2'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-04-01',
        'full_date' => '2025-04-01 18:00:00',
        'is_popular' => true,
    ]);

    $response = $this->get(route('football.matches'));

    $response->assertStatus(200);
    $response->assertSee('Book Starting from $50');
    $response->assertSee('2025-03-01');
    $response->assertDontSee('2025-04-01');
});

it('hides events with sold out tickets', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-05-01');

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

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);

    $event = Event::create([
        'name' => ['en' => 'Sold Out Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => '2025-05-01',
        'full_date' => '2025-05-01 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 99,
        'price' => 100,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
        'is_singles' => true,
        'is_sold_out' => true,
        'type' => 'regular',
        'split_type' => 'none',
        'link' => 'link',
    ]);

    $response = $this->get(route('football.matches'));

    $response->assertStatus(200);
    $response->assertDontSee('Sold Out Match');
});

it('hides events with TBA date or time', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-07-01');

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

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $team2 = Team::create(['name' => ['en' => 'Team B'], 'is_popular' => true]);

    $event = Event::create([
        'name' => ['en' => 'TBA Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'date' => null,
        'full_date' => null,
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 100,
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

    $response = $this->get(route('football.matches'));

    $response->assertStatus(200);
    $response->assertDontSee('TBA Match');
});

it('hides events with TBD teams', function () {
    config(['app.key' => Str::random(32)]);

    Carbon::setTestNow('2025-06-01');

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

    $stadium = Stadium::create([
        'name' => ['en' => 'Stadium'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $team1 = Team::create(['name' => ['en' => 'Team A'], 'is_popular' => true]);
    $tbdTeam = Team::create(['name' => ['en' => 'TBD'], 'is_popular' => true]);

    $event = Event::create([
        'name' => ['en' => 'No Team Match'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $tbdTeam->id,
        'date' => '2025-06-01',
        'full_date' => '2025-06-01 18:00:00',
        'is_popular' => true,
    ]);

    Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 101,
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

    $response = $this->get(route('football.matches'));

    $response->assertStatus(200);
    $response->assertDontSee('No Team Match');
});
