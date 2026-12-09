<?php

namespace Database\Seeders;

use App\Models\HomePromo;
use Illuminate\Database\Seeder;

class HomePromoSeeder extends Seeder
{
    public function run(): void
    {
        if (HomePromo::count() > 0) {
            return;
        }

        HomePromo::create([
            'kicker' => 'Handmade candles & décor',
            'title_top' => 'Little Details',
            'title_accent' => 'Big Happiness',
            'body' => 'Beautiful handmade candles and decorative pieces to make your home feel special.',
            'button_label' => 'Explore Home Décor',
            'link_url' => '/shop?cat=decor',
            'art' => 'art-candle',
            'position' => 0,
            'is_active' => true,
        ]);
    }
}
