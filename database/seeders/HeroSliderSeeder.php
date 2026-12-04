<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class HeroSliderSeeder extends Seeder
{
    public function run(): void
    {
        if (Slider::query()->exists()) {
            return;
        }

        $slides = [
            [
                'kicker' => 'Handmade with love',
                'title_top' => 'Unique Handmade',
                'title_bottom' => 'Creations',
                'accent' => 'for a Brighter You',
                'description' => 'Explore handmade jewelry, home décor, candles and more — each piece crafted with love and inspired by nature.',
                'art' => 'art-earrings',
                'position' => 1,
            ],
            [
                'kicker' => 'Handmade candles',
                'title_top' => 'Warm Light',
                'title_bottom' => 'Moments',
                'accent' => 'made by hand',
                'description' => 'Slow-poured soy candles with cotton wicks, blended in small batches and finished with pressed botanicals.',
                'art' => 'art-candle',
                'position' => 2,
            ],
            [
                'kicker' => 'Handmade jewelry',
                'title_top' => 'Everyday',
                'title_bottom' => 'Adornments',
                'accent' => 'with a story',
                'description' => 'Resin, fabric and shell bangles made one at a time. No two casts ever come out the same.',
                'art' => 'art-bangles-red',
                'position' => 3,
            ],
            [
                'kicker' => 'Handmade décor',
                'title_top' => 'Quiet Walls,',
                'title_bottom' => 'Good Bones',
                'accent' => 'woven with care',
                'description' => 'Handwoven wall décor and star pieces that bring a little warmth to the corners you look at most.',
                'art' => 'art-mandala',
                'position' => 4,
            ],
        ];

        foreach ($slides as $slide) {
            Slider::create($slide + ['is_active' => true, 'link_label' => 'Shop Now']);
        }
    }
}
