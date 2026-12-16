<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_update_profile_and_password(): void
    {
        $user = User::create([
            'name' => 'Nama Lama', 'email' => 'lama@example.com', 'phone' => '0800',
            'address' => 'Alamat Lama', 'password' => Hash::make('password123'), 'role' => 'customer',
        ]);

        $this->actingAs($user)->put('/login/profile', [
            'name' => 'Nama Baru', 'email' => 'baru@example.com', 'phone' => '08123456789',
            'address' => 'Alamat Baru', 'password' => 'password456', 'password_confirmation' => 'password456',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nama Baru', 'email' => 'baru@example.com', 'address' => 'Alamat Baru']);
        $this->assertTrue(Hash::check('password456', $user->fresh()->password));
    }

    public function test_order_page_shows_status_notification_count_and_marks_updates_as_seen(): void
    {
        $user = User::create([
            'name' => 'Pelanggan', 'email' => 'pelanggan@example.com', 'phone' => '0800',
            'address' => 'Alamat', 'password' => Hash::make('password123'), 'role' => 'customer',
        ]);
        $order = Order::create([
            'user_id' => $user->id, 'order_number' => 'UB2-TEST', 'customer_name' => $user->name,
            'customer_phone' => $user->phone, 'customer_address' => $user->address, 'status' => 'diproses',
            'status_changed_at' => now(), 'total_amount' => 10000,
        ]);
        $order->items()->create(['product_name' => 'Batu Bata', 'price' => 1000, 'quantity' => 10, 'subtotal' => 10000]);

        $this->actingAs($user)->get('/')->assertOk()->assertSee('>1<', false);
        $this->get('/orders')->assertOk()->assertSee('Batu Bata')->assertSee('Notifikasi baru');
        $this->assertNotNull($order->fresh()->status_seen_at);
    }

    public function test_admin_dashboard_shows_pending_order_notification_count(): void
    {
        Order::create([
            'order_number' => 'UB2-ADMIN-1', 'customer_name' => 'Pelanggan', 'customer_phone' => '0800',
            'customer_address' => 'Alamat', 'total_amount' => 10000,
        ]);
        Order::create([
            'order_number' => 'UB2-ADMIN-2', 'customer_name' => 'Pelanggan', 'customer_phone' => '0800',
            'customer_address' => 'Alamat', 'total_amount' => 10000,
        ]);

        $this->withSession(['admin_logged_in' => true])->get('/admin/dashboard')->assertOk()->assertSee('Pesanan 2');
    }
}
