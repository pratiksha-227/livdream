<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Zone;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share zones variable with customer layout
        View::composer('layouts.customer-nav', function ($view) {
            $view->with('zones', Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get());
        });
    }
}
