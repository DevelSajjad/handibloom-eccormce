<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promo extends Model
{
    protected $fillable = ['code', 'percent', 'min_subtotal', 'is_active', 'position'];

    protected $casts = [
        'percent' => 'integer',
        'min_subtotal' => 'integer',
        'is_active' => 'boolean',
        'position' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('code');
    }

    public function discountFor(int $subtotal): int
    {
        if ($this->min_subtotal && $subtotal < $this->min_subtotal) {
            return 0;
        }

        return (int) round($subtotal * ($this->percent / 100));
    }

    public function usages(): HasMany
    {
        return $this->hasMany(PromoUsage::class);
    }

    /**
     * A code is spent for a customer once they've placed an order with it.
     */
    public function usedBy(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        return $this->usages()->where('user_id', $userId)->exists();
    }

    /**
     * Why this code can't be used by the given customer, or null if it can.
     * Single use is checked separately at redemption, inside the order transaction.
     */
    public function blockedReason(?int $userId, int $subtotal): ?string
    {
        if ($this->usedBy($userId)) {
            return 'You have already used '.$this->code.'. Each code works once per customer.';
        }

        if ($this->min_subtotal && $subtotal < $this->min_subtotal) {
            return 'Spend '.money($this->min_subtotal).' or more to use '.$this->code.'.';
        }

        return null;
    }
}
