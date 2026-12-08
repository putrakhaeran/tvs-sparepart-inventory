<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
        $response->assertSee('Welcome');
        $response->assertSee('Login to System');
    }

    public function test_admin_can_login_with_valid_username_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response = $this->post(route('login.store'), [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('sparepart.index'));
    }

    public function test_admin_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'password' => 'password',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'admin',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
    }

    public function test_admin_cannot_login_with_unknown_username(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => 'tidak-ada',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('username');
    }

    public function test_login_requires_username_and_password(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => '',
            'password' => '',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['username', 'password']);
    }

    public function test_guest_is_redirected_to_login_when_accessing_protected_page(): void
    {
        $response = $this->get(route('sparepart.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_protected_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('sparepart.index'));

        $response->assertStatus(200);
        $response->assertSee($user->name);
        $response->assertSee('Logout');
    }

    public function test_authenticated_user_is_redirected_from_login_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
