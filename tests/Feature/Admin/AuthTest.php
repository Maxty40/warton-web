<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login_for_protected_routes(): void
    {
        $protectedUrls = [
            '/admin',
            route('admin.dashboard'),
            route('admin.menus.index'),
            route('admin.ingredients.index'),
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }

    public function test_guest_can_view_login_page(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertViewIs('admin.auth.login');
    }

    public function test_authenticated_user_visiting_login_page_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_authenticated_user_visiting_admin_root_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_login_with_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Bu Yuniko',
            'username' => 'buyuniko',
            'email' => 'admin@warton.test',
            'password' => 'rahasia123',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'username' => 'admin@warton.test',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', 'Selamat datang kembali, Bu Yuniko!');

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'name' => 'Bu Yuniko',
            'username' => 'buyuniko',
            'email' => 'admin@warton.test',
            'password' => 'rahasia123',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'username' => 'buyuniko',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_validates_required_fields(): void
    {
        $response = $this->post(route('admin.login.post'), [
            'username' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['username', 'password']);
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'username' => 'buyuniko',
            'email' => 'admin@warton.test',
            'password' => 'rahasia123',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'username' => 'buyuniko',
            'password' => 'salah-banget',
        ]);

        $response->assertSessionHasErrors([
            'username' => 'Email/username atau password tidak sesuai.',
        ]);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'throttle@warton.test',
            'password' => 'rahasia123',
        ]);

        $throttleKey = Str::transliterate(Str::lower('throttle@warton.test').'|127.0.0.1');
        RateLimiter::clear($throttleKey);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.post'), [
                'username' => 'throttle@warton.test',
                'password' => 'salah',
            ]);
        }

        $response = $this->post(route('admin.login.post'), [
            'username' => 'throttle@warton.test',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('username');
        $message = session('errors')->first('username');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $message);
    }

    public function test_admin_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('success', 'Anda berhasil keluar dari panel admin WartOn.');

        $this->assertGuest();
    }
}