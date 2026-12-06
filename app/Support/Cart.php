<?php

namespace App\Support;

use App\Models\DeliveryMethod;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class Cart
{
    public const GIFT_PRICE = 60;
    public const FREE_SHIPPING_THRESHOLD = 999;
    public const SHIPPING_FLAT = 60;
    public const MAX_QTY = 10;

    private const KEY = 'cart';

    /**
     * @return array<int, array{product_id:int, variant:string, qty:int, gift:bool}>
     */
    public function items(): array
    {
        return Session::get(self::KEY, []);
    }

    public function put(array $items): void
    {
        Session::put(self::KEY, array_values($items));
    }

    public function add(Product $product, string $variant, int $qty = 1, bool $gift = false): void
    {
        $items = $this->items();
        $qty = max(1, min(self::MAX_QTY, $qty));

        foreach ($items as &$item) {
            if ($item['product_id'] === $product->id && $item['variant'] === $variant) {
                $item['qty'] = min(self::MAX_QTY, $item['qty'] + $qty);
                $item['gift'] = $item['gift'] || $gift;
                $this->put($items);

                return;
            }
        }
        unset($item);

        $items[] = [
            'product_id' => $product->id,
            'variant' => $variant,
            'qty' => $qty,
            'gift' => $gift,
        ];

        $this->put($items);
    }

    public function setQty(string $key, int $qty): void
    {
        $items = $this->items();
        foreach ($items as &$item) {
            if ($this->key($item) === $key) {
                $item['qty'] = max(1, min(self::MAX_QTY, $qty));
            }
        }
        unset($item);

        $this->put($items);
    }

    public function remove(string $key): void
    {
        $items = array_filter($this->items(), fn ($item) => $this->key($item) !== $key);
        $this->put($items);
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    public function key(array $item): string
    {
        return $item['product_id'].'::'.$item['variant'];
    }

    public function count(): int
    {
        return array_sum(array_column($this->items(), 'qty'));
    }

    /**
     * Hydrated line items with product data + computed totals.
     *
     * @return array<int, array{item:array, product:Product, key:string, line_total:int}>
     */
    public function lines(): array
    {
        $items = $this->items();
        if (empty($items)) {
            return [];
        }

        $products = Product::with('category', 'maker', 'images')
            ->whereIn('id', array_column($items, 'product_id'))
            ->get()
            ->keyBy('id');

        $lines = [];
        foreach ($items as $item) {
            $product = $products->get($item['product_id']);
            if (! $product) {
                continue;
            }
            $lineTotal = $product->price * $item['qty'] + ($item['gift'] ? self::GIFT_PRICE * $item['qty'] : 0);
            $lines[] = [
                'item' => $item,
                'product' => $product,
                'key' => $this->key($item),
                'line_total' => $lineTotal,
            ];
        }

        return $lines;
    }

    public function subtotal(): int
    {
        return array_sum(array_column($this->lines(), 'line_total'));
    }

    public function giftTotal(): int
    {
        $total = 0;
        foreach ($this->lines() as $line) {
            if ($line['item']['gift']) {
                $total += self::GIFT_PRICE * $line['item']['qty'];
            }
        }

        return $total;
    }

    public function shipping(): int
    {
        $subtotal = $this->subtotal();
        if ($subtotal === 0) {
            return 0;
        }

        $method = DeliveryMethod::query()->active()->ordered()->first();

        if ($method) {
            return $method->feeFor($subtotal);
        }

        return $subtotal >= self::FREE_SHIPPING_THRESHOLD ? 0 : self::SHIPPING_FLAT;
    }

    public function total(): int
    {
        return $this->subtotal() + $this->shipping();
    }

    public function amountToFreeShipping(): int
    {
        return max(0, self::FREE_SHIPPING_THRESHOLD - $this->subtotal());
    }

    public function freeShippingPercent(): int
    {
        return (int) min(100, round($this->subtotal() / self::FREE_SHIPPING_THRESHOLD * 100));
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }
}
