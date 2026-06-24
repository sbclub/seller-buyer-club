<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_log_in_and_access_protected_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', ['email' => 'admin@sbc.com', 'password' => 'Admin@123456'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/categories')->assertOk();
    }

    public function test_seeders_are_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 6);
        $this->assertDatabaseCount('roles', 2);
        $this->assertDatabaseCount('permissions', 37);
    }
}
