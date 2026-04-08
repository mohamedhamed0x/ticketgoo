<?php

use App\Models\{Event, GameType, League, Stadium, Team, User, Order};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('displays event terms and conditions on ticket selection page', function () {
    $gameType = GameType::create(['name' => ['en' => 'Type']]);
    $league = League::create(['name' => ['en' => 'League'], 'game_type_id' => $gameType->id]);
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
        'currency_code' => 'USD',
        'terms_and_conditions' => ['en' => 'Sample terms'],
    ]);

    $this->get(route('ticket.selection', $event))
        ->assertSeeText('Sample terms');
});

it('displays event terms and conditions on order status page', function () {
    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create(['name' => ['en' => 'Type']]);
    $league = League::create(['name' => ['en' => 'League'], 'game_type_id' => $gameType->id]);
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
        'currency_code' => 'USD',
        'terms_and_conditions' => ['en' => 'Order terms'],
    ]);

    $user = User::create([
        'name' => 'John',
        'email' => 'john@example.com',
        'phone' => '1234567',
        'password' => Hash::make('password'),
        'terms_accepted' => true,
        'subscribe_to_newsletter' => false,
    ]);

    $order = Order::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'status' => 'accepted',
        'pay_status' => 'paid',
        'total' => 0,
        'discount' => 0,
        'final_total' => 0,
    ]);

    $this->actingAs($user);

    $this->get(route('orders.show', $order))
        ->assertSeeText('Order terms');
});
