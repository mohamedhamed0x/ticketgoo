<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Webhook\StripeWebhookController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});



Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])
    ->middleware('throttle:30,1')
    ->name('stripe.webhook');

require __DIR__.'/website.php';
