<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /** How each range splits into chart buckets. */
    private const RANGES = [
        '7D' => ['days' => 7, 'buckets' => 7, 'label' => 'last 7 days', 'short' => 'this week'],
        '30D' => ['days' => 30, 'buckets' => 10, 'label' => 'last 30 days', 'short' => 'this month'],
        '90D' => ['days' => 90, 'buckets' => 9, 'label' => 'last 90 days', 'short' => 'this quarter'],
    ];

    private const DEFAULT_RANGE = '7D';

    public function index(Request $request)
    {
        $period = $this->period($request);
        $built = $this->build($period);

        return view('admin.dashboard', $built + [
            'firstName' => explode(' ', trim(auth()->user()?->name ?? 'there'))[0],
            'period' => $period,
            'chart' => collect(array_keys(self::RANGES))
                ->mapWithKeys(fn ($key) => [$key => $this->series($key)])
                ->all(),
            'recentOrders' => $this->recentOrders(),
            'activity' => $this->activity(),
            'today' => [
                'orders' => Order::whereDate('placed_at', today())->count(),
                'revenue' => (int) Order::whereDate('placed_at', today())->where('status', '!=', 'cancelled')->sum('total'),
            ],
        ]);
    }

    /** Everything that changes when the range selector moves. */
    public function data(Request $request)
    {
        $period = $this->period($request);
        $built = $this->build($period);

        return response()->json([
            'period' => $period,
            'range' => [
                'label' => self::RANGES[$period]['label'],
                'short' => self::RANGES[$period]['short'],
            ],
            'stats' => $built['stats'],
            'spark' => $built['sparkline'],
            'donut' => $built['donutHtml'],
            'donutState' => $built['categories'],
            'top' => $built['topHtml'],
            'deltas' => $built['deltaHtml'],
            'charts' => collect(array_keys(self::RANGES))
                ->mapWithKeys(fn ($key) => [$key => $this->series($key)])
                ->all(),
        ]);
    }

    protected function period(Request $request): string
    {
        $period = strtoupper((string) $request->query('period', self::DEFAULT_RANGE));

        return array_key_exists($period, self::RANGES) ? $period : self::DEFAULT_RANGE;
    }

    /** All the period-scoped pieces, shared by the page and the JSON endpoint. */
    protected function build(string $period): array
    {
        $range = $this->range($period);
        $stats = $this->headlineStats($range);
        $byCategory = $this->salesByCategory($range['from'], $range['to']);
        $topProducts = $this->topProducts($range['from'], $range['to']);
        $meta = self::RANGES[$period];

        return [
            'rangeMeta' => $meta,
            'stats' => $stats,
            'categories' => $byCategory['rows'],
            'categoryTotal' => $byCategory['total'],
            'topProducts' => $topProducts,
            'sparkline' => $this->series($period)['rev'],
            'donutHtml' => view('admin.partials.dashboard-donut', [
                'categories' => $byCategory['rows'],
                'categoryTotal' => $byCategory['total'],
                'periodLabel' => $meta['label'],
            ])->render(),
            'topHtml' => view('admin.partials.dashboard-top', [
                'topProducts' => $topProducts,
            ])->render(),
            'deltaHtml' => [
                'revenue' => view('admin.partials.delta', ['value' => $stats['revenue_delta']])->render(),
                'orders' => view('admin.partials.delta', ['value' => $stats['orders_delta']])->render(),
                'customers' => view('admin.partials.delta', ['value' => $stats['customers_delta']])->render(),
                'aov' => view('admin.partials.delta', ['value' => $stats['aov_delta']])->render(),
            ],
        ];
    }

    /** Build the [from, to] window for a range key. */
    protected function range(string $key): array
    {
        $days = self::RANGES[$key]['days'] ?? 7;

        return [
            'from' => Carbon::today()->subDays($days - 1)->startOfDay(),
            'to' => Carbon::now()->endOfDay(),
            'prevFrom' => Carbon::today()->subDays($days * 2 - 1)->startOfDay(),
            'prevTo' => Carbon::today()->subDays($days)->endOfDay(),
            'days' => $days,
            'buckets' => self::RANGES[$key]['buckets'] ?? $days,
        ];
    }

    protected function headlineStats(array $range): array
    {
        $current = $this->window($range['from'], $range['to']);
        $previous = $this->window($range['prevFrom'], $range['prevTo']);

        return [
            'revenue' => $current['revenue'],
            'revenue_delta' => $this->delta($current['revenue'], $previous['revenue']),
            'orders' => $current['orders'],
            'orders_delta' => $this->delta($current['orders'], $previous['orders']),
            'customers' => $current['customers'],
            'customers_delta' => $this->delta($current['customers'], $previous['customers']),
            'aov' => $current['orders'] ? (int) round($current['revenue'] / $current['orders']) : 0,
            'aov_delta' => $this->delta(
                $current['orders'] ? $current['revenue'] / $current['orders'] : 0,
                $previous['orders'] ? $previous['revenue'] / $previous['orders'] : 0
            ),
            'pieces' => $current['pieces'],
            'repeat' => $current['repeat'],
        ];
    }

    protected function window(Carbon $from, Carbon $to): array
    {
        $orders = Order::query()
            ->whereBetween('placed_at', [$from, $to])
            ->where('status', '!=', 'cancelled');

        $revenue = (int) (clone $orders)->sum('total');
        $count = (clone $orders)->count();

        $customers = User::whereBetween('created_at', [$from, $to])->count();

        $pieces = (int) OrderItem::query()
            ->whereHas('order', fn ($q) => $q->whereBetween('placed_at', [$from, $to])->where('status', '!=', 'cancelled'))
            ->sum('qty');

        // customers with more than one order in the window
        $repeat = Order::query()
            ->whereBetween('placed_at', [$from, $to])
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('email')
            ->selectRaw('email, count(*) as c')
            ->groupBy('email')
            ->havingRaw('count(*) > 1')
            ->get()
            ->count();

        return compact('revenue', 'count', 'customers', 'pieces', 'repeat') + ['orders' => $count];
    }

    protected function delta(float|int $now, float|int $before): ?float
    {
        if (! $before) {
            return $now > 0 ? 100.0 : null;
        }

        return round((($now - $before) / $before) * 100, 1);
    }

    /** Revenue + orders split into evenly-sized buckets across the range. */
    protected function series(string $key): array
    {
        $range = $this->range($key);
        $buckets = $range['buckets'];
        $days = $range['days'];
        $per = $days / $buckets;

        $orders = Order::query()
            ->whereBetween('placed_at', [$range['from'], $range['to']])
            ->where('status', '!=', 'cancelled')
            ->get(['placed_at', 'total']);

        $rev = array_fill(0, $buckets, 0);
        $ord = array_fill(0, $buckets, 0);

        foreach ($orders as $order) {
            $offset = (int) floor($range['from']->diffInSeconds($order->placed_at) / 86400 / $per);
            $offset = max(0, min($buckets - 1, $offset));
            $rev[$offset] += (int) $order->total;
            $ord[$offset] += 1;
        }

        $labels = [];
        for ($i = 0; $i < $buckets; $i++) {
            $start = $range['from']->copy()->addDays((int) round($i * $per));
            $labels[] = $key === '7D' ? $start->format('D') : $start->format('j M');
        }

        return ['labels' => $labels, 'rev' => $rev, 'ord' => $ord];
    }

    /** Revenue per category for the donut. */
    protected function salesByCategory(Carbon $from, Carbon $to): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereBetween('orders.placed_at', [$from, $to])
            ->where('orders.status', '!=', 'cancelled')
            ->groupBy('categories.id', 'categories.name')
            ->selectRaw('categories.name as name, sum(order_items.price * order_items.qty) as revenue, sum(order_items.qty) as pieces')
            ->orderByDesc('revenue')
            ->get();

        $total = (int) $rows->sum('revenue');
        $palette = ['#C4705B', '#7E9583', '#E4BD72', '#CB9182', '#9C8AA4', '#8AA6B8'];

        return [
            'total' => $total,
            'rows' => $rows->values()->map(function ($row, $i) use ($total, $palette) {
                $revenue = (int) $row->revenue;

                return [
                    'label' => $row->name,
                    'pct' => $total ? (int) round($revenue / $total * 100) : 0,
                    'amt' => money($revenue),
                    'pieces' => (int) $row->pieces,
                    'color' => $palette[$i % count($palette)],
                ];
            })->all(),
        ];
    }

    protected function recentOrders(): array
    {
        return Order::query()
            ->withCount('items')
            ->latest('placed_at')
            ->take(6)
            ->get()
            ->map(fn (Order $o) => [
                'number' => $o->order_number,
                'name' => $o->name,
                'initials' => $this->initials($o->name),
                'items' => $o->items_count,
                'total' => (int) $o->total,
                'status' => $o->statusLabel(),
                'class' => $o->statusClass(),
                'placed' => optional($o->placed_at)?->diffForHumans(short: true),
            ])
            ->all();
    }

    protected function topProducts(Carbon $from, Carbon $to): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.placed_at', [$from, $to])
            ->where('orders.status', '!=', 'cancelled')
            ->groupBy('order_items.product_id', 'order_items.name')
            ->selectRaw('order_items.product_id, order_items.name, sum(order_items.qty) as qty, sum(order_items.price * order_items.qty) as revenue')
            ->orderByDesc('revenue')
            ->take(4)
            ->get();

        $max = max(1, (int) $rows->max('revenue'));
        $thumbs = Product::with('images')
            ->whereIn('id', $rows->pluck('product_id')->filter())
            ->get()
            ->keyBy('id');

        return $rows->values()->map(function ($row, $i) use ($max, $thumbs) {
            $product = $thumbs->get($row->product_id);

            return [
                'name' => $row->name,
                'qty' => (int) $row->qty,
                'revenue' => (int) $row->revenue,
                'pct' => (int) round($row->revenue / $max * 100),
                'image' => $product?->thumbnailFor(null),
                'rank' => $i + 1,
            ];
        })->all();
    }

    /** A merged feed of recent orders, reviews and sign-ups. */
    protected function activity(): array
    {
        $items = collect();

        Order::latest('placed_at')->take(4)->get()->each(function (Order $o) use ($items) {
            $items->push([
                'icon' => 'cart',
                'tone' => 't-terra',
                'text' => '<b>'.e($o->name).'</b> placed <b>'.e($o->order_number).'</b> for <b>'.money($o->total).'</b>',
                'at' => $o->placed_at,
            ]);
        });

        Review::latest('created_at')->take(3)->get()->each(function (Review $r) use ($items) {
            $items->push([
                'icon' => 'star',
                'tone' => 't-gold',
                'text' => '<b>'.e($r->name).'</b> left a '.$r->stars.'-star review',
                'at' => $r->created_at,
            ]);
        });

        User::latest('created_at')->take(3)->get()->each(function (User $u) use ($items) {
            $items->push([
                'icon' => 'user',
                'tone' => 't-sage',
                'text' => '<b>'.e($u->name).'</b> created an account',
                'at' => $u->created_at,
            ]);
        });

        return $items
            ->filter(fn ($i) => $i['at'])
            ->sortByDesc('at')
            ->take(6)
            ->map(function ($i) {
                $i['time'] = $i['at']->diffForHumans(short: true);
                unset($i['at']);

                return $i;
            })
            ->values()
            ->all();
    }

    protected function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];

        return strtoupper(mb_substr($parts[0] ?? 'A', 0, 1).mb_substr($parts[1] ?? '', 0, 1)) ?: 'A';
    }
}
