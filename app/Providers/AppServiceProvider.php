<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        // Rate limiting is implemented directly in AIController using cache
        // This allows for more control and works in minimal Laravel setup
        // Rate limiting: 10 requests per hour per user (configured in AIController)
    }
}

