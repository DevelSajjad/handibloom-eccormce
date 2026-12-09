<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\HomePromo;
use App\Models\Product;
use App\Models\Slider;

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

        // the Home Décor block is managed in the admin panel; fall back to the
        // original copy so the page never breaks when no section exists
        $promo = HomePromo::featured() ?? new HomePromo([
            'kicker' => 'Handmade candles & décor',
            'title_top' => 'Little Details',
            'title_accent' => 'Big Happiness',
            'body' => 'Beautiful handmade candles and decorative pieces to make your home feel special.',
            'button_label' => 'Explore Home Décor',
            'link_url' => route('shop', ['cat' => 'decor']),
            'art' => 'art-candle',
        ]);

        $heroSlides = Slider::query()->active()->ordered()->get()
            ->map(fn (Slider $slider) => $slider->toHeroSlide())
            ->all();

        // "Real Creations, Real Moments" — DB-backed, falling back to a few symbols
        $gallery = GalleryItem::query()->active()->ordered()->take(6)->get();

        if ($gallery->isEmpty()) {
            $gallery = collect([
                'art-earrings', 'art-bangles-red', 'art-candle', 'art-feltflowers', 'art-mandala', 'art-wreath',
            ])->map(fn ($art) => new GalleryItem(['art' => $art]));
        }

        if ($heroSlides === []) {
            $heroSlides = [
                ['title' => ['Unique Handmade', 'Creations'], 'accent' => 'for a Brighter You', 'kicker' => 'Handmade with love', 'desc' => 'Explore handmade jewelry, home décor, candles and more — each piece crafted with love and inspired by nature.', 'art' => 'art-earrings', 'image' => null, 'link' => route('shop'), 'link_label' => 'Shop Now'],
                ['title' => ['Warm Light', 'Moments'], 'accent' => 'made by hand', 'kicker' => 'Handmade candles', 'desc' => 'Slow-poured soy candles with cotton wicks, blended in small batches and finished with pressed botanicals.', 'art' => 'art-candle', 'image' => null, 'link' => route('shop'), 'link_label' => 'Shop Now'],
                ['title' => ['Everyday', 'Adornments'], 'accent' => 'with a story', 'kicker' => 'Handmade jewelry', 'desc' => 'Resin, fabric and shell bangles made one at a time. No two casts ever come out the same.', 'art' => 'art-bangles-red', 'image' => null, 'link' => route('shop'), 'link_label' => 'Shop Now'],
                ['title' => ['Quiet Walls,', 'Good Bones'], 'accent' => 'woven with care', 'kicker' => 'Handmade décor', 'desc' => 'Handwoven wall décor and star pieces that bring a little warmth to the corners you look at most.', 'art' => 'art-mandala', 'image' => null, 'link' => route('shop'), 'link_label' => 'Shop Now'],
            ];
        }

        return view('home', compact('featured', 'all', 'categories', 'heroSlides', 'promo', 'gallery'));
    }
}
