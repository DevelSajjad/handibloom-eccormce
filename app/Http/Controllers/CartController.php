<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Cart $cart)
    {
    }

    public function index()
    {
        return view('cart', [
            'lines' => $this->cart->lines(),
            'subtotal' => $this->cart->subtotal(),
            'shipping' => $this->cart->shipping(),
            'giftTotal' => $this->cart->giftTotal(),
            'count' => $this->cart->count(),
            'toFree' => $this->cart->amountToFreeShipping(),
            'freePct' => $this->cart->freeShippingPercent(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant' => ['nullable', 'string', 'max:120'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:10'],
            'gift' => ['nullable', 'boolean'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $variant = $data['variant'] ?: (string) ($product->colors[0]['name'] ?? 'One size');

        $this->cart->add($product, $variant, (int) ($data['qty'] ?? 1), (bool) ($data['gift'] ?? false));

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'count' => $this->cart->count(),
                'message' => $product->name.' added to cart',
            ]);
        }

        return back()->with('status', $product->name.' added to cart');
    }

    public function updateQty(Request $request)
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
            'qty' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $this->cart->setQty($data['key'], (int) $data['qty']);

        if ($request->wantsJson()) {
            return response()->json(['count' => $this->cart->count()]);
        }

        return back();
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['key' => ['required', 'string']]);
        $this->cart->remove($data['key']);

        if ($request->wantsJson()) {
            return response()->json(['count' => $this->cart->count(), 'message' => 'Removed from cart']);
        }

        return back()->with('status', 'Removed from cart');
    }

    public function clear()
    {
        $this->cart->clear();

        return back()->with('status', 'Cart emptied');
    }

    public function items(Request $request)
    {
        $data = [
            'cartLines' => $this->cart->lines(),
            'cartSubtotal' => $this->cart->subtotal(),
            'cartShipping' => $this->cart->shipping(),
            'cartToFree' => $this->cart->amountToFreeShipping(),
            'cartFreePct' => $this->cart->freeShippingPercent(),
        ];

        return response()->json([
            'count' => $this->cart->count(),
            'subtotal' => money($this->cart->subtotal()),
            'body' => view('partials.cart-drawer-body', $data)->render(),
            'foot' => view('partials.cart-drawer-foot', $data)->render(),
        ]);
    }
}
