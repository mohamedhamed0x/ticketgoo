<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

it('sends a new otp when an unverified user logs in', function () {
    Mail::fake();

    $user = User::create([
        'name' => 'John',
        'email' => 'john@example.com',
        'phone' => '5555555',
        'password' => Hash::make('password'),
        'terms_accepted' => true,
        'subscribe_to_newsletter' => false,
    ]);

    $response = $this->post('/login', [
        'email' => 'john@example.com',
        'password' => 'password',
    ]);

    $response->assertSessionHas('otp_required', true);
    $response->assertSessionHas('otp_user_id', $user->id);

    $user->refresh();
    expect($user->code)->toBe('123456');
});
