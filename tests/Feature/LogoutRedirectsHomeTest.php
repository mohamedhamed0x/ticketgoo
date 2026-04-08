<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('logs the user out and redirects home', function () {
    $user = User::create([
        'name' => 'Jane',
        'email' => 'jane@example.com',
        'phone' => '1234567',
        'password' => Hash::make('password'),
        'terms_accepted' => true,
        'subscribe_to_newsletter' => false,
    ]);

    $response = $this->actingAs($user)->post('/logout');

    $response->assertRedirect('/');
    $this->assertGuest();
});
