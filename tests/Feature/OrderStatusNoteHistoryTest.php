<?php

use App\Models\{Admin, Event, GameType, League, Order, Stadium, Team, User};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('records note history when updating order', function () {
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

    $order = Order::create([
        'event_id' => $event->id,
        'user_id' => $user->id,
        'status' => 'in_review',
        'pay_status' => 'unpaid',
        'total' => 100,
        'discount' => 0,
        'final_total' => 100,
    ]);

    $this->actingAs($admin, 'admin');

    $this->put(route('dashboard.orders.update', $order), [
        'status' => 'accepted',
        'status_note' => 'Reviewed order',
    ]);

    $this->assertDatabaseHas('order_status_notes', [
        'order_id' => $order->id,
        'status' => 'accepted',
        'note' => 'Reviewed order',
    ]);

    $this->get(route('dashboard.orders.show', $order))
        ->assertSee('Reviewed order');
});

