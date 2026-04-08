<?php

namespace App\Providers;

use App\Models\Order;
use App\Policies\OrderPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\GameType;
use App\Observers\OrderObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ((bool) config('app.force_https', false)) {
            URL::forceScheme('https');
        }

        \App\Models\GameType::observe(\App\Observers\GameTypeObserver::class);
        \App\Models\League::observe(\App\Observers\LeagueObserver::class);
        \App\Models\Event::observe(\App\Observers\EventObserver::class);
        \App\Models\News::observe(\App\Observers\NewsObserver::class);
        \App\Models\Order::observe(OrderObserver::class);

        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        Paginator::useBootstrapFour();

        Gate::policy(\App\Models\Order::class, \App\Policies\OrderPolicy::class);

        Gate::before(function ($user, $ability) {
            return $user instanceof \App\Models\Admin && $user->hasRole('Super Admin') ? true : null;
        });

        View::composer('website.layouts.app', function ($view) {
            $view->with('gameTypes', Cache::remember('game_types:all', now()->addMinutes(30), function () {
                return GameType::all();
            }));
        });

    }
}
