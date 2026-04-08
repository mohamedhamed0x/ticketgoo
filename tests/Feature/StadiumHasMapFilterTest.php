<?php

use App\Models\Admin;
use App\Models\Stadium;
use App\Models\StadiumMap;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('filters stadiums by presence of map', function () {
    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $stadiumWithMap = Stadium::create([
        'name' => ['en' => 'With Map'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    StadiumMap::create([
        'stadium_id' => $stadiumWithMap->id,
        'svg_url' => 'map.svg',
    ]);

    $stadiumWithoutMap = Stadium::create([
        'name' => ['en' => 'Without Map'],
        'city' => ['en' => 'City'],
        'country' => ['en' => 'Country'],
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->get(route('dashboard.stadiums.index', ['has_map' => 1]));
    $response->assertStatus(200);
    $response->assertSee('With Map');
    $response->assertDontSee('Without Map');

    $response = $this->get(route('dashboard.stadiums.index', ['has_map' => 0]));
    $response->assertStatus(200);
    $response->assertSee('Without Map');
    $response->assertDontSee('With Map');
});

