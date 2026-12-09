<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteAndGallerySeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::current();

        if (GalleryItem::count() === 0) {
            $moments = [
                ['caption' => 'Blush drops, fresh from the mould', 'art' => 'art-earrings'],
                ['caption' => 'Red floral bangles on the bench', 'art' => 'art-bangles-red'],
                ['caption' => 'A candle cooling in the studio', 'art' => 'art-candle'],
                ['caption' => 'Felt flowers, hand-stitched', 'art' => 'art-feltflowers'],
                ['caption' => 'Wall piece, woven over three days', 'art' => 'art-mandala'],
                ['caption' => 'Wreath of sage and pine', 'art' => 'art-wreath'],
            ];

            foreach ($moments as $i => $moment) {
                GalleryItem::create([
                    'caption' => $moment['caption'],
                    'art' => $moment['art'],
                    'link_url' => null,
                    'position' => $i,
                    'is_active' => true,
                ]);
            }
        }
    }
}
