<?php

use App\Models\{Admin, Event, GameType, League, Order, OrderTicket, Stadium, Team, Ticket, User};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('shows currency symbol for order totals in dashboard', function () {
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
        'currency_code' => 'USD',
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

    $order = Order::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'status' => 'in_review',
        'pay_status' => 'unpaid',
        'total' => 200,
        'discount' => 0,
        'final_total' => 200,
    ]);

    OrderTicket::create([
        'order_id' => $order->id,
        'ticket_id' => $ticket->id,
        'quantity' => 2,
        'unit_price' => 100,
        'total_price' => 200,
    ]);

    $this->actingAs($admin, 'admin');

    $this->get(route('dashboard.orders.index'))
        ->assertSee('$200');

    $this->get(route('dashboard.orders.show', $order))
        ->assertSee('$200');
});

