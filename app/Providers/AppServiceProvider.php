<?php

namespace App\Providers;

use App\Services\Marketplace\MarketplaceProductService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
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
        Paginator::defaultView('vendor.pagination.bootstrap-5');
        Paginator::defaultSimpleView('vendor.pagination.simple-bootstrap-5');
        Paginator::useBootstrapFive();

        // The sport menu is part of every public page.
        View::composer('marketplace.partials.navbar', fn ($view) => $view->with('navSports', app(MarketplaceProductService::class)->filterCategories()));

        // Public forms: enough for a person who corrects mistakes, too slow for a spam script.
        RateLimiter::for('submissions', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}
