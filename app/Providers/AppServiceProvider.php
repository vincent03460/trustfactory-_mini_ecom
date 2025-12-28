<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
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
        View::composer('layouts.navigation', function ($view) {
            $cartCount = 0;
            if (Auth::check()) {
                $cartService = new CartService;
                $cartCount = $cartService->getItemCount(Auth::id());
            }
            $view->with('cartCount', $cartCount);
        });
    }
}
