<?php

use App\Models\GameType;
use Illuminate\Support\Str;

it('displays selected game type on the home page', function () {
    config(['app.key' => Str::random(32)]);

    GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Football Main'],
        'sub_text' => ['en' => 'Football Sub'],
    ]);

    GameType::create([
        'name' => ['en' => 'NBA'],
        'main_text' => ['en' => 'NBA Main'],
        'sub_text' => ['en' => 'NBA Sub'],
    ]);

    $response = $this->get('/?game=NBA');

    $response->assertOk();
    $response->assertSee('NBA Main');
    $response->assertDontSee('Football Main');
});

