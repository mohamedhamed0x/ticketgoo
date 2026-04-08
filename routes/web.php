<?php

use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Website\CartController;
use App\Http\Controllers\Website\CheckoutAuthController;
use App\Http\Controllers\Website\ContactController;
use App\Http\Controllers\Website\FootballMatchController;
use App\Http\Controllers\Website\GameLeagueController;
use App\Http\Controllers\Website\GameMatchController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\NewsCommentController;
use App\Http\Controllers\Website\NewsController;
use App\Http\Controllers\Website\OrderController;
use App\Http\Controllers\Website\PageController;
use App\Http\Controllers\Website\PaymentCallbackController;
use App\Http\Controllers\Website\ProfileController;
use App\Http\Controllers\Website\SearchController;
use App\Http\Controllers\Website\SitemapController;
use App\Http\Controllers\Website\TeamController;
use App\Http\Controllers\Website\TicketSelectionController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');
Route::post('/news/{news}/comments', [NewsCommentController::class, 'store'])
    ->middleware('auth')
    ->name('news.comments.store');
Route::get('/football-matches', [FootballMatchController::class, 'index'])->name('football.matches');
Route::get('/search', [SearchController::class, 'index'])->name('search.global');
Route::get('/football-matches/search', [FootballMatchController::class, 'search'])->name('football.matches.search');
Route::get('/matches', [GameMatchController::class, 'index'])->name('matches.index');

Route::get('/contact', [ContactController::class, 'show'])->name('website.contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('website.contact.submit');

Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/leagues', [GameLeagueController::class, 'index'])->name('leagues.index');
Route::get('/leagues/{league}', [GameLeagueController::class, 'show'])->name('leagues.show');
Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');

Route::get('/ticket-selection/{event}', [TicketSelectionController::class, 'show'])
    ->name('ticket.selection');

Route::post('/cart', [CartController::class, 'add'])
    ->name('cart.add');

Route::get('/ticket-selection/{event}/contact-info', [TicketSelectionController::class, 'contactInfo'])
    ->name('ticket.contact-info');

Route::post('/ticket-selection/{event}/contact-info', [TicketSelectionController::class, 'storeContactInfo'])
    ->name('ticket.contact-info.store');

Route::post('/checkout/auth/lookup', [CheckoutAuthController::class, 'lookup'])
    ->middleware('web')
    ->name('checkout.auth.lookup');

Route::post('/ticket-selection/{event}/apply-coupon', [TicketSelectionController::class, 'applyCoupon'])
    ->name('ticket.apply-coupon');
Route::delete('/ticket-selection/{event}/apply-coupon', [TicketSelectionController::class, 'removeCoupon'])
    ->name('ticket.remove-coupon');

Route::get('/payment/verify', [PaymentCallbackController::class, 'verify'])
    ->middleware(['web', 'throttle:120,1'])
    ->name('payment.verify');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('website.profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/verify-email', [ProfileController::class, 'verifyEmail'])->name('profile.verifyEmail');
    Route::get('/tickets-history', [OrderController::class, 'index'])->name('website.tickets-history');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/ticket-download', [OrderController::class, 'downloadTicket'])->name('orders.ticket-download');
    Route::get('/orders/{order}/success', [PaymentCallbackController::class, 'success'])->name('orders.success');
    Route::get('/orders/{order}/payment-failed', [PaymentCallbackController::class, 'failed'])->name('orders.payment-failed');
    Route::post('/orders/{order}/retry-payment', [PaymentCallbackController::class, 'retry'])->name('orders.retry-payment');
    Route::get('/payment/status/{order}', [PaymentCallbackController::class, 'status'])->name('payment.status');
    Route::view('/security', 'website.security')->name('website.security');
    Route::put('/security', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::view('/login', 'website.auth.login')->name('website.login');
Route::view('/register', 'website.auth.register')->name('website.register');
Route::get('/verify-otp', [OtpController::class, 'show'])->name('website.verify');

Route::middleware('guest')->group(function () {
    Route::get('/auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])
        ->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])
        ->name('social.callback');
});
require __DIR__.'/dashboard.php';
require __DIR__.'/auth.php';
