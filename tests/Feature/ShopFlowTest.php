<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_checkout_redirects_to_login_and_registration_returns_to_checkout(): void
    {
        $this->get('/checkout')->assertRedirect('/login');

        $this->from('/checkout')->post('/register', [
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Bangunan No. 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/checkout');
    }

    public function test_customer_can_register_add_product_and_create_order(): void
    {
        $category = Category::create([
            'name' => 'Semen',
            'slug' => 'semen',
            'is_active' => true,
        ]);
        $product = Product::create([
            'name' => 'Semen Portland',
            'slug' => 'semen-portland-'.Str::random(5),
            'category_id' => $category->id,
            'is_active' => true,
            'stock' => 5,
            'price' => 25000,
            'unit' => 'sak',
        ]);

        $this->post('/register', [
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Bangunan No. 1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@example.com',
            'role' => 'customer',
        ]);

        $this->post(route('shop.cart.add', $product), ['quantity' => 1])->assertSessionHas('success');
        $this->post(route('shop.cart.add', $product), ['quantity' => 5])->assertSessionHas('error');

        $this->post('/checkout', [
            'customer_phone' => '08123456789',
            'customer_address' => 'Jl. Bangunan No. 1',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Bangunan No. 1',
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => User::where('email', 'pelanggan@example.com')->value('id'),
            'customer_name' => 'Pelanggan Test',
            'status' => 'menunggu',
            'total_amount' => 25000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 1,
            'subtotal' => 25000,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 4,
        ]);
    }
}
