<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Maker;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    private const SORTS = ['featured', 'new', 'low', 'high', 'rating'];
    private const PRICE_RANGES = ['all', 'under400', '400to600', 'over600'];

    private const CAT_LABEL = [
        'all' => 'All pieces',
        'jewelry' => 'Jewelry',
        'bangles' => 'Bangles',
        'candles' => 'Candles',
        'decor' => 'Home Décor',
        'accessories' => 'Accessories',
    ];

    private const CAT_LEDE = [
        'all' => 'Eighteen small-batch pieces from twelve makers. Everything is made by hand, and most things are made in runs of a few dozen.',
        'jewelry' => 'Resin, clay and gold-plated pieces, pressed with real botanicals and cast one batch at a time.',
        'bangles' => 'Resin, silk-wrapped and beaded bangles, sized by hand and finished in small runs.',
        'candles' => 'Soy candles poured by the batch in Pune, with cotton wicks and no synthetic dyes.',
        'decor' => 'Woven, dried and hand-bound pieces for the walls and the corners nobody notices until they do.',
        'accessories' => 'Small things: keychains, bookmarks and diffusers, the easiest way into the shop.',
    ];

    public function index(Request $request)
    {
        $cat = $request->query('cat', 'all');
        $sort = $request->query('sort', 'featured');
        $price = $request->query('price', 'all');
        $maker = $request->query('maker', 'all');

        $validCats = Category::pluck('slug')->push('all')->all();
        if (! in_array($cat, $validCats, true)) {
            $cat = 'all';
        }
        if (! in_array($sort, self::SORTS, true)) {
            $sort = 'featured';
        }
        if (! in_array($price, self::PRICE_RANGES, true)) {
            $price = 'all';
        }

        $makers = Maker::orderBy('name')->get();
        if ($maker !== 'all' && ! $makers->contains('slug', $maker)) {
            $maker = 'all';
        }

        $query = Product::with('category', 'maker')->inCategory($cat)->priceBetween($price);

        if ($maker !== 'all') {
            $query->whereHas('maker', fn ($q) => $q->where('slug', $maker));
        }

        $query = match ($sort) {
            'low' => $query->orderBy('price'),
            'high' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating'),
            'new' => $query->orderByRaw("(tag = 'new') DESC")->orderBy('position'),
            default => $query->orderBy('position'),
        };

        $products = $query->get();

        $title = self::CAT_LABEL[$cat] ?? 'All pieces';
        $lede = self::CAT_LEDE[$cat] ?? self::CAT_LEDE['all'];

        $filters = [
            'cat' => $cat,
            'sort' => $sort,
            'price' => $price,
            'maker' => $maker,
        ];

        return view('shop', compact('products', 'makers', 'title', 'lede', 'filters'));
    }
}
