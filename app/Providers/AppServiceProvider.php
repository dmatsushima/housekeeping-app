<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\paginator;
use Illuminate\Support\Facades\View;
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
    Paginator::useBootstrapFive();
    Paginator::useBootstrapFour();

    // テーブルが存在する場合のみ共有
    if (\Schema::hasTable('categories')) {
        View::share('categories', $this->shareCategories());
    }
}


    private function shareCategories(){
        return Category::all();
    }
}
