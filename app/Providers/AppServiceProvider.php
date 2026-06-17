<?php

namespace App\Providers;

use App\Support\OrderingGate;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('vendor.pagination.admin');

        View::composer([
            'frontend.menu.index',
            'frontend.menu.show',
            'frontend.orders.create',
        ], function ($view): void {
            $view->with('orderTable', OrderingGate::sessionTable());
        });
    }
}
