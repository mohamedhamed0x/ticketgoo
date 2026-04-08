<?php

use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use function Pest\Laravel\post;

it('stores contact message in the database', function () {
    Mail::fake();

    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true], 200),
    ]);

    $response = post(route('website.contact.submit'), [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'message' => 'Hello there',
        'g-recaptcha-response' => 'token',
    ]);

    $response->assertSessionHas('status');
    Mail::assertNothingSent();
    expect(Contact::where('email', 'john@example.com')->exists())->toBeTrue();
});

it('validates incorrect captcha', function () {
    Http::fake([
        'www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false], 200),
    ]);

    $response = post(route('website.contact.submit'), [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'message' => 'Hi',
        'g-recaptcha-response' => 'invalid',
    ]);

    $response->assertSessionHasErrors('g-recaptcha-response');
});
