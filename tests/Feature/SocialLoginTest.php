<?php

use App\Models\{Event, GameType, League, Stadium, Team};
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Symfony\Component\HttpFoundation\RedirectResponse;

function createEventForSocialLogin(): Event
{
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

    return Event::create([
        'name' => ['en' => 'Event'],
        'stadium_id' => $stadium->id,
        'league_id' => $league->id,
        'team1_id' => $team1->id,
        'team2_id' => $team2->id,
        'currency_code' => 'USD',
    ]);
}

function mockSocialiteRedirectDriver(): void
{
    $driver = \Mockery::mock();
    $driver->shouldReceive('redirect')->andReturn(new RedirectResponse('https://social.test/redirect'));

    Socialite::shouldReceive('driver')
        ->with(\Mockery::type('string'))
        ->andReturnUsing(function ($provider) use ($driver) {
            if ($provider === 'facebook') {
                $driver->shouldReceive('scopes')->once()->with(['email'])->andReturnSelf();
            }

            return $driver;
        });
}

function mockSocialiteUser(bool $includePhone = true): void
{
    $raw = $includePhone ? ['phone' => '+123456789'] : [];

    $socialiteUser = (new SocialiteUser())
        ->setRaw($raw)
        ->map([
            'id' => 'social-id',
            'name' => 'Social User',
            'email' => 'social@example.com',
            'nickname' => null,
            'avatar' => null,
        ]);

    $driver = \Mockery::mock();
    $driver->shouldReceive('user')->andReturn($socialiteUser);

    Socialite::shouldReceive('driver')
        ->with(\Mockery::type('string'))
        ->andReturn($driver);
}

it('stores the redirect_to parameter as the intended url when starting social login', function () {
    mockSocialiteRedirectDriver();

    $this->get(route('social.redirect', ['provider' => 'google', 'redirect_to' => '/ticket-selection/1/contact-info']))
        ->assertRedirect('https://social.test/redirect');

    expect(session('url.intended'))->toBe(url('/ticket-selection/1/contact-info'));
});

it('redirects to contact info when returning from provider with a cart event and no intended url', function () {
    $event = createEventForSocialLogin();

    mockSocialiteUser();

    $this->withSession([
        'cart_event_id' => $event->id,
        'cart' => [1 => 1],
    ])->get(route('social.callback', 'google'))
        ->assertRedirect(route('ticket.contact-info', ['event' => $event->id]));
});

it('prioritises an existing intended url over cart redirects after social login', function () {
    $event = createEventForSocialLogin();

    mockSocialiteUser();

    $this->withSession([
        'cart_event_id' => $event->id,
        'url.intended' => route('website.profile'),
        'cart' => [1 => 1],
    ])->get(route('social.callback', 'google'))
        ->assertRedirect(route('website.profile'));
});

it('redirects back to the intended url when profile data is incomplete', function () {
    $event = createEventForSocialLogin();

    mockSocialiteUser(false);

    $redirectUrl = route('ticket.contact-info', ['event' => $event->id]);

    $this->withSession([
        'url.intended' => $redirectUrl,
        'cart_event_id' => $event->id,
        'cart' => [1 => 1],
    ])->get(route('social.callback', 'google'))
        ->assertRedirect($redirectUrl)
        ->assertSessionHas('status', __('You must complete your information.'));
});

it('falls back to the profile page when details are missing and no redirect is set', function () {
    mockSocialiteUser(false);

    $this->get(route('social.callback', 'google'))
        ->assertRedirect(route('website.profile'))
        ->assertSessionHas('status', __('You must complete your information.'));
});

afterEach(function () {
    session()->forget(['url.intended', 'cart_event_id', 'cart']);
    \Mockery::close();
});
