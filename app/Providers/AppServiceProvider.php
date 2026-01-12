<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Rating;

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
        view()->composer('*', function($view){
            if(Auth::check()){
                $userId = Auth::user()->id;

                $totalQuantity = Cart::where('users_id', $userId)->sum('quantity');
                $carts = Cart::orderBy('created_at','ASC')->get();
                $totalFavorite = Favorite::where('users_id', $userId)->count();
                $categories = Category::orderBy('name','ASC')->get();

                $view->with(compact('totalQuantity','carts','totalFavorite','categories'));
            }   

            $categories = Category::orderBy('name','ASC')->get();
            // $ratingAvg = Rating::where('product_id', $product->id)->avg('rating');

            $view->with('categories',$categories);
            // $view->with('ratingAvg',$ratingAvg);
        });

        Paginator::useBootstrap();
    }
}
