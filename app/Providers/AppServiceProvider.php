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
        try {
            $setting = \App\Models\Setting::first();
            \Illuminate\Support\Facades\View::share('setting', $setting);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\View::share('setting', null);
        }
    }
}
