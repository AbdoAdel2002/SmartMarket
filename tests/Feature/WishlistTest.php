<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Branch $branch;

    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'wishlist-user-'.uniqid().'@example.com',
            'password' => bcrypt('secret'),
            'role' => 'user',
            'branch_id' => $this->branch->id,
        ]);
        $this->product = Product::create([
            'name' => 'Wishlist Product',
            'sku' => 'WISH-'.uniqid(),
            'price' => 25.00,
            'branch_id' => $this->branch->id,
            'stock_quantity' => 10,
            'is_active' => true,
            'status' => 'available',
            'user_id' => $this->user->id,
            'description' => 'Test product',
        ]);
    }

    /** @test */
    public function user_can_add_product_to_wishlist()
    {
        $this->actingAs($this->user);

        $response = $this->post('/account/wishlist/toggle', [
            'product_id' => $this->product->id,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
        ]);
    }

    /** @test */
    public function user_can_remove_product_from_wishlist()
    {
        $this->actingAs($this->user);

        Wishlist::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
        ]);

        $response = $this->post('/account/wishlist/toggle', [
            'product_id' => $this->product->id,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
        ]);
    }

    /** @test */
    public function user_can_view_their_wishlist()
    {
        Wishlist::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
        ]);

        $this->actingAs($this->user);

        $response = $this->get('/account/wishlist');

        $response->assertStatus(200);
        $response->assertSee('Wishlist Product');
    }

    /** @test */
    public function guest_cannot_access_wishlist()
    {
        $response = $this->get('/account/wishlist');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function user_can_only_see_the_own_wishlist()
    {
        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other-'.uniqid().'@example.com',
            'password' => bcrypt('secret'),
            'role' => 'user',
            'branch_id' => $this->branch->id,
        ]);

        Wishlist::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
        ]);

        $this->actingAs($otherUser);

        $response = $this->get('/account/wishlist');

        $response->assertStatus(200);
        $response->assertDontSee('Wishlist Product');
    }

    /** @test */
    public function user_cannot_add_nonexistent_product_to_wishlist()
    {
        $this->actingAs($this->user);

        $response = $this->post('/account/wishlist/toggle', [
            'product_id' => 99999,
        ]);

        $response->assertStatus(302);
    }
}
