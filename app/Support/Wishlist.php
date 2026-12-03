<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class Wishlist
{
    private const KEY = 'wishlist';

    /**
     * @return array<int, int> product ids
     */
    public function ids(): array
    {
        return Session::get(self::KEY, []);
    }

    public function has(int $productId): bool
    {
        return in_array($productId, $this->ids(), true);
    }

    public function toggle(int $productId): bool
    {
        $ids = $this->ids();
        $index = array_search($productId, $ids, true);

        if ($index === false) {
            $ids[] = $productId;
            Session::put(self::KEY, $ids);

            return true; // added
        }

        unset($ids[$index]);
        Session::put(self::KEY, array_values($ids));

        return false; // removed
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    public function count(): int
    {
        return count($this->ids());
    }

    /**
     * @return \Illuminate\Support\Collection<int, Product>
     */
    public function products()
    {
        $ids = $this->ids();
        if (empty($ids)) {
            return collect();
        }

        $products = Product::with('category', 'maker')->whereIn('id', $ids)->get();

        // Preserve wishlist ordering.
        return $products->sortBy(fn ($p) => array_search($p->id, $ids, true))->values();
    }
}
