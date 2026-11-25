<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UnifiedLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        config([
            'admin.email' => 'admin@example.com',
            'admin.password' => 'admin-password',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'admin-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_customer_login_redirects_to_marketplace(): void
    {
        $user = User::create([
            'name' => 'Pelanggan',
            'email' => 'pelanggan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('shop.catalog'));

        $this->assertAuthenticatedAs($user);
    }
}
