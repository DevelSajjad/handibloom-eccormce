<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    public const ART_SYMBOLS = [
        'art-earrings', 'art-earrings-ivory', 'art-bangles-red', 'art-bangles-velvet',
        'art-bangle-blue', 'art-bangles-sage', 'art-candle', 'art-tealights',
        'art-mandala', 'art-keychains', 'art-feltflowers', 'art-wreath',
        'art-linen', 'art-box', 'art-pendant', 'art-rings', 'art-diffuser',
        'art-basket', 'art-bookmark',
    ];

    protected $fillable = [
        'slug', 'name', 'category_id', 'maker_id', 'price', 'compare_price',
        'rating', 'reviews_count', 'sold', 'art', 'tint', 'image', 'tag', 'blurb',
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

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        return $this->image ? '/storage/'.$this->image : null;
    }

    /**
     * Photo for a chosen colourway. Images are positional: the Nth colour
     * maps to the Nth uploaded image (wrapping if there are fewer images).
     */
    public function thumbnailFor(?string $variant): ?string
    {
        $variant = trim((string) $variant);
        $colors = $this->colors ?? [];

        if ($variant !== '' && $images = $this->images) {
            $index = null;
            foreach ($colors as $i => $color) {
                if (($color['name'] ?? null) === $variant) {
                    $index = $i;
                    break;
                }
            }

            if ($index !== null && $images->isNotEmpty()) {
                return $images[$index % $images->count()]->imageUrl();
            }
        }

        if ($this->images->isNotEmpty()) {
            return $this->images->first()->imageUrl();
        }

        return $this->imageUrl();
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
