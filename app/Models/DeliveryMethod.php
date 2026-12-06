<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DeliveryMethod extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'fee', 'free_threshold', 'is_active', 'position'];

    protected $casts = [
        'fee' => 'integer',
        'free_threshold' => 'integer',
        'is_active' => 'boolean',
        'position' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('name');
    }

    public function feeFor(int $subtotal): int
    {
        if ($this->free_threshold && $subtotal >= $this->free_threshold) {
            return 0;
        }

        return $this->fee;
    }

    /**
     * The storefront sprite icon that best describes this option.
     */
    public function icon(): string
    {
        $slug = $this->slug;

        return match (true) {
            str_contains($slug, 'pickup'), str_contains($slug, 'studio'), str_contains($slug, 'collect') => 'i-pin',
            str_contains($slug, 'express'), str_contains($slug, 'fast'), str_contains($slug, 'quick') => 'i-truck',
            default => 'i-box',
        };
    }

    /**
     * Whether this option is free because the free-shipping threshold was met.
     */
    public function freeUnlockedAt(int $subtotal): bool
    {
        return (bool) $this->free_threshold
            && $this->fee > 0
            && $subtotal >= $this->free_threshold;
    }
}
