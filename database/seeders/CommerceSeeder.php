<?php

namespace Database\Seeders;

use App\Models\DeliveryMethod;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class CommerceSeeder extends Seeder
{
    public function run(): void
    {
        if (Promo::count() === 0) {
            Promo::create(['code' => 'BLOOM10', 'percent' => 10, 'is_active' => true, 'position' => 1]);
            Promo::create(['code' => 'FIRSTBLOOM', 'percent' => 15, 'is_active' => true, 'position' => 2]);
        }

        if (DeliveryMethod::count() === 0) {
            DeliveryMethod::create([
                'name' => 'Standard delivery', 'slug' => 'standard',
                'description' => '5–7 days, delivered to your door.',
                'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1,
            ]);
            DeliveryMethod::create([
                'name' => 'Express delivery', 'slug' => 'express',
                'description' => '2–3 days. Ready-made pieces only.',
                'fee' => 140, 'free_threshold' => null, 'is_active' => true, 'position' => 2,
            ]);
            DeliveryMethod::create([
                'name' => 'Studio pickup', 'slug' => 'pickup',
                'description' => 'Collect from the studio in Bengaluru.',
                'fee' => 0, 'free_threshold' => null, 'is_active' => true, 'position' => 3,
            ]);
        }
    }
}
