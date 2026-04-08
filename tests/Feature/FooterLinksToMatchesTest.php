<?php

use App\Models\GameType;
use App\Models\League;
use App\Models\Team;
use Illuminate\Support\Str;

it('links footer clubs and leagues to filtered matches', function () {
    config(['app.key' => Str::random(32)]);

    $gameType = GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $league = League::create([
        'game_type_id' => $gameType->id,
        'name' => ['en' => 'League A'],
        'is_popular' => true,
    ]);

    $team = Team::create([
        'name' => ['en' => 'Team A'],
        'is_popular' => true,
    ]);

    $response = $this->get('/');

    $response->assertSee(route('football.matches', ['league' => $league->id]), false);
    $response->assertSee(route('football.matches', ['team' => $team->id]), false);
});
