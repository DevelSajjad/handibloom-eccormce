<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryMethod;
use App\Models\Maker;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommerceModulesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // the admin guard checks a Spatie role, so seed a Super Admin
        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@commerce.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function product(): Product
    {
        $category = Category::create(['name' => 'Test Category', 'slug' => 'test-category', 'art' => 'art-earrings', 'position' => 0]);
        $maker = Maker::create(['name' => 'Test Maker', 'slug' => 'test-maker', 'initials' => 'TM', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'Test']);

        return Product::create([
            'name' => 'Test Earrings',
            'slug' => 'test-earrings',
            'category_id' => $category->id,
            'maker_id' => $maker->id,
            'price' => 500,
            'blurb' => 'Handmade resin earrings.',
            'description' => 'A test product.',
            'stock' => 10,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [],
            'materials' => [],
            'art' => 'art-earrings',
            'tint' => '#F9E3E1',
        ]);
    }

    public function test_promo_pages_render(): void
    {
        $this->actingAs($this->admin)->get('/admin/promos')->assertOk()->assertSee('Promos');
        $this->actingAs($this->admin)->getJson('/admin/promos/data')->assertOk();
    }

    public function test_promo_crud(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/promos', [
            'code' => 'TESTX', 'percent' => 25, 'is_active' => true,
        ])->assertOk();

        $promo = Promo::where('code', 'TESTX')->firstOrFail();
        $this->assertSame(25, $promo->percent);

        $this->actingAs($this->admin)->putJson("/admin/promos/{$promo->id}", [
            'code' => 'TESTX', 'percent' => 30, 'is_active' => false,
        ])->assertOk();
        $this->assertSame(30, $promo->fresh()->percent);
        $this->assertFalse($promo->fresh()->is_active);

        $this->actingAs($this->admin)->postJson('/admin/promos/bulk-destroy', [
            'ids' => [$promo->id],
        ])->assertOk();
        $this->assertNull(Promo::find($promo->id));
    }

    public function test_delivery_pages_and_crud(): void
    {
        $this->actingAs($this->admin)->get('/admin/settings/delivery')->assertOk()->assertSee('Delivery');
        $this->actingAs($this->admin)->getJson('/admin/settings/delivery/data')->assertOk();

        $this->actingAs($this->admin)->postJson('/admin/settings/delivery', [
            'name' => 'Test Courier', 'fee' => 80, 'free_threshold' => 1500, 'is_active' => true,
        ])->assertOk();

        $m = DeliveryMethod::where('name', 'Test Courier')->firstOrFail();
        $this->assertSame('test-courier', $m->slug);
        $this->assertSame(80, $m->feeFor(100));
        $this->assertSame(0, $m->feeFor(2000));

        $this->actingAs($this->admin)->postJson('/admin/settings/delivery/bulk-destroy', [
            'ids' => [$m->id],
        ])->assertOk();
        $this->assertNull(DeliveryMethod::find($m->id));
    }

    public function test_checkout_rejects_indian_number(): void
    {
        $product = $this->product();
        DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 1]);

        $this->post('/checkout', [
            'name' => 'Test Buyer',
            'phone' => '9876543210',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping' => 'standard',
            'terms' => '1',
        ])->assertSessionHasErrors('phone');
    }

    public function test_checkout_places_order_with_bd_phone(): void
    {
        $product = $this->product();
        DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 1]);

        $this->post('/checkout', [
            'name' => 'Test Buyer',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping' => 'standard',
            'terms' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['phone' => '01712345678', 'email' => null]);
    }

    public function test_checkout_uses_delivery_method_fee(): void
    {
        $product = $this->product();
        DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);
        $express = DeliveryMethod::create(['name' => 'Express', 'slug' => 'express', 'fee' => 140, 'is_active' => true, 'position' => 2]);
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 1]);

        $this->post('/checkout', [
            'name' => 'Test Buyer',
            'phone' => '01812345678',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping' => 'express',
            'terms' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['shipping_method' => 'express']);
        $this->assertSame(140, $express->feeFor(500));
    }

    protected function customer(): User
    {
        return User::create([
            'name' => 'Test Buyer',
            'email' => 'buyer@commerce.test',
            'password' => Hash::make('password'),
        ]);
    }

    protected function cartWith(Product $product): void
    {
        DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 2]);
    }

    public function test_guest_cannot_apply_promo(): void
    {
        $this->cartWith($this->product());
        Promo::create(['code' => 'GUEST10', 'percent' => 10, 'is_active' => true]);

        $this->postJson('/checkout/promo', ['promo' => 'GUEST10'])
            ->assertStatus(401)
            ->assertJson(['needs_login' => true]);

        $this->assertNull(session('promo'));
    }

    public function test_signed_in_customer_can_apply_and_remove_promo(): void
    {
        $this->cartWith($this->product());
        Promo::create(['code' => 'BLOOM10', 'percent' => 10, 'is_active' => true]);

        $this->actingAs($this->customer())
            ->postJson('/checkout/promo', ['promo' => 'bloom10'])
            ->assertOk()
            ->assertJson(['ok' => true, 'promo' => 'BLOOM10', 'percent' => 10]);

        $this->assertSame('BLOOM10', session('promo'));

        $this->deleteJson('/checkout/promo')->assertOk();
        $this->assertNull(session('promo'));
    }

    public function test_promo_is_single_use_per_customer(): void
    {
        $product = $this->product();
        $customer = $this->customer();
        $promo = Promo::create(['code' => 'ONCE15', 'percent' => 15, 'is_active' => true]);

        $this->cartWith($product);
        $this->actingAs($customer);

        $this->postJson('/checkout/promo', ['promo' => 'ONCE15'])->assertOk();

        $this->post('/checkout', [
            'name' => 'Test Buyer',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping' => 'standard',
            'terms' => '1',
        ])->assertRedirect();

        $order = \App\Models\Order::latest('id')->firstOrFail();
        $this->assertSame('ONCE15', $order->promo);
        $this->assertTrue($promo->usedBy($customer->id));

        // second attempt with the same code is rejected
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 1]);
        $this->postJson('/checkout/promo', ['promo' => 'ONCE15'])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        $this->assertNull(session('promo'));
    }

    public function test_promo_applies_discount_to_order_total(): void
    {
        $product = $this->product();
        $customer = $this->customer();
        Promo::create(['code' => 'TEN', 'percent' => 10, 'is_active' => true]);

        $this->cartWith($product);
        $this->actingAs($customer);
        $this->postJson('/checkout/promo', ['promo' => 'TEN'])->assertOk();

        $this->post('/checkout', [
            'name' => 'Test Buyer',
            'phone' => '01712345678',
            'address' => 'House 1, Road 2, Dhaka',
            'shipping' => 'standard',
            'terms' => '1',
        ])->assertRedirect();

        $order = \App\Models\Order::latest('id')->firstOrFail();
        // 2 × 500 = 1000 subtotal, 10% off = 100
        $this->assertSame(1000, $order->subtotal);
        $this->assertSame(100, $order->discount);
        $this->assertSame('TEN', $order->promo);
    }

    public function test_thumbnail_matches_the_chosen_colourway(): void
    {
        $product = $this->product();
        $product->update(['colors' => [
            ['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings'],
            ['name' => 'Ivory', 'tint' => '#F6F0E3', 'art' => 'art-earrings-ivory'],
            ['name' => 'Rose', 'tint' => '#F8DDE0', 'art' => 'art-earrings'],
        ]]);

        foreach ([['a.jpg', 1], ['b.jpg', 2], ['c.jpg', 3]] as $i => [$path, $pos]) {
            $product->images()->create(['path' => 'products/'.$path, 'position' => $pos]);
        }

        $product->load('images');

        // images are positional: Nth colour -> Nth image
        $this->assertSame('/storage/products/a.jpg', $product->thumbnailFor('Blush'));
        $this->assertSame('/storage/products/b.jpg', $product->thumbnailFor('Ivory'));
        $this->assertSame('/storage/products/c.jpg', $product->thumbnailFor('Rose'));

        // unknown or empty variant falls back to the first image
        $this->assertSame('/storage/products/a.jpg', $product->thumbnailFor('Nope'));
        $this->assertSame('/storage/products/a.jpg', $product->thumbnailFor(null));
    }

    public function test_cart_and_checkout_show_the_colourway_photo_and_quantity(): void
    {
        $product = $this->product();
        $product->update(['colors' => [
            ['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings'],
            ['name' => 'Ivory', 'tint' => '#F6F0E3', 'art' => 'art-earrings-ivory'],
        ]]);
        $product->images()->create(['path' => 'products/one.jpg', 'position' => 1]);
        $product->images()->create(['path' => 'products/two.jpg', 'position' => 2]);

        DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 2]);
        $this->post('/cart', ['product_id' => $product->id, 'variant' => 'Ivory', 'qty' => 3]);

        $this->get('/cart')
            ->assertOk()
            ->assertSee('/storage/products/one.jpg', false)
            ->assertSee('/storage/products/two.jpg', false)
            ->assertSee('qty-value', false);

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('/storage/products/one.jpg', false)
            ->assertSee('/storage/products/two.jpg', false)
            // the quantity badge and the per-unit breakdown both show the count
            ->assertSee('order-mini-qty', false)
            ->assertSee('order-mini-breakdown', false);
    }
}
