<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $all = Product::with('category', 'maker')->orderBy('position')->get();

        $defaultSlugs = ['earrings-pink', 'bangle-red', 'bangle-velvet', 'bangle-ocean'];
        $featured = $all->whereIn('slug', $defaultSlugs)->sortBy(
            fn ($p) => array_search($p->slug, $defaultSlugs, true)
        )->values();

        $categories = Category::orderBy('position')->get();

        $heroSlides = [
            ['title' => ['Unique Handmade', 'Creations'], 'accent' => 'for a Brighter You', 'kicker' => 'Handmade with love', 'desc' => 'Explore handmade jewelry, home décor, candles and more — each piece crafted with love and inspired by nature.', 'art' => 'art-earrings'],
            ['title' => ['Warm Light', 'Moments'], 'accent' => 'made by hand', 'kicker' => 'Handmade candles', 'desc' => 'Slow-poured soy candles with cotton wicks, blended in small batches and finished with pressed botanicals.', 'art' => 'art-candle'],
            ['title' => ['Everyday', 'Adornments'], 'accent' => 'with a story', 'kicker' => 'Handmade jewelry', 'desc' => 'Resin, fabric and shell bangles made one at a time. No two casts ever come out the same.', 'art' => 'art-bangles-red'],
            ['title' => ['Quiet Walls,', 'Good Bones'], 'accent' => 'woven with care', 'kicker' => 'Handmade décor', 'desc' => 'Handwoven wall décor and star pieces that bring a little warmth to the corners you look at most.', 'art' => 'art-mandala'],
        ];

        return view('home', compact('featured', 'all', 'categories', 'heroSlides'));
    }
}
