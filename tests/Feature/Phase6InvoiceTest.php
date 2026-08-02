<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Phase6InvoiceTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function paid_order_invoice_access_various_roles()
    {
        $branch1 = Branch::factory()->create(['name' => 'Branch 1']);
        $branch2 = Branch::factory()->create(['name' => 'Branch 2']);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch1->id]);
        $manager1 = User::create(['name' => 'Manager1', 'email' => 'manager1-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'manager', 'branch_id' => $branch1->id]);
        $manager2 = User::create(['name' => 'Manager2', 'email' => 'manager2-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'manager', 'branch_id' => $branch2->id]);
        $user1 = User::create(['name' => 'User1', 'email' => 'user1-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'user', 'branch_id' => $branch1->id]);
        $user2 = User::create(['name' => 'User2', 'email' => 'user2-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'user', 'branch_id' => $branch2->id]);

        $product1 = Product::factory()->create(['branch_id' => $branch1->id, 'name' => 'Invoice P1', 'price' => 20, 'stock_quantity' => 5, 'is_active' => true]);
        $product2 = Product::factory()->create(['branch_id' => $branch2->id, 'name' => 'Invoice P2', 'price' => 30, 'stock_quantity' => 5, 'is_active' => true]);

        $order1 = Order::create([
            'order_number' => 'INV-1001',
            'user_id' => $user1->id,
            'branch_id' => $branch1->id,
            'status' => 'pending',
            'subtotal' => 20,
            'tax_amount' => 2.0,
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 22.0,
            'shipping_address_id' => null,
            'billing_address_id' => null,
            'payment_status' => 'paid',
            'payment_method' => 'cod',
            'notes' => null,
        ]);
        $order1->items()->create(['product_id' => $product1->id, 'product_name' => $product1->name, 'product_sku' => 'SKU1', 'quantity' => 1, 'price' => 20]);

        $order2 = Order::create([
            'order_number' => 'INV-1002',
            'user_id' => $user2->id,
            'branch_id' => $branch2->id,
            'status' => 'pending',
            'subtotal' => 30,
            'tax_amount' => 3.0,
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 33.0,
            'shipping_address_id' => null,
            'billing_address_id' => null,
            'payment_status' => 'paid',
            'payment_method' => 'cod',
            'notes' => null,
        ]);
        $order2->items()->create(['product_id' => $product2->id, 'product_name' => $product2->name, 'product_sku' => 'SKU2', 'quantity' => 1, 'price' => 30]);

        Sanctum::actingAs($user1);
        $response = $this->get('/orders/'.$order1->id.'/invoice');
        $response->assertStatus(200);

        $response = $this->get('/orders/'.$order2->id.'/invoice');
        $response->assertStatus(403);

        Sanctum::actingAs($manager1);
        $response = $this->get('/orders/'.$order1->id.'/invoice');
        $response->assertStatus(200);

        Sanctum::actingAs($admin);
        $response = $this->get('/orders/'.$order1->id.'/invoice');
        $response->assertStatus(200);

        $response = $this->get('/orders/'.$order2->id.'/invoice');
        $response->assertStatus(200);
    }
}