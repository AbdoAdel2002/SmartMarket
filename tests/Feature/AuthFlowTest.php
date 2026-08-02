<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_is_redirected_home(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'user',
        ]);
    }

    public function test_user_can_login_and_is_redirected_home(): void
    {
        User::query()->create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'existing@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_authenticated_user_can_add_items_to_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $product = Product::query()->create([
            'name' => 'Test Product',
            'description' => 'Product description',
            'status' => 'available',
            'admin_id' => $user->id,
            'user_id' => $user->id,
            'category_id' => $category->id,
            'price' => 49.99,
            'compare_at_price' => 69.99,
            'sku' => 'TEST-001',
            'stock_quantity' => 10,
            'is_active' => true,
            'rating' => 4.7,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('cart.add'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }
}
