<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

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
        // Авторизация: 5 попыток в минуту
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Регистрация: 3 в час
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(3)->by($request->ip());
        });

        // Отзывы: 10 в час
        RateLimiter::for('reviews', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });

        // Промокод: 20 в час
        RateLimiter::for('promocode', function (Request $request) {
            return Limit::perHour(20)->by($request->ip());
        });
    }
}
