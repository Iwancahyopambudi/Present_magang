<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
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
        /**
         * ==========================================
         * LOGIN RATE LIMITER (ANTI BRUTE FORCE)
         * ==========================================
         * Maksimal 5 percobaan login per menit per IP
         */
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(
                $request->email.$request->ip()
            );
        });

        /**
         * ==========================================
         * REGISTER RATE LIMITER
         * ==========================================
         * Maksimal 3 percobaan register per menit per IP
         */
        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(3)->by(
                $request->ip()
            );
        });
    }
}