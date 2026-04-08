<?php

use App\Models\Admin;
use App\Models\Event;
use App\Models\GameType;
use App\Models\League;
use App\Models\Order;
use App\Models\Stadium;
use App\Models\Team;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('allows admin to create order', function () {
    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'GT'],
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

    $user = User::create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '5555555',
        'password' => Hash::make('password'),
        'terms_accepted' => true,
        'subscribe_to_newsletter' => false,
    ]);

    $ticket = Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 'T1',
        'price' => 100,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 100,
        'is_singles' => false,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->post(route('dashboard.orders.store'), [
        'user_id' => $user->id,
        'event_id' => $event->id,
        'ticket_id' => $ticket->id,
        'quantity' => 2,
    ]);

    $response->assertRedirect(route('dashboard.orders.index'));

    expect(Order::count())->toBe(1);
    $order = Order::first();
    expect($order->total)->toBe(200.0);
    expect($order->user_id)->toBe($user->id);
    expect($order->tickets()->first()->quantity)->toBe(2);
});

