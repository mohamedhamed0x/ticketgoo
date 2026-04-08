<?php

use App\Models\Event;
use App\Models\Team;
use App\Models\League;
use Illuminate\Support\Str;

it('displays the event time on match card', function () {
    config(['app.key' => Str::random(32)]);

    $event = new Event([
        'date' => '2025-01-01',
        'full_date' => '2025-01-01 18:30:00',
    ]);
    $event->id = 1;
    $event->setRelation('team1', new Team(['name' => ['en' => 'Team 1']]));
    $event->setRelation('team2', new Team(['name' => ['en' => 'Team 2']]));
    $event->setRelation('league', new League(['name' => ['en' => 'League']]));

    $html = view('website.components.match-card', ['event' => $event])->render();

    expect($html)->toContain('06:30 PM');
});

it('displays the event time on race card', function () {
    config(['app.key' => Str::random(32)]);

    $event = new Event([
        'date' => '2025-01-01',
        'full_date' => '2025-01-01 18:30:00',
        'name' => ['en' => 'Race Event'],
    ]);

    $html = view('website.components.race-card', ['event' => $event])->render();

    expect($html)->toContain('06:30 PM');
});
