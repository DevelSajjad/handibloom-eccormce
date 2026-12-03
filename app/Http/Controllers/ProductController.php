<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $product->load('category', 'maker', 'reviews');

        $related = Product::with('category', 'maker')
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        if ($related->count() < 4) {
            $extra = Product::with('category', 'maker')
                ->where('id', '!=', $product->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->take(4 - $related->count())
                ->get();
            $related = $related->concat($extra);
        }

        $setMap = [
            'jewelry' => ['name' => 'Blossom Gift Set', 'price' => 1180, 'art' => 'art-earrings', 'note' => 'A pair, a pendant and the kraft box, wrapped together.'],
            'bangles' => ['name' => 'Bangle Stack of Three', 'price' => 1440, 'art' => 'art-bangles-red', 'note' => 'Three bangles chosen to sit together in one box.'],
            'candles' => ['name' => 'Evening Candle Set', 'price' => 880, 'art' => 'art-candle', 'note' => 'A tall candle, three tealights and a diffuser.'],
            'decor' => ['name' => 'Quiet Wall Trio', 'price' => 1680, 'art' => 'art-mandala', 'note' => 'A star, a wreath and a small woven piece.'],
            'accessories' => ['name' => 'Small Gift Bundle', 'price' => 640, 'art' => 'art-keychains', 'note' => 'Keychains, a bookmark and a note.'],
        ];
        $set = $setMap[$product->category->slug] ?? $setMap['jewelry'];

        $reviewDist = $product->slug === 'earrings-pink'
            ? [[5, 78], [4, 28], [3, 9], [2, 3], [1, 2]]
            : [
                [5, (int) round($product->reviews_count * 0.66)],
                [4, (int) round($product->reviews_count * 0.24)],
                [3, (int) round($product->reviews_count * 0.07)],
                [2, (int) round($product->reviews_count * 0.02)],
                [1, (int) round($product->reviews_count * 0.01)],
            ];

        $reviewData = $product->reviews->map(fn ($r) => [
            'name' => $r->name,
            'initials' => $r->initials,
            'stars' => $r->stars,
            'date' => $r->date_label,
            'verified' => $r->verified,
            'photos' => $r->photos,
            'title' => $r->title,
            'body' => $r->body,
            'helpful' => $r->helpful,
        ])->values();

        return view('product', compact('product', 'related', 'set', 'reviewDist', 'reviewData'));
    }
}
