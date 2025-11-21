<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;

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
    // deli kategorije sa svim blade view-ima
    view()->composer('*', function ($view) {
        $categories = Category::with('children')->whereNull('parent_id')->get();
        $view->with('sidebarCategories', $categories);
    });
}
}
