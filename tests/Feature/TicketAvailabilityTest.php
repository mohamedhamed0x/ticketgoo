<?php

use App\Models\{Event, GameType, League, Order, OrderTicket, Stadium, Team, Ticket, User};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('calculates available seats based on existing orders', function () {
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
        'max_tickets' => 10,
        'is_singles' => false,
        'is_sold_out' => false,
        'type' => 'regular',
        'split_type' => 'none',
    ]);

    $order = Order::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'status' => 'accepted',
        'pay_status' => 'paid',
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

    $canceledOrder = Order::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'status' => 'rejected',
        'pay_status' => 'unpaid',
        'total' => 300,
        'discount' => 0,
        'final_total' => 300,
    ]);

    OrderTicket::create([
        'order_id' => $canceledOrder->id,
        'ticket_id' => $ticket->id,
        'quantity' => 3,
        'unit_price' => 100,
        'total_price' => 300,
    ]);

    expect($ticket->fresh()->available_tickets)->toBe(8);
});

