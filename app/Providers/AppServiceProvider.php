<?php

namespace App\Providers;

use App\Models\Booking;
use App\Observers\BookingObserver;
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
        // Register the Booking Observer for Orbita Kenya
        if (class_exists(Booking::class) && class_exists(BookingObserver::class)) {
            Booking::observe(BookingObserver::class);
        }
    }
}