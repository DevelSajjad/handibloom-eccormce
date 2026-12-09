<?php

use App\Support\Cart;
use App\Support\Wishlist;

if (! function_exists('site')) {
    /**
     * The one settings row. Not memoised on purpose: the admin can change the
     * name and re-render within a single request cycle (and in tests), so a
     * cached instance would go stale.
     */
    function site(): \App\Models\SiteSetting
    {
        return \App\Models\SiteSetting::current();
    }
}

if (! function_exists('page_title')) {
    /**
     * Build a document title from the admin-configured site name, so renaming
     * the store renames every page title with it.
     *
     * page_title()                       -> "HandiBloom — Handmade with Love"
     * page_title('Your cart')            -> "Your cart — HandiBloom"
     * page_title('Orders', 'Console')    -> "Orders — HandiBloom Console"
     */
    function page_title(?string $section = null, ?string $suffix = null): string
    {
        $site = site();
        $name = trim((string) $site->site_name) ?: 'HandiBloom';
        $brand = $suffix ? $name.' '.$suffix : $name;

        if ($section === null || trim($section) === '') {
            $tagline = trim((string) $site->tagline);

            return $tagline !== '' ? $name.' — '.$tagline : $name;
        }

        return trim($section).' — '.$brand;
    }
}

if (! function_exists('page_description')) {
    /**
     * Meta description with the store name substituted, so a rename carries
     * through to search results too. Pass {site} wherever the name belongs.
     */
    function page_description(string $text): string
    {
        $name = trim((string) site()->site_name) ?: 'HandiBloom';

        return str_replace('{site}', $name, $text);
    }
}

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
