<?php

namespace Tests\Feature;

use Tests\TestCase;

class OrderConfirmationAndTrackTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    protected \App\Models\User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        \Spatie\Permission\Models\Role::findOrCreate('Super Admin', 'web');
        $this->admin = \App\Models\User::create([
            'name' => 'Test Admin',
            'email' => 'admin@cf.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function order(string $status = 'placed'): \App\Models\Order
    {
        $category = \App\Models\Category::firstOrCreate(['slug' => 'cat'], ['name' => 'Cat', 'art' => 'art-earrings', 'position' => 0]);
        $maker = \App\Models\Maker::firstOrCreate(['slug' => 'mk'], ['name' => 'M', 'initials' => 'M', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);
        $product = \App\Models\Product::firstOrCreate(['slug' => 'p1'], [
            'name' => 'Earrings', 'category_id' => $category->id, 'maker_id' => $maker->id,
            'price' => 500, 'blurb' => 'b', 'description' => 'd', 'stock' => 5,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [], 'materials' => [], 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        $order = \App\Models\Order::create([
            'order_number' => 'HB00000001',
            'name' => 'Sajjad Hossain',
            'email' => 'buyer@test.local',
            'phone' => '01712345678',
            'address' => 'House 6, Dhaka 1205',
            'shipping_method' => 'standard',
            'payment_method' => 'none',
            'subtotal' => 500,
            'discount' => 0,
            'delivery' => 140,
            'cod_fee' => 0,
            'total' => 640,
            'status' => $status,
            'placed_at' => now()->subDays(2),
        ]);

        $order->items()->create([
            'product_id' => $product->id, 'name' => 'Earrings', 'variant' => 'Blush',
            'price' => 500, 'qty' => 2, 'gift' => false, 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        return $order->fresh('items');
    }

    public function test_confirmation_renders_the_celebration_hero(): void
    {
        $order = $this->order();

        $r = $this->get('/order-confirmation/'.$order->order_number)->assertOk();

        $r->assertSee('Thank you');
        $r->assertSee('Sajjad');
        $r->assertSee('Order confirmed');
        $r->assertSee('cf-tick', false);      // the drawn tick
        $r->assertSee('What happens next');
        $r->assertSee('cf-item', false);
    }

    public function test_confirmation_shows_a_copy_button_and_piece_count(): void
    {
        $order = $this->order();

        $r = $this->get('/order-confirmation/'.$order->order_number)->assertOk();

        $r->assertSee('data-copy="'.$order->order_number.'"', false);
        $r->assertSee('js-copy', false);
        // 2 pieces across one line
        $r->assertSee('2 pieces');
    }

    public function test_confirmation_empty_state(): void
    {
        $this->get('/order-confirmation/HBDOESNOTEXIST')
            ->assertOk()
            ->assertSee('could not be found');
    }

    public function test_track_page_renders_the_progress_rail(): void
    {
        $order = $this->order('packed');

        $r = $this->get('/track?id='.$order->order_number)->assertOk();

        $r->assertSee('Track an order');
        $r->assertSee('tr-fill', false);
        $r->assertSee('tr-step', false);
        $r->assertSee('The journey');
        $r->assertSee('Packed');
    }

    public function test_track_fill_reflects_the_stage(): void
    {
        $order = $this->order('shipped');

        $r = $this->get('/track?id='.$order->order_number)->assertOk();

        // shipped is stage 3 of 4 -> 75%
        $r->assertSee('--pct: 75%', false);
    }

    public function test_track_marks_completed_and_current_steps(): void
    {
        $order = $this->order('packed');

        $html = $this->get('/track?id='.$order->order_number)->assertOk()->getContent();

        $this->assertStringContainsString('is-done', $html);
        $this->assertStringContainsString('is-current', $html);
        $this->assertStringContainsString('is-todo', $html);
    }

    public function test_track_unknown_number_shows_an_error(): void
    {
        $this->order('placed');

        $this->get('/track?id=HB00000009')
            ->assertOk()
            ->assertSee("We can't find HB00000009", false);
    }

    public function test_track_empty_state_without_orders(): void
    {
        $this->get('/track')
            ->assertOk()
            ->assertSee('No orders yet');
    }

    public function test_cancelled_order_reads_as_cancelled(): void
    {
        $order = $this->order('cancelled');

        $r = $this->get('/track?id='.$order->order_number)->assertOk();

        $r->assertSee('This order was cancelled');
        $r->assertSee('is-cancelled', false);
    }

    public function test_delivered_order_shows_no_eta(): void
    {
        $order = $this->order('delivered');

        $r = $this->get('/track?id='.$order->order_number)->assertOk();

        $r->assertSee('Delivered');
        $r->assertDontSee('tr-eta', false);
    }

    public function test_footer_lays_out_brand_shop_help(): void
    {
        $this->order();

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('hb-footer-brand', $html);
        $this->assertStringContainsString('footer-cols', $html);
        $this->assertStringContainsString('>Shop<', $html);
        $this->assertStringContainsString('>Help<', $html);
    }
}
