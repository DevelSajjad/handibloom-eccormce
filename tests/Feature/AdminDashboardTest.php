<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Maker;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@dash.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function seedOrder(string $number, int $total, string $status, $placed, int $qty = 1): Order
    {
        $category = Category::firstOrCreate(['slug' => 'jewelry'], ['name' => 'Jewelry', 'art' => 'art-earrings', 'position' => 0]);
        $maker = Maker::firstOrCreate(['slug' => 'mk'], ['name' => 'M', 'initials' => 'M', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);
        $product = Product::firstOrCreate(['slug' => 'p1'], [
            'name' => 'Earrings', 'category_id' => $category->id, 'maker_id' => $maker->id,
            'price' => 500, 'blurb' => 'b', 'description' => 'd', 'stock' => 5,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [], 'materials' => [], 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        $order = Order::create([
            'order_number' => $number,
            'name' => 'Buyer '.$number,
            'email' => strtolower($number).'@test.local',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping_method' => 'standard',
            'payment_method' => 'none',
            'subtotal' => $total,
            'discount' => 0,
            'delivery' => 0,
            'cod_fee' => 0,
            'total' => $total,
            'status' => $status,
            'placed_at' => $placed,
        ]);

        OrderItem::create([
            'order_id' => $order->id, 'product_id' => $product->id, 'name' => $product->name,
            'variant' => 'Blush', 'price' => 500, 'qty' => $qty, 'gift' => false,
            'art' => $product->art, 'tint' => $product->tint,
        ]);

        return $order;
    }

    public function test_dashboard_renders_with_real_figures(): void
    {
        $this->seedOrder('HB00000001', 1500, 'delivered', now()->subDay());
        $this->seedOrder('HB00000002', 900, 'placed', now());
        // cancelled orders must not count toward revenue
        $this->seedOrder('HB00000003', 9999, 'cancelled', now());

        $r = $this->actingAs($this->admin)->get('/admin')->assertOk();

        $r->assertSee('window.__CHART__');
        $r->assertSee('window.__DONUT__');
        $r->assertSee('HB00000001');
        $r->assertSee('js-copy', false);

        // revenue = 1500 + 900, excluding the cancelled 9,999
        $r->assertSee('data-count="2400"', false);
    }

    public function test_dashboard_handles_an_empty_store(): void
    {
        $this->actingAs($this->admin)->get('/admin')
            ->assertOk()
            ->assertSee('No orders yet.');
    }

    public function test_charts_group_orders_into_the_selected_ranges(): void
    {
        $this->seedOrder('HB00000001', 800, 'delivered', now()->subDays(2));
        $this->seedOrder('HB00000002', 400, 'delivered', now()->subDays(20));

        $ctrl = app(\App\Http\Controllers\Admin\DashboardController::class);
        $method = new \ReflectionMethod($ctrl, 'series');
        $method->setAccessible(true);

        $week = $method->invoke($ctrl, '7D');
        $month = $method->invoke($ctrl, '30D');

        $this->assertCount(7, $week['rev']);
        $this->assertCount(10, $month['rev']);
        $this->assertSame(800, array_sum($week['rev']));   // only the recent one
        $this->assertSame(1200, array_sum($month['rev'])); // both, inside 30 days
    }

    public function test_orders_list_shows_a_copy_button_for_each_number(): void
    {
        $this->seedOrder('HB00000001', 800, 'placed', now());

        $r = $this->actingAs($this->admin)->getJson('/admin/orders/data')->assertOk();
        $customer = $r->json('data.0.customer');

        $this->assertStringContainsString('js-copy', $customer);
        $this->assertStringContainsString('data-copy="HB00000001"', $customer);
        $this->assertStringContainsString('HB00000001', $customer);
    }

    public function test_customer_cell_shows_a_copyable_phone(): void
    {
        $this->seedOrder('HB00000001', 800, 'placed', now());

        $customer = $this->actingAs($this->admin)
            ->getJson('/admin/orders/data')
            ->assertOk()
            ->json('data.0.customer');

        // phone is shown formatted but copies as raw digits
        $this->assertStringContainsString('01712 345678', $customer);
        $this->assertStringContainsString('data-copy="01712345678"', $customer);
        $this->assertStringContainsString('chip--phone', $customer);
    }

    public function test_customer_search_matches_phone_and_order_number(): void
    {
        $this->seedOrder('HB00000001', 800, 'placed', now());
        $this->seedOrder('HB00000002', 400, 'placed', now()->subDay());

        // Yajra keeps filter state for the life of a process, so each term needs
        // its own test run to behave like a real, isolated HTTP request.
        $this->assertSame(2, $this->searchCount('01712345678'));
    }

    public function test_customer_search_matches_an_order_number(): void
    {
        $this->seedOrder('HB00000001', 800, 'placed', now());
        $this->seedOrder('HB00000002', 400, 'placed', now()->subDay());

        $this->assertSame(1, $this->searchCount('HB00000001'));
    }

    public function test_customer_search_excludes_non_matches(): void
    {
        $this->seedOrder('HB00000001', 800, 'placed', now());

        $this->assertSame(0, $this->searchCount('nobody-by-this-name'));
    }

    protected function searchCount(string $term): int
    {
        $columns = [];
        foreach (['id', 'customer', 'placed', 'pieces', 'total', 'status_label', 'action'] as $name) {
            $columns[] = [
                'data' => $name,
                'name' => $name,
                'searchable' => $name === 'customer' ? 'true' : 'false',
                'orderable' => 'false',
                'search' => ['value' => '', 'regex' => 'false'],
            ];
        }

        return $this->actingAs($this->admin)
            ->getJson('/admin/orders/data?'.http_build_query([
                'draw' => 1, 'start' => 0, 'length' => 10,
                'search' => ['value' => $term, 'regex' => 'false'],
                'columns' => $columns,
                'order' => [],
            ]))
            ->json('recordsFiltered');
    }
}
