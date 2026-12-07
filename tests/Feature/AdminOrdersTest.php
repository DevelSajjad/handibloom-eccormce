<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryMethod;
use App\Models\Maker;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@orders.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function order(array $overrides = []): Order
    {
        $category = Category::firstOrCreate(['slug' => 'cat'], ['name' => 'Cat', 'art' => 'art-earrings', 'position' => 0]);
        $maker = Maker::firstOrCreate(['slug' => 'm'], ['name' => 'M', 'initials' => 'M', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);
        $product = Product::firstOrCreate(['slug' => 'earrings'], [
            'name' => 'Earrings', 'category_id' => $category->id, 'maker_id' => $maker->id,
            'price' => 500, 'blurb' => 'b', 'description' => 'd', 'stock' => 5,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [], 'materials' => [], 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        $order = Order::create(array_merge([
            'order_number' => 'HB00000001',
            'name' => 'Test Buyer',
            'email' => 'buyer@test.local',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping_method' => 'standard',
            'payment_method' => 'none',
            'subtotal' => 1000,
            'discount' => 0,
            'delivery' => 60,
            'cod_fee' => 0,
            'total' => 1060,
            'status' => 'placed',
            'placed_at' => now(),
        ], $overrides));

        $order->items()->create([
            'product_id' => $product->id, 'name' => 'Earrings', 'variant' => 'Blush',
            'price' => 500, 'qty' => 2, 'gift' => false, 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        return $order->fresh('items');
    }

    public function test_orders_page_and_data_render(): void
    {
        $this->order();

        $this->actingAs($this->admin)->get('/admin/orders')->assertOk()->assertSee('Orders');
        $r = $this->actingAs($this->admin)->getJson('/admin/orders/data')->assertOk();
        $this->assertSame(1, $r->json('recordsTotal'));
        $this->assertSame('HB00000001', $r->json('data.0.order_number'));
    }

    public function test_it_shows_a_full_order_payload(): void
    {
        $order = $this->order();

        $r = $this->actingAs($this->admin)
            ->getJson('/admin/orders/'.$order->order_number)
            ->assertOk();

        $this->assertSame('placed', $r->json('status'));
        $this->assertSame('Test Buyer', $r->json('customer.name'));
        $this->assertCount(1, $r->json('items'));
        $this->assertSame(1000, $r->json('totals.subtotal'));
        $this->assertSame('making', $r->json('next_states.0.status'));
    }

    public function test_status_moves_forward_through_the_pipeline(): void
    {
        $order = $this->order();

        foreach (['making', 'packed', 'shipped', 'delivered'] as $step) {
            $this->actingAs($this->admin)
                ->patchJson('/admin/orders/'.$order->order_number.'/status', ['status' => $step])
                ->assertOk()
                ->assertJson(['status' => $step]);

            $this->assertSame($step, $order->fresh()->status);
        }

        // a delivered order offers no further moves
        $this->assertSame([], $this->actingAs($this->admin)
            ->getJson('/admin/orders/'.$order->order_number)
            ->json('next_states'));
    }

    public function test_it_rejects_an_unknown_status(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin)
            ->patchJson('/admin/orders/'.$order->order_number.'/status', ['status' => 'teleported'])
            ->assertStatus(422);

        $this->assertSame('placed', $order->fresh()->status);
    }

    public function test_it_updates_fulfilment_details(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin)
            ->putJson('/admin/orders/'.$order->order_number, [
                'name' => 'New Name',
                'phone' => '01812345678',
                'address' => 'A new address, Dhaka',
                'tracking_number' => 'TRACK-123',
                'admin_note' => 'Called the customer.',
            ])
            ->assertOk();

        $order->refresh();
        $this->assertSame('New Name', $order->name);
        $this->assertSame('01812345678', $order->phone);
        $this->assertSame('TRACK-123', $order->tracking_number);
        $this->assertSame('Called the customer.', $order->admin_note);
    }

    public function test_it_rejects_a_non_bangladeshi_phone(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin)
            ->putJson('/admin/orders/'.$order->order_number, [
                'name' => 'New Name',
                'phone' => '9876543210',
                'address' => 'A new address, Dhaka',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('phone');
    }

    public function test_bulk_status_and_bulk_delete(): void
    {
        $a = $this->order();
        $b = $this->order(['order_number' => 'HB00000002', 'placed_at' => now()->subDay()]);

        $this->actingAs($this->admin)
            ->postJson('/admin/orders/bulk-status', ['ids' => [$a->id, $b->id], 'status' => 'packed'])
            ->assertOk();

        $this->assertSame('packed', $a->fresh()->status);
        $this->assertSame('packed', $b->fresh()->status);

        $this->actingAs($this->admin)
            ->postJson('/admin/orders/bulk-destroy', ['ids' => [$a->id, $b->id]])
            ->assertOk();

        $this->assertSame(0, Order::count());
    }

    public function test_delete_removes_one_order(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin)
            ->deleteJson('/admin/orders/'.$order->order_number)
            ->assertOk();

        $this->assertNull(Order::find($order->id));
    }

    public function test_guests_cannot_reach_the_orders_module(): void
    {
        $order = $this->order();

        $this->get('/admin/orders')->assertRedirect('/admin/login');
        // EnsureAdmin sends signed-out visitors to the login screen
        $this->getJson('/admin/orders/'.$order->order_number)->assertRedirect('/admin/login');
    }

    public function test_storefront_reads_the_admin_status(): void
    {
        $order = $this->order();
        $order->moveTo('shipped');

        $this->assertSame('On its way', $order->fresh()->customerStatusLabel());
        $this->assertSame('status-shipped', $order->fresh()->customerStatusClass());
        $this->assertSame(3, $order->fresh()->stage());
    }
}
