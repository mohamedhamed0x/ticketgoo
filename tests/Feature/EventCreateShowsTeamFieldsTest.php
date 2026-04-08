<?php

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('shows team selection fields when creating an event', function () {
    $admin = Admin::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    config(['app.key' => Str::random(32)]);

    $this->actingAs($admin, 'admin');

    $response = $this->get(route('dashboard.events.create'));

    $response->assertSee('name="team1_id"', false);
    $response->assertSee('name="team2_id"', false);
});
