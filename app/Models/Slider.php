<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    /**
     * Sprite symbol ids that can be used as the slide artwork.
     */
    public const ART_SYMBOLS = [
        'art-earrings', 'art-earrings-ivory', 'art-bangles-red', 'art-bangles-velvet',
        'art-bangle-blue', 'art-bangles-sage', 'art-candle', 'art-tealights',
        'art-mandala', 'art-keychains', 'art-feltflowers', 'art-wreath',
        'art-linen', 'art-box', 'art-pendant', 'art-rings', 'art-diffuser',
        'art-basket', 'art-bookmark',
    ];

    /**
     * Frame styles for the uploaded photo.
     */
    public const FRAMES = [
        'book' => 'Book',
        'soft' => 'Soft',
        'polaroid' => 'Polaroid',
        'blob' => 'Blob',
        'torn' => 'Torn paper',
        'tape' => 'Taped',
        'stitched' => 'Stitched',
    ];

    protected $fillable = [
        'kicker', 'title_top', 'title_bottom', 'accent', 'description',
        'art', 'image', 'frame', 'link_url', 'link_label', 'position', 'is_active',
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
     * Shape consumed by the storefront hero carousel.
     */
    public function toHeroSlide(): array
    {
        $frame = array_key_exists((string) $this->frame, self::FRAMES) ? $this->frame : 'book';

        return [
            'title' => [$this->title_top, $this->title_bottom ?? ''],
            'accent' => $this->accent ?? '',
            'art' => $this->art ?: 'art-earrings',
            'image' => $this->imageUrl(),
            'frame' => $frame,
            'link' => $this->link_url ?: route('shop'),
            'link_label' => $this->link_label ?: 'Shop Now',
        ];
    }
}
