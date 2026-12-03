<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::with('category', 'maker')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($q2) use ($q) {
                    $q2->where('name', 'like', "%{$q}%")
                        ->orWhere('blurb', 'like', "%{$q}%")
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                });
            })
            ->orderBy('position')
            ->take(8)
            ->get();

        return response()->json([
            'query' => $q,
            'count' => $products->count(),
            'results' => $products->map(fn ($p) => [
                'id' => $p->id,
                'slug' => $p->slug,
                'name' => $p->name,
                'price' => money($p->price),
                'rating' => $p->rating,
                'art' => $p->art,
                'tint' => $p->tint,
                'url' => route('product.show', $p),
            ]),
        ]);
    }
}
