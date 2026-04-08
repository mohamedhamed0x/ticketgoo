<?php

use App\Models\GameType;
use Illuminate\Support\Str;

it('links footer news to news route', function () {
    config(['app.key' => Str::random(32)]);

    GameType::create([
        'name' => ['en' => 'Football'],
        'main_text' => ['en' => 'Main'],
        'sub_text' => ['en' => 'Sub'],
    ]);

    $response = $this->get('/');

    $response->assertSee(route('news.index'), false);
});
