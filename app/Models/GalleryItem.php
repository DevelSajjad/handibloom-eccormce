<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    public const ART_SYMBOLS = [
        'art-earrings', 'art-earrings-ivory', 'art-bangles-red', 'art-bangles-velvet',
        'art-bangle-blue', 'art-bangles-sage', 'art-candle', 'art-tealights',
        'art-mandala', 'art-keychains', 'art-feltflowers', 'art-wreath',
        'art-linen', 'art-box', 'art-pendant', 'art-rings', 'art-diffuser',
        'art-basket', 'art-bookmark',
    ];

    protected $fillable = ['caption', 'art', 'image', 'link_url', 'position', 'is_active'];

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

    /** Fallback tint so an art tile never sits on pure white. */
    public function tint(): string
    {
        $tones = ['#F7F0E6', '#F7EFE9', '#F3EDE2', '#FDFBF7', '#F6F0E6', '#F4F3EC'];

        return $tones[crc32((string) $this->art) % count($tones)];
    }
}
