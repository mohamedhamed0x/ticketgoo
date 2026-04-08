<?php

use App\Models\Admin;
use App\Models\Stadium;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('filters stadiums case-insensitively by name and city', function () {
    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    Stadium::create([
        'name' => ['en' => 'Wembley'],
        'city' => ['en' => 'London'],
        'country' => ['en' => 'Country'],
    ]);

    Stadium::create([
        'name' => ['en' => 'Old Trafford'],
        'city' => ['en' => 'Manchester'],
        'country' => ['en' => 'Country'],
    ]);

    $this->actingAs($admin, 'admin');

    $response = $this->get(route('dashboard.stadiums.index', ['text' => 'wemBLEY']));
    $response->assertStatus(200);
    $response->assertSee('Wembley');
    $response->assertDontSee('Old Trafford');

    $response = $this->get(route('dashboard.stadiums.index', ['city' => 'manCHESTER']));
    $response->assertStatus(200);
    $response->assertSee('Old Trafford');
    $response->assertDontSee('Wembley');
});
