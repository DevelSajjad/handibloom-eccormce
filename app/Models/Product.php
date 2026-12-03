<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'slug', 'name', 'category_id', 'maker_id', 'price', 'compare_price',
        'rating', 'reviews_count', 'sold', 'art', 'tint', 'tag', 'blurb',
        'stock', 'colors', 'sizes', 'materials', 'featured', 'position',
    ];

    protected $casts = [
        'colors' => 'array',
        'sizes' => 'array',
        'materials' => 'array',
        'rating' => 'float',
        'featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function maker(): BelongsTo
    {
        return $this->belongsTo(Maker::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeInCategory(Builder $query, ?string $slug): Builder
    {
        if (! $slug || $slug === 'all') {
            return $query;
        }

        return $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
    }

    public function scopePriceBetween(Builder $query, ?string $range): Builder
    {
        return match ($range) {
            'under400' => $query->where('price', '<', 400),
            '400to600' => $query->whereBetween('price', [400, 600]),
            'over600' => $query->where('price', '>', 600),
            default => $query,
        };
    }

    public function getSavePercentAttribute(): ?int
    {
        if (! $this->compare_price || $this->compare_price <= $this->price) {
            return null;
        }

        return (int) round((1 - $this->price / $this->compare_price) * 100);
    }

    public function isNew(): bool
    {
        return $this->tag === 'new';
    }

    public function stars(): array
    {
        $full = (int) round($this->rating);

        return array_map(fn ($i) => $i <= $full, range(1, 5));
    }
}
