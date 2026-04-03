<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Investment;
use App\Observers\BookingObserver;
use App\Observers\InvestmentObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;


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
        Booking::observe(BookingObserver::class);

        View::composer('*', function ($view) {
            
            // Cache for 6 hours to prevent rate limits
            $appVersion = Cache::remember('github_latest_commit', 21600, function () {
                try {
                    $token = config('services.github.token');
                    $owner = config('services.github.owner');
                    $repo = config('services.github.repo');

                    // If token is missing, fail gracefully
                    if (!$token || !$owner || !$repo) return 'v1.0.0';

                    // FETCHING THE LATEST COMMIT ON THE MAIN BRANCH
                    $response = Http::withToken($token)
                        ->withHeaders(['User-Agent' => 'Kesariya-Gold'])
                        ->get("https://api.github.com/repos/{$owner}/{$repo}/commits/raihan");

                    if ($response->successful()) {
                        // Grab the first 7 characters of the commit hash (e.g., 'a1b2c3d')
                        $sha = substr($response->json('sha'), 0, 7);
                        return "Build " . $sha; 
                    }
                    
                    return 'v1.0.0';

                } catch (\Exception $e) {
                    Log::error("GitHub Fetch Failed: " . $e->getMessage());
                    return 'v1.0.0'; 
                }
            });

            $view->with('appVersion', $appVersion);
        });
    }
}
