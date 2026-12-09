<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HomePromo extends Model
{
    public const ART_SYMBOLS = [
        'art-candle', 'art-tealights', 'art-mandala', 'art-wreath', 'art-linen',
        'art-box', 'art-basket', 'art-diffuser', 'art-feltflowers', 'art-bookmark',
        'art-earrings', 'art-bangles-red', 'art-pendant', 'art-rings',
    ];

    protected $fillable = [
        'kicker', 'title_top', 'title_accent', 'body', 'button_label',
        'link_url', 'art', 'image', 'position', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'position' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    public function imageUrl(): ?string
    {
        return $this->image ? '/storage/'.$this->image : null;
    }

    /**
     * The first active promo, or a sensible default so the home page never breaks.
     */
    public static function featured(): ?self
    {
        return static::query()->active()->ordered()->first();
    }
}
