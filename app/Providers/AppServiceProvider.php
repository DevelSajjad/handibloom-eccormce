<?php

namespace App\Providers;

use App\Support\Cart;
use App\Support\Wishlist;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cart::class);
        $this->app->singleton(Wishlist::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $cart = app(Cart::class);

            $view->with([
                'cartCount' => $cart->count(),
                'wishCount' => app(Wishlist::class)->count(),
            ]);
        });

        View::composer(['partials.cart-drawer'], function ($view) {
            $cart = app(Cart::class);

            $view->with([
                'cartLines' => $cart->lines(),
                'cartSubtotal' => $cart->subtotal(),
                'cartShipping' => $cart->shipping(),
                'cartToFree' => $cart->amountToFreeShipping(),
                'cartFreePct' => $cart->freeShippingPercent(),
            ]);
        });
    }
}
