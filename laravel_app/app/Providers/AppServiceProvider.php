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
        // Share pengaturan toko secara global ke semua view termasuk sidebar admin
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            try {
                $globalSettings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
                $view->with('globalSettings', $globalSettings);
            } catch (\Throwable $e) {
                $view->with('globalSettings', []);
            }
        });
    }
}
