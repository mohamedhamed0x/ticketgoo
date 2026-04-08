<?php

use App\Models\{User, Event, Stadium, League, Team, GameType};
use Illuminate\Support\Facades\Hash;

it('redirects to contact info after otp verification when cart event is in session', function () {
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

    $user = User::create([
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'phone' => '1234567',
        'password' => Hash::make('password'),
        'terms_accepted' => true,
        'subscribe_to_newsletter' => false,
        'code' => '123456',
    ]);

    $cart = [1 => 2];
    $promo = ['code' => 'SAVE10', 'discount' => 10];

    $response = $this->withSession([
            'otp_user_id' => $user->id,
            'cart_event_id' => $event->id,
            'cart' => $cart,
            'promo' => $promo,
        ])
        ->post('/verify-otp', ['code' => '123456']);

    $response->assertRedirect(route('ticket.contact-info', ['event' => $event->id]));
    $response->assertSessionHas('cart', $cart);
    $response->assertSessionHas('cart_event_id', $event->id);
    $response->assertSessionHas('promo', $promo);
});

