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
        // Admin → Audit Logs
        \App\Support\Audit::boot();

        // Admin → Ctrl+Z undo of saved changes
        \App\Support\Undo::boot();
    }
}
