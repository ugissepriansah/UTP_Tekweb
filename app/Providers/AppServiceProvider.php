<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Category;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        View::composer('*', function ($view) {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->get();

        $view->with('categories', $categories);
    });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
