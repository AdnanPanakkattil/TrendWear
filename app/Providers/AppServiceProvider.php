<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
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
        Schema::defaultStringLength(191);

        // Theme colors of the logged in user for the admin layout
        View::composer('backend.layouts.backendLayout', function ($view) {
            $view->with('userThemePalette', User::resolveThemePalette(auth()->user()?->theme_color));
        });
    }
}
