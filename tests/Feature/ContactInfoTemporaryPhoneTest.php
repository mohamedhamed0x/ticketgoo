<?php

use App\Models\{Event, GameType, League, Stadium, Team, Ticket, User};
use Illuminate\Support\Str;

it('requires entering phone when user has temporary phone from social login', function () {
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

    $ticket = Ticket::create([
        'event_id' => $event->id,
        'football_ticket_net_id' => 'ticket-'.Str::random(8),
        'price' => 100,
        'currency_code' => 'USD',
        'fee' => 0,
        'max_tickets' => 10,
    ]);

    $user = User::factory()->create([
        'phone' => 'tmp-'.Str::uuid(),
        'terms_accepted' => true,
    ]);

    $response = $this->actingAs($user)
        ->withSession([
            'cart' => [$ticket->id => 1],
            'cart_event_id' => $event->id,
        ])
        ->get(route('ticket.contact-info', $event));

    $response->assertOk();

    $document = new DOMDocument();
    @$document->loadHTML($response->getContent());

    $phoneInput = null;
    foreach ($document->getElementsByTagName('input') as $inputElement) {
        if ($inputElement->getAttribute('id') === 'phone') {
            $phoneInput = $inputElement;
            break;
        }
    }

    expect($phoneInput)->not->toBeNull();
    expect($phoneInput->getAttribute('value'))->toBe('');
    expect($phoneInput->hasAttribute('readonly'))->toBeFalse();
    expect($phoneInput->hasAttribute('required'))->toBeTrue();
});
