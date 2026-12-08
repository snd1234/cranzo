<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class CategoryServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {
            $categories = Cache::remember('header_product_categories', 3600, function () {
                return Category::with('subcategories')
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get();
            });

            $view->with('headerCategories', $categories);
        });
    }
}
