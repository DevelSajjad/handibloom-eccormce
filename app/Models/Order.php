<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'name', 'email', 'phone', 'address',
        'shipping_method', 'payment_method', 'subtotal', 'discount',
        'delivery', 'cod_fee', 'total', 'promo', 'status', 'placed_at',
    ];

    protected $casts = [
        'placed_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function stage(): int
    {
        $days = (int) $this->placed_at->diffInDays(now());

        return match (true) {
            $days >= 9 => 4,
            $days >= 6 => 3,
            $days >= 4 => 2,
            $days >= 1 => 1,
            default => 0,
        };
    }

    public static function generateNumber(): string
    {
        return 'HB'.str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
    }
}
