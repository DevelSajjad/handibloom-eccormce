<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart)
    {
    }

    public function index()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart')->with('status', 'Add something first.');
        }

        $promo = Session::get('promo');
        if ($promo && promo_discount($promo) === null) {
            Session::forget('promo');
            $promo = null;
        }

        return view('checkout', [
            'lines' => $this->cart->lines(),
            'subtotal' => $this->cart->subtotal(),
            'promo' => $promo,
            'states' => config('store.states'),
        ]);
    }

    public function applyPromo(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('promo')));

        if ($code === '') {
            return response()->json(['ok' => false, 'message' => 'Enter a code first.'], 422);
        }

        if (promo_discount($code) === null) {
            return response()->json(['ok' => false, 'message' => '“'.$code.'” is not a valid code. Try BLOOM10.'], 422);
        }

        Session::put('promo', $code);
        $discount = (int) round($this->cart->subtotal() * promo_discount($code));

        return response()->json([
            'ok' => true,
            'promo' => $code,
            'discount' => $discount,
            'message' => 'Code '.$code.' applied — '.money($discount).' off.',
        ]);
    }

    public function place(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        $request->merge([
            'card' => preg_replace('/\s+/', '', (string) $request->input('card')),
        ]);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'name' => ['required', 'string', 'min:3'],
            'address' => ['required', 'string', 'min:8'],
            'city' => ['required', 'string', 'min:2'],
            'state' => ['required', 'string'],
            'pin' => ['required', 'regex:/^\d{6}$/'],
            'shipping' => ['required', 'in:standard,express,pickup'],
            'pay' => ['required', 'in:upi,card,netbanking,cod'],
            'upi' => ['nullable', 'required_if:pay,upi', 'regex:/^[\w.\-]{2,}@[a-zA-Z]{2,}$/'],
            'card' => ['nullable', 'required_if:pay,card', 'regex:/^\d{15,16}$/'],
            'exp' => ['nullable', 'required_if:pay,card'],
            'terms' => ['accepted'],
        ]);

        $subtotal = $this->cart->subtotal();
        $promo = Session::get('promo');
        $discount = $promo ? (int) round($subtotal * (promo_discount($promo) ?? 0)) : 0;

        $delivery = match ($data['shipping']) {
            'pickup' => 0,
            'express' => config('store.shipping.express'),
            default => $subtotal >= config('store.shipping.free_threshold') ? 0 : config('store.shipping.flat'),
        };

        $codFee = $data['pay'] === 'cod' ? config('store.shipping.cod_fee') : 0;
        $total = $subtotal - $discount + $delivery + $codFee;

        $order = DB::transaction(function () use ($data, $subtotal, $discount, $delivery, $codFee, $total, $promo) {
            $order = Order::create([
                'order_number' => Order::generateNumber(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => implode(', ', array_filter([
                    $data['address'], $data['city'], $data['state'], $data['pin'],
                ])),
                'shipping_method' => $data['shipping'],
                'payment_method' => $data['pay'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'delivery' => $delivery,
                'cod_fee' => $codFee,
                'total' => $total,
                'promo' => $promo,
                'status' => 'placed',
                'placed_at' => now(),
            ]);

            foreach ($this->cart->lines() as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'variant' => $line['item']['variant'],
                    'price' => $line['product']->price,
                    'qty' => $line['item']['qty'],
                    'gift' => $line['item']['gift'],
                    'art' => $line['product']->art,
                    'tint' => $line['product']->tint,
                ]);
            }

            return $order;
        });

        $this->cart->clear();
        Session::forget('promo');

        return redirect()->route('order.confirmation', $order->order_number);
    }
}
