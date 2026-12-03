<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_sign_in_and_sign_up(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Sign in');
        $this->get(route('register'))->assertOk()->assertSee('Create an account');
    }

    public function test_guest_is_sent_to_sign_in_from_account(): void
    {
        $this->get(route('account'))->assertRedirect(route('login'));
    }

    public function test_user_can_create_an_account_and_land_on_account(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Meera Shah',
            'email' => 'meera@example.com',
            'password' => 'studio-pass',
            'password_confirmation' => 'studio-pass',
        ]);

        $response->assertRedirect(route('account'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'meera@example.com']);

        $this->get(route('account'))
            ->assertOk()
            ->assertSee('Hello, Meera')
            ->assertSee('meera@example.com');
    }

    public function test_user_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'name' => 'Anika Rao',
            'email' => 'anika@example.com',
        ]);

        $this->post(route('login'), [
            'email' => 'Anika@example.com',
            'password' => 'password',
        ])->assertRedirect(route('account'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'anika@example.com']);

        $this->post(route('login'), [
            'email' => 'anika@example.com',
            'password' => 'not-the-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_signed_in_user_is_kept_off_the_auth_forms(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('account'));

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('account'));
    }
}
