<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $product->load('category', 'maker', 'reviews', 'images');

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

        $reviewData = $product->reviews()->latest()->latest('id')->get()->map(fn ($r) => [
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

    public function storeReview(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'stars' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:1200'],
        ]);

        $name = trim($data['name']);
        $parts = preg_split('/\s+/', $name) ?: [];
        $initials = strtoupper(mb_substr($parts[0] ?? 'A', 0, 1).mb_substr($parts[1] ?? '', 0, 1));

        $review = Review::create([
            'product_id' => $product->id,
            'name' => $name,
            'initials' => mb_substr($initials !== '' ? $initials : 'A', 0, 4),
            'stars' => (int) $data['stars'],
            'date_label' => 'Just now',
            'verified' => false,
            'photos' => false,
            'title' => $data['title'],
            'body' => $data['body'],
            'helpful' => 0,
        ]);

        $oldCount = (int) $product->reviews_count;
        $newCount = $oldCount + 1;
        $product->rating = round((($product->rating * $oldCount) + $data['stars']) / $newCount, 1);
        $product->reviews_count = $newCount;
        $product->save();

        return response()->json([
            'message' => 'Thank you — your review is live.',
            'review' => [
                'name' => $review->name,
                'initials' => $review->initials,
                'stars' => $review->stars,
                'date' => $review->date_label,
                'verified' => false,
                'photos' => false,
                'title' => $review->title,
                'body' => $review->body,
                'helpful' => 0,
            ],
            'rating' => $product->rating,
            'reviews_count' => $product->reviews_count,
        ]);
    }
}
