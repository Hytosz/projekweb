<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // register middleware alias 'admin' (Laravel 12 style)
        Route::aliasMiddleware('admin', IsAdmin::class);
    }
}
