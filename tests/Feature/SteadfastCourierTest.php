<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Courier;
use App\Models\Maker;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\Steadfast;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SteadfastCourierTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@courier.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function courier(array $overrides = []): Courier
    {
        return Courier::create(array_merge([
            'name' => 'SteadFast',
            'provider' => 'steadfast',
            'base_url' => 'https://portal.packzy.com/api/v1',
            'api_key' => 'test-api-key',
            'secret_key' => 'test-secret-key',
            'is_enabled' => true,
            'is_default' => true,
            'position' => 0,
        ], $overrides));
    }

    protected function order(string $number = 'HB00000001', int $total = 640): Order
    {
        $category = Category::firstOrCreate(['slug' => 'cat'], ['name' => 'Cat', 'art' => 'art-earrings', 'position' => 0]);
        $maker = Maker::firstOrCreate(['slug' => 'mk'], ['name' => 'M', 'initials' => 'M', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);
        $product = Product::firstOrCreate(['slug' => 'p1'], [
            'name' => 'Earrings', 'category_id' => $category->id, 'maker_id' => $maker->id,
            'price' => 500, 'blurb' => 'b', 'description' => 'd', 'stock' => 5,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [], 'materials' => [], 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        $order = Order::create([
            'order_number' => $number,
            'name' => 'Sajjad Hossain',
            'email' => 'buyer@test.local',
            'phone' => '01712345678',
            'address' => 'House 6, Road 2, Dhanmondi, Dhaka',
            'shipping_method' => 'standard',
            'payment_method' => 'none',
            'subtotal' => 500,
            'discount' => 0,
            'delivery' => $total - 500,
            'cod_fee' => 0,
            'total' => $total,
            'status' => 'packed',
            'placed_at' => now()->subDay(),
        ]);

        $order->items()->create([
            'product_id' => $product->id, 'name' => 'Earrings', 'variant' => 'Blush',
            'price' => 500, 'qty' => 1, 'gift' => false, 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);

        return $order->fresh('items');
    }

    /* ---------------- the couriers table ---------------- */

    public function test_courier_page_renders_the_base_url_field(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/settings/courier')
            ->assertOk()
            ->assertSee('Couriers')
            ->assertSee('base URL', false)
            ->assertSee('https://portal.packzy.com/api/v1');
    }

    public function test_it_stores_a_courier_with_a_custom_base_url(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/settings/courier', [
            'name' => 'SteadFast Sandbox',
            'provider' => 'steadfast',
            'base_url' => 'https://sandbox.packzy.com/api/v1',
            'api_key' => 'k',
            'secret_key' => 's',
            'is_enabled' => true,
        ])->assertOk();

        $courier = Courier::where('name', 'SteadFast Sandbox')->firstOrFail();
        $this->assertSame('https://sandbox.packzy.com/api/v1', $courier->baseUrl());
        $this->assertTrue($courier->is_default, 'the first courier becomes the default');
        $this->assertTrue($courier->ready());
        $this->assertTrue($courier->usesCustomBase());
    }

    public function test_base_url_must_be_https_on_the_providers_domain(): void
    {
        foreach ([
            'http://portal.packzy.com/api/v1',       // not https
            'https://evil.example.com/api/v1',       // wrong host
            'https://portal.packzy.com.evil.test/x', // suffix trick
        ] as $bad) {
            $this->actingAs($this->admin)->postJson('/admin/settings/courier', [
                'name' => 'Bad', 'provider' => 'steadfast', 'base_url' => $bad,
            ])->assertStatus(422)->assertJsonValidationErrors('base_url');
        }

        $this->assertSame(0, Courier::count());
    }

    public function test_it_saves_credentials_and_masks_the_secret(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/settings/courier', [
            'name' => 'SteadFast',
            'provider' => 'steadfast',
            'base_url' => 'https://portal.packzy.com/api/v1',
            'api_key' => 'my-api-key',
            'secret_key' => 'super-secret-value',
            'is_enabled' => true,
        ])->assertOk();

        $courier = Courier::firstOrFail();
        $this->assertTrue($courier->ready());
        $this->assertSame('my-api-key', $courier->api_key);
        $this->assertStringEndsWith('alue', $courier->secretMasked());
        $this->assertStringNotContainsString('super-secret', $courier->secretMasked());
    }

    public function test_blank_secret_keeps_the_stored_one(): void
    {
        $courier = $this->courier();

        $this->actingAs($this->admin)->putJson('/admin/settings/courier/'.$courier->id, [
            'name' => 'SteadFast',
            'provider' => 'steadfast',
            'base_url' => 'https://portal.packzy.com/api/v1',
            'api_key' => 'new-key',
            'secret_key' => '',
            'is_enabled' => true,
        ])->assertOk();

        $courier->refresh();
        $this->assertSame('new-key', $courier->api_key);
        $this->assertSame('test-secret-key', $courier->secret_key);
    }

    public function test_not_ready_without_keys(): void
    {
        $courier = $this->courier(['secret_key' => null]);
        $this->assertFalse($courier->ready());

        $courier->update(['secret_key' => 's', 'is_enabled' => false]);
        $this->assertFalse($courier->fresh()->ready());
    }

    public function test_only_one_courier_is_the_default(): void
    {
        $a = $this->courier(['name' => 'A', 'is_default' => true]);
        $b = $this->courier(['name' => 'B', 'is_default' => false, 'position' => 1]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/'.$b->id.'/default')
            ->assertOk();

        $this->assertFalse($a->fresh()->is_default);
        $this->assertTrue($b->fresh()->is_default);
    }

    public function test_a_courier_with_orders_cannot_be_deleted(): void
    {
        $courier = $this->courier();
        $order = $this->order();
        $order->update(['courier_id' => $courier->id, 'steadfast_consignment_id' => 1]);

        $this->actingAs($this->admin)
            ->deleteJson('/admin/settings/courier/'.$courier->id)
            ->assertStatus(422);

        $this->assertNotNull(Courier::find($courier->id));
        $this->assertSame($courier->id, $order->fresh()->courier_id);
    }

    /* ---------------- payload ---------------- */

    public function test_order_payload_matches_the_steadfast_contract(): void
    {
        $order = $this->order('HB00000001', 640);

        $payload = Steadfast::from($this->courier())->orderPayload($order);

        $this->assertSame('HB00000001', $payload['invoice']);
        $this->assertSame('Sajjad Hossain', $payload['recipient_name']);
        $this->assertSame('01712345678', $payload['recipient_phone']);
        $this->assertStringContainsString('Dhanmondi', $payload['recipient_address']);
        $this->assertSame(640, $payload['cod_amount']);
        $this->assertSame(1, $payload['total_lot']);
        $this->assertSame(0, $payload['delivery_type']);
    }

    public function test_payload_normalises_a_country_code_phone(): void
    {
        $order = $this->order();
        $order->update(['phone' => '+8801712345678']);

        $payload = Steadfast::from($this->courier())->orderPayload($order->fresh('items'));

        $this->assertSame('01712345678', $payload['recipient_phone']);
    }

    /* ---------------- send ---------------- */

    public function test_it_sends_selected_orders_and_stores_the_consignment(): void
    {
        $courier = $this->courier();
        $order = $this->order();

        Http::fake([
            'portal.packzy.com/api/v1/create_order' => Http::response([
                'status' => 200,
                'message' => 'Consignment has been created successfully.',
                'consignment' => [
                    'consignment_id' => 131822154,
                    'invoice' => 'HB00000001',
                    'tracking_code' => '7DB724A65D4',
                    'status' => 'in_review',
                ],
            ], 200),
        ]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id]])
            ->assertOk()
            ->assertJson(['ok' => true, 'sent' => 1, 'failed' => 0]);

        $order->refresh();
        $this->assertSame(131822154, $order->steadfast_consignment_id);
        $this->assertSame('7DB724A65D4', $order->steadfast_tracking_code);
        $this->assertSame('in_review', $order->steadfast_status);
        $this->assertSame($courier->id, $order->courier_id);
        $this->assertNotNull($order->steadfast_sent_at);
        $this->assertSame('shipped', $order->status);
        $this->assertSame('7DB724A65D4', $order->tracking_number);
    }

    public function test_sending_uses_the_couriers_own_base_url_and_headers(): void
    {
        $this->courier([
            'base_url' => 'https://sandbox.packzy.com/api/v1',
            'api_key' => 'sb-key',
            'secret_key' => 'sb-secret',
        ]);
        $order = $this->order();

        Http::fake(['*' => Http::response([
            'status' => 200,
            'consignment' => ['consignment_id' => 1, 'tracking_code' => 'X', 'status' => 'in_review'],
        ], 200)]);

        $this->actingAs($this->admin)->postJson('/admin/settings/courier/send', ['ids' => [$order->id]]);

        Http::assertSent(function (Request $request) {
            return str_starts_with($request->url(), 'https://sandbox.packzy.com/api/v1/create_order')
                && $request->hasHeader('api-key', 'sb-key')
                && $request->hasHeader('secret-key', 'sb-secret')
                && $request['cod_amount'] === 640;
        });
    }

    public function test_send_can_target_a_specific_courier(): void
    {
        $this->courier(['name' => 'Default', 'is_default' => true]);
        $other = $this->courier([
            'name' => 'Other', 'is_default' => false, 'position' => 1,
            'base_url' => 'https://other.packzy.com/api/v1', 'api_key' => 'other-key',
        ]);
        $order = $this->order();

        Http::fake(['*' => Http::response([
            'status' => 200,
            'consignment' => ['consignment_id' => 7, 'tracking_code' => 'Y', 'status' => 'in_review'],
        ], 200)]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id], 'courier_id' => $other->id])
            ->assertOk();

        $this->assertSame($other->id, $order->fresh()->courier_id);
        Http::assertSent(fn (Request $r) => str_starts_with($r->url(), 'https://other.packzy.com'));
    }

    public function test_send_is_refused_without_a_configured_courier(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id]])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        $this->assertNull($order->fresh()->steadfast_consignment_id);
    }

    public function test_send_is_refused_when_the_courier_is_not_ready(): void
    {
        $this->courier(['secret_key' => null]);
        $order = $this->order();

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id]])
            ->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_an_already_sent_order_is_not_sent_twice(): void
    {
        $courier = $this->courier();
        $order = $this->order();
        $order->update(['steadfast_consignment_id' => 999, 'courier_id' => $courier->id]);

        Http::fake(['*' => Http::response(['status' => 200, 'consignment' => ['consignment_id' => 1]], 200)]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id]])
            ->assertOk()
            ->assertJson(['sent' => 0, 'failed' => 1]);

        Http::assertNothingSent();
        $this->assertSame(999, $order->fresh()->steadfast_consignment_id);
    }

    public function test_a_rejected_order_reports_the_failure(): void
    {
        $this->courier();
        $order = $this->order();

        Http::fake([
            'portal.packzy.com/api/v1/create_order' => Http::response([
                'status' => 422,
                'message' => 'The invoice has already been taken.',
            ], 422),
        ]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id]])
            ->assertOk()
            ->assertJson(['ok' => false, 'sent' => 0, 'failed' => 1]);

        $this->assertNull($order->fresh()->steadfast_consignment_id);
        $this->assertSame('packed', $order->fresh()->status);
    }

    public function test_bad_credentials_are_reported_clearly(): void
    {
        $this->courier();
        $order = $this->order();

        Http::fake(['*' => Http::response(['message' => 'Unauthenticated'], 401)]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/send', ['ids' => [$order->id]])
            ->assertOk()
            ->assertJson(['failed' => 1]);

        $this->assertNull($order->fresh()->steadfast_consignment_id);
    }

    /* ---------------- status + balance ---------------- */

    public function test_courier_status_can_be_refreshed(): void
    {
        $courier = $this->courier();
        $order = $this->order();
        $order->update([
            'steadfast_consignment_id' => 131822154,
            'steadfast_status' => 'in_review',
            'courier_id' => $courier->id,
        ]);

        Http::fake([
            'portal.packzy.com/api/v1/status_by_cid/131822154' => Http::response([
                'status' => 200, 'delivery_status' => 'delivered',
            ], 200),
        ]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/'.$order->order_number.'/refresh')
            ->assertOk()
            ->assertJson(['status' => 'delivered', 'label' => 'Delivered']);

        $this->assertSame('delivered', $order->fresh()->steadfast_status);
    }

    public function test_refresh_is_refused_for_an_unsent_order(): void
    {
        $this->courier();
        $order = $this->order();

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/'.$order->order_number.'/refresh')
            ->assertStatus(422);
    }

    public function test_balance_is_read_from_the_stored_base_url(): void
    {
        $courier = $this->courier(['base_url' => 'https://sandbox.packzy.com/api/v1']);

        Http::fake(['sandbox.packzy.com/api/v1/get_balance' => Http::response([
            'status' => 200, 'current_balance' => 4210,
        ], 200)]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/'.$courier->id.'/test')
            ->assertOk()
            ->assertJson(['ok' => true, 'balance' => 4210]);
    }

    public function test_connection_test_fails_without_credentials(): void
    {
        $courier = $this->courier(['api_key' => null]);

        $this->actingAs($this->admin)
            ->postJson('/admin/settings/courier/'.$courier->id.'/test')
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
    }

    /* ---------------- order list ---------------- */

    public function test_order_list_shows_the_consignment_column(): void
    {
        $courier = $this->courier();
        $order = $this->order();
        $order->update([
            'steadfast_consignment_id' => 131822154,
            'steadfast_status' => 'in_review',
            'courier_id' => $courier->id,
        ]);

        $row = $this->actingAs($this->admin)
            ->getJson('/admin/orders/data')
            ->assertOk()
            ->json('data.0');

        $this->assertStringContainsString('131822154', $row['courier']);
        $this->assertStringContainsString('courier-chip', $row['courier']);
    }

    public function test_order_list_marks_unsent_orders(): void
    {
        $this->order();

        $row = $this->actingAs($this->admin)
            ->getJson('/admin/orders/data')
            ->assertOk()
            ->json('data.0');

        $this->assertStringContainsString('Not sent', $row['courier']);
    }

    public function test_order_detail_includes_courier_details(): void
    {
        $courier = $this->courier();
        $order = $this->order();
        $order->update([
            'steadfast_consignment_id' => 131822154,
            'steadfast_tracking_code' => '7DB724A65D4',
            'steadfast_status' => 'pending',
            'steadfast_sent_at' => now(),
            'courier_id' => $courier->id,
        ]);

        $this->actingAs($this->admin)
            ->getJson('/admin/orders/'.$order->order_number)
            ->assertOk()
            ->assertJson([
                'courier' => [
                    'sent' => true,
                    'consignment_id' => 131822154,
                    'tracking_code' => '7DB724A65D4',
                    'status_label' => 'In transit',
                ],
            ]);
    }

    public function test_guests_cannot_reach_the_courier_module(): void
    {
        $this->get('/admin/settings/courier')->assertRedirect('/admin/login');
        $this->postJson('/admin/settings/courier/send', ['ids' => [1]])->assertRedirect('/admin/login');
    }
}
