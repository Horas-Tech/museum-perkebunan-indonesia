<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::create([
            'full_name' => 'Owner User',
            'username' => 'owner',
            'password' => 'password123',
            'role' => 'owner',
        ]);

        User::create([
            'full_name' => 'Admin User',
            'username' => 'admin',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        User::create([
            'full_name' => 'Staff User',
            'username' => 'staff',
            'password' => 'password123',
            'role' => 'staff',
        ]);
    }

    public function test_staff_cannot_access_accounts_page(): void
    {
        $staff = User::where('username', 'staff')->first();
        $response = $this->actingAs($staff)->get('/admin/akun');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_accounts_page(): void
    {
        $admin = User::where('username', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/akun');
        $response->assertStatus(200);
    }

    public function test_owner_can_access_accounts_page(): void
    {
        $owner = User::where('username', 'owner')->first();
        $response = $this->actingAs($owner)->get('/admin/akun');
        $response->assertStatus(200);
    }

    public function test_admin_cannot_see_owner_accounts(): void
    {
        $admin = User::where('username', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/akun');
        $response->assertDontSee('Owner User');
    }

    public function test_staff_can_access_dashboard(): void
    {
        $staff = User::where('username', 'staff')->first();
        $response = $this->actingAs($staff)->get('/admin');
        $response->assertStatus(200);
    }

    public function test_staff_can_access_collections(): void
    {
        $staff = User::where('username', 'staff')->first();
        $response = $this->actingAs($staff)->get('/admin/koleksi');
        $response->assertStatus(200);
    }
}
