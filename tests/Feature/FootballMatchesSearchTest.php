<?php

use App\Models\{GameType, League, Team};
use Illuminate\Support\Str;

it('returns leagues and teams suggestions for single-character queries', function () {

    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $league = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'Ar League'],
        'is_popular' => true,
        'image' => 'league.png',
    ]);

    $team = Team::create([
        'name' => ['en' => 'Ar Team'],
        'is_popular' => true,
        'image' => 'team.png',
    ]);

    $response = $this->getJson(route('football.matches.search', ['q' => 'A']));


    $response->assertStatus(200);
    $response->assertJsonFragment([
        'type' => 'league',
        'id' => $league->id,
        'name' => 'Ar League',
        'image' => url('league.png'),
    ]);
    $response->assertJsonFragment([
        'type' => 'team',
        'id' => $team->id,
        'name' => 'Ar Team',
        'image' => url('team.png'),
    ]);
});
