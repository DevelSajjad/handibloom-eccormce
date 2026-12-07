<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    private const STEPS = [
        ['title' => 'Order placed', 'note' => 'We have your order and your payment is confirmed.'],
        ['title' => 'Being made', 'note' => 'Your pieces are being cast, poured or woven to order.'],
        ['title' => 'Packed', 'note' => 'Wrapped in kraft and recycled tissue with a note from the maker.'],
        ['title' => 'On its way', 'note' => 'Handed to the courier. Tracking is on its way to your inbox.'],
        ['title' => 'Delivered', 'note' => 'Left with you, or with a neighbour if you asked us to.'],
    ];

    private const STATUS_LABEL = ['Order placed', 'Being made', 'Packed', 'On its way', 'Delivered'];
    private const STATUS_CLASS = ['status-placed', 'status-packed', 'status-packed', 'status-shipped', 'status-delivered'];

    public function confirmation(?string $orderNumber = null)
    {
        $order = $orderNumber
            ? Order::with('items.product.images')->where('order_number', $orderNumber)->first()
            : Order::with('items.product.images')->latest('id')->first();

        if (! $order) {
            return view('order-confirmation', ['order' => null, 'recs' => collect()]);
        }

        $recs = \App\Models\Product::with('category', 'maker')
            ->whereNotIn('id', $order->items->pluck('product_id')->filter())
            ->orderBy('position')
            ->take(4)
            ->get();

        $steps = self::STEPS;

        return view('order-confirmation', compact('order', 'recs', 'steps'));
    }

    public function track()
    {
        return view('track', [
            'orders' => Order::with('items.product.images')->latest('id')->get(),
            'steps' => self::STEPS,
            'statusLabels' => self::STATUS_LABEL,
            'statusClasses' => self::STATUS_CLASS,
        ]);
    }
}
