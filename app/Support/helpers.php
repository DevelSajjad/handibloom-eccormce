<?php

use App\Support\Cart;
use App\Support\Wishlist;

if (! function_exists('money')) {
    /**
     * Format an integer rupee amount the way the storefront does: ₹1,234.
     */
    function money(int|float|null $amount): string
    {
        return "\u{20B9}".number_format((int) $amount);
    }
}

if (! function_exists('cart')) {
    function cart(): Cart
    {
        return app(Cart::class);
    }
}

if (! function_exists('wishlist')) {
    function wishlist(): Wishlist
    {
        return app(Wishlist::class);
    }
}

if (! function_exists('promo_discount')) {
    /**
     * Resolve a promo code to a percentage, or null when invalid.
     */
    function promo_discount(?string $code): ?float
    {
        if (! $code) {
            return null;
        }

        return config('store.promos.'.strtoupper($code));
    }
}
