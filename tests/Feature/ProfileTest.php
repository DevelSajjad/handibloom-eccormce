<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function customer(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'password' => Hash::make('password123'),
        ], $overrides));
    }

    protected function order(string $email, string $number = 'HB00000001'): Order
    {
        return Order::create([
            'order_number' => $number,
            'name' => 'Rhea Menon',
            'email' => $email,
            'phone' => '01712345678',
            'address' => 'House 6, Road 2, Dhanmondi, Dhaka',
            'shipping_method' => 'standard',
            'payment_method' => 'none',
            'subtotal' => 500,
            'discount' => 0,
            'delivery' => 60,
            'cod_fee' => 0,
            'total' => 560,
            'status' => 'placed',
            'placed_at' => now(),
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/account/profile')->assertRedirect('/login');
        $this->put('/account/profile', [])->assertRedirect('/login');
    }

    public function test_the_profile_page_shows_the_current_details(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->get('/account/profile')
            ->assertOk()
            ->assertSee('Profile')
            ->assertSee('The basics')
            ->assertSee('Password')
            ->assertSee('Rhea Menon')
            ->assertSee('rhea@example.com')
            ->assertSee('01712345678')
            ->assertSee('Save changes');
    }

    public function test_the_account_page_offers_a_profile_link_beside_sign_out(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->get('/account')
            ->assertOk()
            ->assertSee('acct-head-actions', false)
            ->assertSee(route('account.profile'), false)
            ->assertSee('Profile')
            ->assertSee('Sign out');
    }

    public function test_details_can_be_updated(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea A. Menon',
            'email' => 'rhea.new@example.com',
            'phone' => '01812345678',
        ])->assertRedirect(route('account.profile'))
            ->assertSessionHas('profile_saved', true);

        $user->refresh();
        $this->assertSame('Rhea A. Menon', $user->name);
        $this->assertSame('rhea.new@example.com', $user->email);
        $this->assertSame('01812345678', $user->phone);
    }

    public function test_changing_the_email_carries_the_order_history_over(): void
    {
        $user = $this->customer();
        $order = $this->order('rhea@example.com');

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea.new@example.com',
            'phone' => '01712345678',
        ])->assertRedirect();

        $this->assertSame('rhea.new@example.com', $order->fresh()->email);
        $this->assertSame(1, $user->fresh()->orders()->count());
    }

    public function test_an_email_already_in_use_is_rejected(): void
    {
        $user = $this->customer();
        $this->customer(['name' => 'Someone Else', 'email' => 'taken@example.com']);

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'taken@example.com',
            'phone' => '01712345678',
        ])->assertSessionHasErrors('email');

        $this->assertSame('rhea@example.com', $user->fresh()->email);
    }

    public function test_keeping_the_same_email_is_fine(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
        ])->assertRedirect()->assertSessionHasNoErrors();
    }

    public function test_phone_must_be_a_bangladeshi_mobile(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '9876543210',
        ])->assertSessionHasErrors('phone');
    }

    public function test_phone_is_optional(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertNull($user->fresh()->phone);
    }

    public function test_changing_the_password_requires_the_current_one(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
    }

    public function test_the_password_can_be_changed(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'current_password' => 'password123',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('newpassword1', $user->fresh()->password));
    }

    public function test_the_new_password_must_be_confirmed(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'current_password' => 'password123',
            'password' => 'newpassword1',
            'password_confirmation' => 'something-else',
        ])->assertSessionHasErrors('password');
    }

    /* ---------------- address ---------------- */

    public function test_the_address_can_be_saved(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'address' => 'House 24, Road 11, Banani',
            'city' => 'Dhaka',
            'postcode' => '1213',
        ])->assertRedirect(route('account.profile'))->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('House 24, Road 11, Banani', $user->address);
        $this->assertSame('Dhaka', $user->city);
        $this->assertSame('1213', $user->postcode);
        $this->assertSame('House 24, Road 11, Banani, Dhaka, 1213', $user->addressLine());
        $this->assertTrue($user->hasAddress());
    }

    public function test_the_address_is_optional(): void
    {
        $user = $this->customer(['address' => 'Old address', 'city' => 'Dhaka']);

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '',
            'address' => '',
            'city' => '',
            'postcode' => '',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertNull($user->address);
        $this->assertNull($user->addressLine());
        $this->assertFalse($user->hasAddress());
    }

    public function test_the_postcode_must_be_four_digits(): void
    {
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'postcode' => '12345',
        ])->assertSessionHasErrors('postcode');
    }

    public function test_the_profile_page_renders_the_address_fields(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->get('/account/profile')
            ->assertOk()
            ->assertSee('Delivery address')
            ->assertSee('Street address')
            ->assertSee('Postcode')
            ->assertSee('name="address"', false)
            ->assertSee('name="city"', false)
            ->assertSee('name="postcode"', false);
    }

    /* ---------------- profile photo ---------------- */

    public function test_a_photo_can_be_uploaded(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'phone' => '01712345678',
            'avatar' => UploadedFile::fake()->image('me.jpg', 600, 600),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);
        $this->assertStringStartsWith('/storage/avatars/', $user->avatarUrl());
    }

    public function test_replacing_the_photo_removes_the_previous_file(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'avatar' => UploadedFile::fake()->image('first.jpg', 600, 600),
        ]);
        $first = $user->fresh()->avatar;
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'avatar' => UploadedFile::fake()->image('second.jpg', 600, 600),
        ]);

        $second = $user->fresh()->avatar;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);
    }

    public function test_the_photo_can_be_removed(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'avatar' => UploadedFile::fake()->image('me.jpg', 600, 600),
        ]);
        $path = $user->fresh()->avatar;
        Storage::disk('public')->assertExists($path);

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'remove_avatar' => '1',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertNull($user->fresh()->avatar);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_a_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'avatar' => UploadedFile::fake()->create('notes.pdf', 40, 'application/pdf'),
        ])->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar);
    }

    public function test_an_oversized_photo_is_rejected(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'avatar' => UploadedFile::fake()->image('big.jpg', 900, 900)->size(3000),
        ])->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar);
    }

    public function test_the_profile_page_renders_the_photo_control(): void
    {
        $user = $this->customer();

        $this->actingAs($user)
            ->get('/account/profile')
            ->assertOk()
            ->assertSee('Profile photo')
            ->assertSee('Upload photo')
            ->assertSee('multipart/form-data', false)
            ->assertSee('square 1:1', false);
    }

    public function test_saving_other_fields_does_not_disturb_the_photo(): void
    {
        Storage::fake('public');
        $user = $this->customer();

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea Menon',
            'email' => 'rhea@example.com',
            'avatar' => UploadedFile::fake()->image('keep.jpg', 600, 600),
        ]);
        $path = $user->fresh()->avatar;

        $this->actingAs($user)->put('/account/profile', [
            'name' => 'Rhea A. Menon',
            'email' => 'rhea@example.com',
            'address' => 'New place',
        ])->assertRedirect();

        $this->assertSame($path, $user->fresh()->avatar);
        Storage::disk('public')->assertExists($path);
    }

    public function test_checkout_is_prefilled_from_the_profile(): void
    {
        $category = \App\Models\Category::create(['name' => 'Cat', 'slug' => 'cat', 'art' => 'art-earrings', 'position' => 0]);
        $maker = \App\Models\Maker::create(['name' => 'M', 'slug' => 'm', 'initials' => 'M', 'city' => 'Dhaka', 'since' => 2020, 'note' => 'n']);
        $product = \App\Models\Product::create([
            'name' => 'Piece', 'slug' => 'piece', 'category_id' => $category->id, 'maker_id' => $maker->id,
            'price' => 500, 'blurb' => 'b', 'description' => 'd', 'stock' => 5,
            'colors' => [['name' => 'Blush', 'tint' => '#F9E3E1', 'art' => 'art-earrings']],
            'sizes' => [['name' => 'Standard', 'dim' => '3 cm']],
            'materials' => [], 'art' => 'art-earrings', 'tint' => '#F9E3E1',
        ]);
        \App\Models\DeliveryMethod::create(['name' => 'Standard', 'slug' => 'standard', 'fee' => 60, 'free_threshold' => 999, 'is_active' => true, 'position' => 1]);

        $user = $this->customer([
            'name' => 'Rhea Menon',
            'phone' => '01712345678',
            'address' => 'House 24, Road 11, Banani',
            'city' => 'Dhaka',
            'postcode' => '1213',
        ]);

        $this->actingAs($user)->post('/cart', ['product_id' => $product->id, 'variant' => 'Blush', 'qty' => 1]);

        $this->actingAs($user)
            ->get('/checkout')
            ->assertOk()
            ->assertSee('01712345678')
            ->assertSee('House 24, Road 11, Banani, Dhaka, 1213');
    }
}
