<?php

use Illuminate\Support\Facades\Route;
use App\Models\NewsComment;
use App\Http\Controllers\Dashboard\ApiSportsController;
use App\Http\Controllers\Dashboard\NewsCommentController;


Route::prefix('dashboard')->name('dashboard.')->middleware(['auth:admin', 'verified',\App\Http\Middleware\Language::class])->group(function () {

    // Super Admin Routes
    Route::get('/tenants', [\App\Http\Controllers\Admin\TenantController::class, 'index'])->name('admin.tenants.index');
    Route::get('/tenants/{id}/impersonate', [\App\Http\Controllers\Admin\TenantController::class, 'impersonate'])->name('admin.tenants.impersonate');
    Route::get('/', function () {
        $newCommentsCount = NewsComment::pending()->count();
        return view('dashboard.home', compact('newCommentsCount'));
    })->name('home');

    Route::post('/update-data', [\App\Http\Controllers\Dashboard\HomeController::class, 'updateData'])->name('update-data');

    Route::get('api-sports', [ApiSportsController::class, 'index'])->name('api-sports.index');


    Route::get('lang-ar', function () {
        session()->put('lang', 'ar');
        return back();
    })->name('lang-ar');

    Route::get('lang-en', function () {
        session()->put('lang', 'en');
        return back();
    })->name('lang-en');


    Route::resource('admins', \App\Http\Controllers\Dashboard\AdminController::class);
    Route::resource('roles', \App\Http\Controllers\Dashboard\RoleController::class);

    Route::resource('users', \App\Http\Controllers\Dashboard\UserController::class);



    Route::get('/messages/{type}', [\App\Http\Controllers\Dashboard\HomeController::class, 'message'])->name('messages.index');
    Route::get('/contacts', [\App\Http\Controllers\Dashboard\ContactController::class, 'index'])->name('contacts.index');

    Route::resource('faqs', \App\Http\Controllers\Dashboard\FaqController::class);

    Route::resource('news', \App\Http\Controllers\Dashboard\NewsController::class);
    Route::get('news/{news}/comments', [NewsCommentController::class, 'show'])->name('news.comments');

    Route::get('comments', [NewsCommentController::class, 'index'])->name('comments.index');
    Route::put('comments/{comment}/approve', [NewsCommentController::class, 'approve'])->name('comments.approve');
    Route::put('comments/{comment}/reject', [NewsCommentController::class, 'reject'])->name('comments.reject');

    Route::resource('pages', \App\Http\Controllers\Dashboard\PageController::class);

    Route::resource('leagues', \App\Http\Controllers\Dashboard\LeagueController::class);

    Route::resource('teams', \App\Http\Controllers\Dashboard\TeamController::class);
    Route::post('teams/{team}/toggle-popular', [\App\Http\Controllers\Dashboard\TeamController::class, 'togglePopular'])
        ->name('teams.toggle-popular');

    Route::resource('events', \App\Http\Controllers\Dashboard\EventController::class)->except([
        'show'
    ])->middleware([\App\Http\Middleware\VerifyPlanLimits::class]);
    Route::post('events/{event}/toggle-hot', [\App\Http\Controllers\Dashboard\EventController::class, 'toggleHot'])
        ->name('events.toggle-hot');
    Route::resource('events.tickets', \App\Http\Controllers\Dashboard\TicketController::class)->except([
        'show'
    ]);

    Route::resource('game-types', \App\Http\Controllers\Dashboard\GameTypeController::class);

    Route::resource('stadiums', \App\Http\Controllers\Dashboard\StadiumController::class);

    Route::get('stadium-maps', [\App\Http\Controllers\Dashboard\StadiumMapController::class, 'assignIndex'])->name('stadiums.map.assign.index');
    Route::post('stadium-maps', [\App\Http\Controllers\Dashboard\StadiumMapController::class, 'assignStore'])->name('stadiums.map.assign.store');

    Route::get('stadiums/{stadium}/map', [\App\Http\Controllers\Dashboard\StadiumMapController::class, 'edit'])->name('stadiums.map.edit');
    Route::post('stadiums/{stadium}/map', [\App\Http\Controllers\Dashboard\StadiumMapController::class, 'store'])->name('stadiums.map.store');
    Route::delete('stadiums/{stadium}/map', [\App\Http\Controllers\Dashboard\StadiumMapController::class, 'destroy'])->name('stadiums.map.destroy');

    Route::post('stadiums/{stadium}/sections', [\App\Http\Controllers\Dashboard\StadiumMapSectionController::class, 'store'])
        ->name('stadiums.sections.store');
    Route::put('stadiums/{stadium}/sections/{section}', [\App\Http\Controllers\Dashboard\StadiumMapSectionController::class, 'update'])
        ->name('stadiums.sections.update');
    Route::delete('stadiums/{stadium}/sections/{section}', [\App\Http\Controllers\Dashboard\StadiumMapSectionController::class, 'destroy'])
        ->name('stadiums.sections.destroy');



    Route::resource('system-options', \App\Http\Controllers\Dashboard\OptionController::class)->only([
        'index', 'edit','update'
    ]);

    Route::get('orders/events/{event}/tickets', [\App\Http\Controllers\Dashboard\OrderController::class, 'eventTickets'])
        ->name('orders.event-tickets');
    Route::resource('orders', \App\Http\Controllers\Dashboard\OrderController::class)->except([
        'edit'
    ]);

    Route::resource('promo-codes', \App\Http\Controllers\Dashboard\PromoCodeController::class);

    Route::get('storefront-settings', [\App\Http\Controllers\Dashboard\StorefrontSettingsController::class, 'index'])->name('storefront-settings.index');
    Route::post('storefront-settings', [\App\Http\Controllers\Dashboard\StorefrontSettingsController::class, 'store'])->name('storefront-settings.store');

    Route::get('site-settings', [\App\Http\Controllers\Dashboard\SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('site-settings', [\App\Http\Controllers\Dashboard\SiteSettingController::class, 'update'])->name('settings.update');

});

require __DIR__.'/admin-auth.php';
