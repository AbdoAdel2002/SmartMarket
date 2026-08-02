<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\CouponUserUse;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class Phase5CouponTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_coupon_applied_in_checkout()
    {
        // Setup: branch, user, product and inventory
        $branch = Branch::factory()->create(['name' => 'Branch X']);
        $user = User::factory()->create(['role' => 'user', 'branch_id' => $branch->id]);
        $product = Product::factory()->create([
            'branch_id' => $branch->id,
            'name' => 'CouponProduct',
            'price' => 100,
            'stock_quantity' => 5,
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $product->id, 'branch_id' => $branch->id, 'quantity' => 5, 'low_stock_threshold' => 2]);

        // Create a global coupon with 10% discount
        $coupon = Coupon::create([
            'code' => 'GLOBAL10',
            'type' => 'percent',
            'value' => 10,
            'min_order_amount' => 0,
            'max_uses' => 5,
            'used_count' => 0,
            'is_active' => true,
            'expires_at' => null,
            'branch_id' => null,
            'starts_at' => now(),
            'ends_at' => null,
            'per_user_limit' => 10,
            'flash_sale' => false,
            'flash_type' => null,
            'flash_value' => null,
            'max_discount' => null,
        ]);

        // Build cart for user
        $this->be($user);
        $cart = Cart::create(['user_id' => $user->id, 'branch_id' => $branch->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 1, 'price' => $product->price]);

        // Checkout data
        $data = [
            'shipping_full_name' => 'Test User',
            'shipping_address_line_1' => '1 Main',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => '10001',
            'shipping_country' => 'US',
            'billing_same_as_shipping' => true,
            'payment_method' => 'cod',
            'coupon_code' => $coupon->code,
        ];

        $service = app(CheckoutService::class);
        // set current branch in session for checkout
        Session::start();
        session(['current_branch_id' => $branch->id]);
        $order = $service->placeOrder($data, $user);

        $this->assertInstanceOf(Order::class, $order);
        $this->assertEquals($branch->id, $order->branch_id);
        $this->assertEquals(122.0, $order->total_amount); // 100 subtotal + 18 shipping + 14 tax - 10 discount
        $this->assertEquals(10.0, $order->discount_amount);
        // Ensure coupon usage tracked both globally and per user
        $this->assertTrue(Coupon::whereCode($coupon->code)->exists());
        $this->assertGreaterThanOrEqual(1, CouponUserUse::where('coupon_id', $coupon->id)->where('user_id', $user->id)->sum('uses'));
    }
}
