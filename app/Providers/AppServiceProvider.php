<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Investment;
use App\Observers\InvestmentObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;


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
        Paginator::useBootstrapFive(); // Forces Bootstrap 5 styling
        Investment::observe(InvestmentObserver::class);

    }
}
