<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::create([
            'full_name' => 'Test Admin',
            'username' => 'testadmin',
            'password' => 'password123',
            'role' => 'owner',
        ]);
    }

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
    }

    public function test_login_with_valid_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'username' => 'testadmin',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_with_invalid_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'username' => 'testadmin',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHas('error');
        $response->assertSessionHas('_old_input', ['username' => 'testadmin']);
        $this->assertGuest();
    }

    public function test_login_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'username' => 'testadmin',
                'password' => 'wrong',
            ]);
        }

        $response = $this->post('/admin/login', [
            'username' => 'testadmin',
            'password' => 'wrong',
        ]);

        $response->assertSessionHas('error');
        $response->assertSessionHas('_old_input', ['username' => 'testadmin']);
        // Should contain throttle message
        $this->assertStringContainsString('Terlalu banyak', session('error'));
    }

    public function test_rejected_account_edit_only_flashes_safe_fields(): void
    {
        $owner = User::where('username', 'testadmin')->firstOrFail();
        $fields = ['full_name' => 'Nama Uji', 'username' => 'testadmin', 'role' => 'staff'];

        $this->actingAs($owner)->put(route('admin.accounts.update', $owner), $fields + [
            'password' => 'temporary-example1',
            'password_confirmation' => 'temporary-example1',
        ])->assertSessionHas('error')->assertSessionHas('_old_input', $fields);
    }

    public function test_authenticated_user_redirected_from_login(): void
    {
        $user = User::where('username', 'testadmin')->first();
        $response = $this->actingAs($user)->get('/admin/login');
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect(route('admin.login'));
    }

    public function test_logout_works(): void
    {
        $user = User::where('username', 'testadmin')->first();
        $response = $this->actingAs($user)->post('/admin/logout');

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
