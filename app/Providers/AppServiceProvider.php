<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Models\Seller;
use App\Observers\SellerObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

    public function boot()
    {
        Blade::component('components.soft-card', 'soft-card');
        App::setLocale(Session::get('locale', config('app.locale')));
        // View::share('categories', Category::all());
        // if (Schema::hasTable('categories')) {
        //     // مثال:
        //     view()->share('categories', \App\Models\Category::all());
        // }
        View::composer('*', function ($view) {
            $view->with('cartCount', CartController::getCartCount());
        });
        View::composer('*', function ($view) {
            $view->with('wishlistCount', WishlistController::getwishlistCount());
        });
        // Seller::observe(SellerObserver::class);
    }
}
