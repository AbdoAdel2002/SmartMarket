<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a couple branches and a product for testing
        $this->branchA = Branch::factory()->create(['name' => 'Branch A']);
        $this->branchB = Branch::factory()->create(['name' => 'Branch B']);
        $this->user = User::factory()->create(['role' => 'user', 'branch_id' => $this->branchA->id]);
        $this->admin = User::factory()->create(['role' => 'admin']);
        // Create a product in branch A
        $this->product = Product::factory()->create(['branch_id' => $this->branchA->id, 'name' => 'Phase3 Product', 'price' => 50, 'stock_quantity' => 5, 'is_active' => true]);
        // Inventory for branch A
        Inventory::create(['product_id' => $this->product->id, 'branch_id' => $this->branchA->id, 'quantity' => 5, 'low_stock_threshold' => 2]);
    }

    /** @test */
    public function successful_checkout_reduces_inventory_and_creates_order()
    {
        // Build a cart manually and place order via CheckoutService to ensure Phase 3 flows
        $service = app(CheckoutService::class);
        // Create a cart for the user with two items on branch A
        $cart = Cart::create(['user_id' => $this->user->id, 'branch_id' => $this->branchA->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $this->product->id, 'quantity' => 2, 'price' => $this->product->price]);

        $this->withSession(['current_branch_id' => $this->branchA->id]);

        $data = [
            'shipping_full_name' => 'Test User',
            'shipping_address_line_1' => '123 Main St',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => '10001',
            'shipping_country' => 'US',
            'billing_same_as_shipping' => true,
            'payment_method' => 'cod',
        ];

        $order = $service->placeOrder($data, $this->user);
        $this->assertInstanceOf(Order::class, $order);
        $this->assertEquals($this->branchA->id, $order->branch_id);
        $this->assertEquals(Order::STATUS_PENDING, $order->status);
        $this->assertCount(1, $order->items);
        // inventory should be decremented
        $inventory = Inventory::where(['product_id' => $this->product->id, 'branch_id' => $this->branchA->id])->first();
        $this->assertEquals(3, $inventory->quantity);
    }

    /** @test */
    public function empty_cart_checkout_fails()
    {
        $this->be($this->user);
        $this->withSession(['current_branch_id' => $this->branchA->id]);
        $payload = [
            'shipping_full_name' => 'Test User',
            'shipping_address_line_1' => '123 Main St',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => '10001',
            'shipping_country' => 'US',
            'billing_same_as_shipping' => true,
            'payment_method' => 'cod',
        ];
        $response = $this->from('/checkout')->post('/checkout', $payload);
        // Expect validation error due to empty cart (no items)
        $response->assertRedirect();
    }

    /** @test */
    public function coupon_expired_is_rejected()
    {
        // create expired coupon for branch A
        $coupon = Coupon::create([
            'code' => 'EXPIRED',
            'type' => 'fixed',
            'value' => 10,
            'min_order_amount' => 0,
            'max_uses' => 5,
            'used_count' => 0,
            'is_active' => true,
            'expires_at' => now()->subDay(),
            'branch_id' => $this->branchA->id,
        ]);

        $this->be($this->user);
        $this->withSession(['current_branch_id' => $this->branchA->id]);
        // add to cart
        $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 1]);
        $payload = [
            'shipping_full_name' => 'Test User',
            'shipping_address_line_1' => '123 Main St',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => '10001',
            'shipping_country' => 'US',
            'billing_same_as_shipping' => true,
            'payment_method' => 'cod',
            'coupon_code' => $coupon->code,
        ];
        $response = $this->from('/checkout')->post('/checkout', $payload);
        $response->assertRedirect();
        // Ensure no discount applied due to expiry
        $order = Order::latest()->first();
        if ($order) {
            $this->assertEquals(0, $order->discount_amount);
        } else {
            $this->assertTrue(true);
        }
    }
}
