<?php

namespace Tests\Feature;

use App\Models\HomePromo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminCustomersAndHomePromosTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('Super Admin', 'web');
        $this->admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@crm.test',
            'password' => Hash::make('password'),
        ]);
        $this->admin->assignRole('Super Admin');
    }

    protected function customer(string $email = 'buyer@shop.test', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Buyer One',
            'email' => $email,
            'phone' => '01712345678',
            'status' => 'active',
            'password' => Hash::make('password'),
        ], $overrides));
    }

    /* ================= Customers ================= */

    public function test_customers_page_lists_only_storefront_accounts(): void
    {
        $this->customer();

        $r = $this->actingAs($this->admin)->getJson('/admin/customers/data')->assertOk();

        $this->assertSame(1, $r->json('recordsTotal'));
        $this->assertSame('buyer@shop.test', $r->json('data.0.email'));
    }

    public function test_it_creates_a_customer(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/customers', [
            'name' => 'New Buyer',
            'email' => 'new@shop.test',
            'phone' => '01812345678',
            'status' => 'vip',
            'password' => 'password123',
        ])->assertOk();

        $u = User::where('email', 'new@shop.test')->firstOrFail();
        $this->assertSame('New Buyer', $u->name);
        $this->assertSame('vip', $u->status);
        $this->assertSame('01812345678', $u->phone);
    }

    public function test_it_updates_a_customer_and_rejects_a_bad_phone(): void
    {
        $u = $this->customer();

        $this->actingAs($this->admin)->putJson('/admin/customers/'.$u->id, [
            'name' => 'Renamed', 'email' => 'buyer@shop.test',
            'phone' => '01912345678', 'status' => 'blocked',
        ])->assertOk();

        $this->assertSame('Renamed', $u->fresh()->name);
        $this->assertSame('blocked', $u->fresh()->status);

        $this->actingAs($this->admin)->putJson('/admin/customers/'.$u->id, [
            'name' => 'X', 'email' => 'buyer@shop.test',
            'phone' => '9876543210', 'status' => 'active',
        ])->assertStatus(422)->assertJsonValidationErrors('phone');
    }

    public function test_status_change_and_bulk_operations(): void
    {
        $a = $this->customer('a@shop.test');
        $b = $this->customer('b@shop.test');

        $this->actingAs($this->admin)
            ->patchJson('/admin/customers/'.$a->id.'/status', ['status' => 'vip'])
            ->assertOk()
            ->assertJson(['status' => 'vip']);

        $this->assertSame('vip', $a->fresh()->status);

        $this->actingAs($this->admin)
            ->postJson('/admin/customers/bulk-status', ['ids' => [$a->id, $b->id], 'status' => 'blocked'])
            ->assertOk();

        $this->assertSame('blocked', $a->fresh()->status);
        $this->assertSame('blocked', $b->fresh()->status);

        $this->actingAs($this->admin)
            ->postJson('/admin/customers/bulk-destroy', ['ids' => [$a->id, $b->id]])
            ->assertOk();

        $this->assertSame(0, User::whereIn('id', [$a->id, $b->id])->count());
    }

    public function test_customer_delete_never_touches_admin_accounts(): void
    {
        $customer = $this->customer();

        $this->actingAs($this->admin)->deleteJson('/admin/customers/'.$customer->id)->assertOk();
        $this->assertNull(User::find($customer->id));

        // the bulk endpoint is scoped to customers only
        $this->actingAs($this->admin)
            ->postJson('/admin/customers/bulk-destroy', ['ids' => [$this->admin->id]])
            ->assertOk();

        $this->assertNotNull(User::find($this->admin->id));
    }

    public function test_customer_cell_shows_a_copyable_phone(): void
    {
        $this->customer();

        $cell = $this->actingAs($this->admin)
            ->getJson('/admin/customers/data')
            ->json('data.0.customer');

        $this->assertStringContainsString('01712 345678', $cell);
        $this->assertStringContainsString('data-copy="01712345678"', $cell);
    }

    /* ================= Home Décor ================= */

    public function test_home_promo_crud(): void
    {
        $this->actingAs($this->admin)->postJson('/admin/home-promos', [
            'title_top' => 'Cozy Corner',
            'title_accent' => 'Warm Light',
            'art' => 'art-candle',
            'is_active' => true,
            'position' => 1,
        ])->assertOk();

        $promo = HomePromo::where('title_top', 'Cozy Corner')->firstOrFail();
        $this->assertTrue($promo->is_active);

        $this->actingAs($this->admin)->putJson('/admin/home-promos/'.$promo->id, [
            'title_top' => 'Renamed',
            'art' => 'art-mandala',
            'is_active' => false,
            'position' => 3,
        ])->assertOk();

        $promo->refresh();
        $this->assertSame('Renamed', $promo->title_top);
        $this->assertSame('art-mandala', $promo->art);
        $this->assertFalse($promo->is_active);

        $this->actingAs($this->admin)->deleteJson('/admin/home-promos/'.$promo->id)->assertOk();
        $this->assertNull(HomePromo::find($promo->id));
    }

    public function test_home_promo_bulk_status_and_delete(): void
    {
        $a = HomePromo::create(['title_top' => 'A', 'art' => 'art-candle', 'is_active' => true, 'position' => 0]);
        $b = HomePromo::create(['title_top' => 'B', 'art' => 'art-candle', 'is_active' => true, 'position' => 1]);

        $this->actingAs($this->admin)
            ->postJson('/admin/home-promos/bulk-status', ['ids' => [$a->id, $b->id], 'is_active' => false])
            ->assertOk();

        $this->assertFalse($a->fresh()->is_active);
        $this->assertFalse($b->fresh()->is_active);

        $this->actingAs($this->admin)
            ->postJson('/admin/home-promos/bulk-destroy', ['ids' => [$a->id, $b->id]])
            ->assertOk();

        $this->assertSame(0, HomePromo::count());
    }

    public function test_home_page_uses_the_active_section(): void
    {
        HomePromo::create([
            'kicker' => 'Handmade candles',
            'title_top' => 'From the database',
            'title_accent' => 'Not the blade',
            'body' => 'Rendered from the admin section.',
            'button_label' => 'Shop decor',
            'art' => 'art-candle',
            'is_active' => true,
            'position' => 0,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('From the database')
            ->assertSee('Not the blade')
            ->assertSee('Rendered from the admin section.');
    }

    public function test_home_page_falls_back_when_no_section_exists(): void
    {
        HomePromo::query()->delete();

        $this->get('/')
            ->assertOk()
            ->assertSee('Little Details')
            ->assertSee('Big Happiness');
    }

    public function test_a_hidden_section_is_not_shown(): void
    {
        HomePromo::create([
            'title_top' => 'Hidden Copy',
            'art' => 'art-candle',
            'is_active' => false,
            'position' => 0,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Hidden Copy')
            ->assertSee('Little Details');
    }

    public function test_guests_cannot_reach_either_module(): void
    {
        $this->get('/admin/customers')->assertRedirect('/admin/login');
        $this->get('/admin/home-promos')->assertRedirect('/admin/login');
    }
}
