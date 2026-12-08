<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index()
    {
        $counts = Order::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.orders.index', [
            'stats' => [
                'total' => $counts->sum(),
                'open' => Order::whereNotIn('status', Order::CLOSED_STATUSES)->count(),
                'revenue' => (int) Order::where('status', '!=', 'cancelled')->sum('total'),
                'today' => Order::whereDate('placed_at', today())->count(),
            ],
            'statuses' => Order::STATUSES,
            'courierReady' => (bool) \App\Models\Courier::preferred()?->ready(),
            'courierName' => optional(\App\Models\Courier::preferred())->name,
        ]);
    }

    public function data()
    {
        $query = Order::query()->withCount('items')->latest('placed_at');

        return DataTables::eloquent($query)
            ->filterColumn('customer', function ($query, $keyword) {
                $like = '%'.$keyword.'%';
                $query->where(function ($q) use ($like) {
                    $q->where('name', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('order_number', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->addColumn('customer', fn (Order $o) => $this->customerCell($o))
            ->addColumn('pieces', fn (Order $o) => $o->items_count)
            ->addColumn('status_label', fn (Order $o) => $this->statusPill($o))
            ->addColumn('courier', fn (Order $o) => $this->courierCell($o))
            ->addColumn('placed', fn (Order $o) => $o->placed_at
                ? '<span class="placed-when">'.e($o->placed_at->format('d M Y')).'</span>'
                    .'<span class="cell-sub">'.e($o->placed_at->format('H:i')).'</span>'
                : '<span class="cell-sub">—</span>')
            ->addColumn('action', fn (Order $o) => $this->actions($o))
            ->rawColumns(['customer', 'status_label', 'courier', 'placed', 'action'])
            ->toJson();
    }

    public function show(Order $order)
    {
        $order->load('items.product.images');

        return response()->json([
            'id' => $order->id,
            'number' => $order->order_number,
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'status_class' => $order->statusClass(),
            'next_states' => $this->nextStates($order),
            'customer' => [
                'name' => $order->name,
                'phone' => $order->phone,
                'email' => $order->email,
                'address' => $order->address,
            ],
            'placed' => optional($order->placed_at)->format('d M Y, H:i'),
            'shipping_method' => $order->shipping_method,
            'payment_method' => $order->payment_method,
            'tracking_number' => $order->tracking_number,
            'admin_note' => $order->admin_note,
            'courier' => [
                'sent' => $order->hasConsignment(),
                'consignment_id' => $order->steadfast_consignment_id,
                'tracking_code' => $order->steadfast_tracking_code,
                'status' => $order->steadfast_status,
                'status_label' => $order->steadfastStatusLabel(),
                'sent_at' => optional($order->steadfast_sent_at)->format('d M Y, H:i'),
            ],
            'totals' => [
                'subtotal' => $order->subtotal,
                'discount' => $order->discount,
                'delivery' => $order->delivery,
                'promo' => $order->promo,
                'total' => $order->total,
            ],
            'items' => $order->items->map(fn ($item) => [
                'name' => $item->name,
                'variant' => $item->variant,
                'qty' => $item->qty,
                'price' => $item->price,
                'gift' => (bool) $item->gift,
                'line_total' => $item->lineTotal(),
                'image' => $item->product?->thumbnailFor($item->variant),
                'art' => $item->art,
                'tint' => $item->tint,
            ])->values(),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->moveTo($data['status']);

        return response()->json([
            'message' => 'Order marked '.strtolower($order->statusLabel()).'.',
            'status' => $order->status,
            'status_label' => $order->statusLabel(),
            'status_class' => $order->statusClass(),
            'next_states' => $this->nextStates($order),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'tracking_number' => ['nullable', 'string', 'max:60'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
            'name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        ]);

        $order->update([
            'tracking_number' => $data['tracking_number'] ?: null,
            'admin_note' => $data['admin_note'] ?: null,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
        ]);

        return response()->json(['message' => 'Order updated.']);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json(['message' => 'Order deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $count = Order::whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'order' : 'orders').' deleted.',
        ]);
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $orders = Order::whereIn('id', $data['ids'])->get();
        $orders->each(fn (Order $o) => $o->moveTo($data['status']));

        return response()->json([
            'message' => $orders->count().' '.($orders->count() === 1 ? 'order' : 'orders')
                .' marked '.strtolower(Order::STATUSES[$data['status']]).'.',
        ]);
    }

    /** The moves that make sense from the current status. */
    protected function nextStates(Order $order): array
    {
        if ($order->isClosed()) {
            return [];
        }

        $flow = ['placed' => 'making', 'making' => 'packed', 'packed' => 'shipped', 'shipped' => 'delivered'];
        $next = [];

        if ($forward = $flow[$order->status] ?? null) {
            $next[] = ['status' => $forward, 'label' => Order::STATUSES[$forward], 'primary' => true];
        }

        $next[] = ['status' => 'cancelled', 'label' => 'Cancel order', 'primary' => false, 'danger' => true];

        return $next;
    }

    protected function customerCell(Order $o): string
    {
        $parts = preg_split('/\s+/', trim($o->name)) ?: [];
        $initials = strtoupper(mb_substr($parts[0] ?? 'A', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
        $tone = ['#E7D3C4', '#DCE4D8', '#F0E3C8', '#EBD8D6'][crc32($o->name) % 4];

        $phone = trim((string) $o->phone);
        $digits = preg_replace('/\D+/', '', $phone);
        $display = $this->prettyPhone($digits);

        return '<div class="cu">'
            .'<span class="cu-ava" style="--cu-tint:'.$tone.'">'.e($initials ?: 'A').'</span>'
            .'<div class="cu-body">'
                .'<span class="cu-name">'.e($o->name).'</span>'
                .'<div class="cu-meta">'
                    .$this->copyChip($o->order_number, $o->order_number, 'num')
                    .($phone !== ''
                        ? $this->copyChip($display, $digits ?: $phone, 'phone', 'phone')
                        : '<span class="cu-nophone">No phone</span>')
                .'</div>'
            .'</div>'
        .'</div>';
    }

    /**
     * A small copyable value shown under the customer name.
     * $display is what the eye reads, $copy what lands on the clipboard.
     */
    protected function copyChip(string $display, string $copy, string $kind = 'num', ?string $glyph = null): string
    {
        $icon = '';
        if ($glyph === 'phone') {
            $icon = '<svg class="chip-glyph" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>';
        }

        return '<span class="chip chip--'.$kind.'">'
            .$icon
            .'<span class="chip-text">'.e($display).'</span>'
            .'<button type="button" class="copy-btn js-copy" data-copy="'.e($copy).'" title="Copy '.e($display).'" aria-label="Copy '.e($display).'">'
            .'<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>'
            .'</button></span>';
    }

    /** 01712345678 -> 01712 345678 */
    protected function prettyPhone(string $digits): string
    {
        $digits = preg_replace('/\D+/', '', $digits) ?: '';

        if (strlen($digits) === 11) {
            return substr($digits, 0, 5).' '.substr($digits, 5);
        }

        return $digits;
    }

    protected function statusPill(Order $o): string
    {
        return '<span class="pill '.$o->statusClass().'">'.e($o->statusLabel()).'</span>';
    }

    /** The SteadFast consignment, or a dash when it has not been sent. */
    protected function courierCell(Order $o): string
    {
        if (! $o->hasConsignment()) {
            return '<span class="courier-none">Not sent</span>';
        }

        $label = $o->steadfastStatusLabel();
        $title = $o->steadfast_tracking_code
            ? 'Tracking '.$o->steadfast_tracking_code
            : 'Consignment #'.$o->steadfast_consignment_id;

        return '<div class="courier-cell">'
            .'<span class="courier-chip" title="'.e($title).'">'
                .'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 6h13v11H3l-2-4Z"/><path d="M14 9h4l3 4v4h-7z"/><circle cx="6" cy="17" r="1.6"/><circle cx="17" cy="17" r="1.6"/></svg>'
                .'#'.e($o->steadfast_consignment_id)
            .'</span>'
            .($label ? '<span class="cell-sub">'.e($label).'</span>' : '')
            .'</div>';
    }

    protected function actions(Order $o): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-view" data-id="'.$o->id.'" title="Open order" aria-label="Open order">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$o->id.'" data-name="'.e($o->order_number).'" title="Delete order" aria-label="Delete order">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
