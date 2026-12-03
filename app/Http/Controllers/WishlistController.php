<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use App\Support\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(private Wishlist $wishlist, private Cart $cart)
    {
    }

    public function index()
    {
        $products = $this->wishlist->products();
        $total = $products->sum('price');

        $recs = Product::with('category', 'maker')
            ->whereNotIn('id', $products->pluck('id'))
            ->orderBy('position')
            ->take(4)
            ->get();

        return view('wishlist', [
            'products' => $products,
            'total' => $total,
            'recs' => $recs,
        ]);
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $added = $this->wishlist->toggle((int) $data['product_id']);

        if ($request->wantsJson()) {
            return response()->json([
                'added' => $added,
                'count' => $this->wishlist->count(),
                'message' => $added ? 'Saved to wishlist' : 'Removed from wishlist',
            ]);
        }

        return back()->with('status', $added ? 'Saved to wishlist' : 'Removed from wishlist');
    }

    public function addAll()
    {
        $products = $this->wishlist->products();
        foreach ($products as $product) {
            $this->cart->add($product, (string) ($product->colors[0]['name'] ?? 'One size'), 1);
        }

        return back()->with('status', $products->count().' pieces added to cart');
    }

    public function clear()
    {
        $this->wishlist->clear();

        return back()->with('status', 'Wishlist cleared');
    }
}
