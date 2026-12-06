<?php

use App\Support\Cart;
use App\Support\Wishlist;

if (! function_exists('money')) {
    /**
     * Format an integer taka amount the way the storefront does: ৳1,234.
     */
    function money(int|float|null $amount): string
    {
        return "\u{09F3}".number_format((int) $amount);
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
     * Resolve a promo code to a percentage (0.10 = 10%), or null when invalid/inactive.
     */
    function promo_discount(?string $code): ?float
    {
        if (! $code) {
            return null;
        }

        $promo = \App\Models\Promo::query()->where('code', strtoupper($code))->first();

        if (! $promo || ! $promo->is_active) {
            return null;
        }

        return $promo->percent / 100;
    }
}
