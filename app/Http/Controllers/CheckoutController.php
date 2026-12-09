<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promo;
use App\Models\PromoUsage;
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

        $userId = auth()->id();
        $subtotal = $this->cart->subtotal();
        $promo = Session::get('promo');
        $promoModel = $promo ? Promo::query()->where('code', $promo)->where('is_active', true)->first() : null;

        // drop a code that no longer applies, or one this customer already spent
        if (! $promoModel
            || ! $userId
            || $promoModel->blockedReason($userId, $subtotal)) {
            Session::forget('promo');
            $promo = null;
        }

        $methods = DeliveryMethod::query()->active()->ordered()->get();

        return view('checkout', [
            'lines' => $this->cart->lines(),
            'subtotal' => $subtotal,
            'promo' => $promo,
            'promoPercent' => $promoModel?->percent ?? 0,
            'methods' => $methods,
            'methodsJson' => $methods->map(fn (DeliveryMethod $m) => [
                'slug' => $m->slug,
                'fee' => $m->fee,
                'free_threshold' => $m->free_threshold,
            ])->values(),
        ]);
    }

    public function applyPromo(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'ok' => false,
                'message' => 'Sign in to use a promo code.',
                'needs_login' => true,
            ], 401);
        }

        $code = strtoupper(trim((string) $request->input('promo')));

        if ($code === '') {
            return response()->json(['ok' => false, 'message' => 'Enter a code first.'], 422);
        }

        $promo = Promo::query()->where('code', $code)->where('is_active', true)->first();

        if (! $promo) {
            return response()->json(['ok' => false, 'message' => '“'.$code.'” is not a valid code.'], 422);
        }

        $subtotal = $this->cart->subtotal();

        if ($reason = $promo->blockedReason($user->id, $subtotal)) {
            return response()->json(['ok' => false, 'message' => $reason], 422);
        }

        Session::put('promo', $code);

        return response()->json([
            'ok' => true,
            'promo' => $code,
            'percent' => $promo->percent,
            'discount' => $promo->discountFor($subtotal),
            'message' => 'Code '.$code.' applied.',
        ]);
    }

    public function removePromo()
    {
        Session::forget('promo');

        return response()->json(['ok' => true, 'message' => 'Promo removed.']);
    }

    public function place(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        $data = $request->validate([
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'name' => ['required', 'string', 'min:3'],
            'address' => ['required', 'string', 'min:8'],
            'shipping' => ['required', 'string', 'exists:delivery_methods,slug'],
            'terms' => ['accepted'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        ]);

        $user = $request->user();
        $subtotal = $this->cart->subtotal();
        $promoCode = $user ? Session::get('promo') : null;
        $promoModel = $promoCode ? Promo::query()->where('code', $promoCode)->where('is_active', true)->first() : null;

        if ($promoModel && $promoModel->blockedReason($user->id, $subtotal)) {
            $promoModel = null;
        }

        $discount = $promoModel ? $promoModel->discountFor($subtotal) : 0;
        $promo = $promoModel && $discount > 0 ? $promoModel->code : null;

        $method = DeliveryMethod::query()->where('slug', $data['shipping'])->first();
        $delivery = $method ? $method->feeFor($subtotal) : 0;

        $codFee = 0;
        $total = $subtotal - $discount + $delivery;

        $order = DB::transaction(function () use ($data, $subtotal, $discount, $delivery, $codFee, $total, $promo, $promoModel, $user) {
            $order = Order::create([
                'order_number' => Order::generateNumber(),
                'name' => $data['name'],
                'email' => $user?->email,
                'phone' => $data['phone'],
                'address' => $data['address'],
                'shipping_method' => $data['shipping'],
                'payment_method' => 'none',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'delivery' => $delivery,
                'cod_fee' => $codFee,
                'total' => $total,
                'promo' => $promo,
                'status' => 'placed',
                'placed_at' => now(),
            ]);

            if ($promoModel && $user) {
                // unique(promo_id, user_id) makes a double redemption impossible
                PromoUsage::firstOrCreate([
                    'promo_id' => $promoModel->id,
                    'user_id' => $user->id,
                ], [
                    'order_id' => $order->id,
                ]);
            }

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

        $qty = (int) $order->items()->sum('qty');

        AdminNotification::record(
            AdminNotification::TYPE_ORDER,
            'New order '.$order->order_number,
            $order->name.' · '.money((int) $order->total).' · '.$qty.' item'.($qty === 1 ? '' : 's'),
            route('admin.orders', ['open' => $order->order_number], false),
            $order
        );

        return redirect()->route('order.confirmation', $order->order_number);
    }
}
