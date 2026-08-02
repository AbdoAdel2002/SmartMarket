<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiBranchIsolationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function manager_sees_only_own_branch_products()
    {
        $branchA = Branch::factory()->create(['name' => 'Branch A']);
        $branchB = Branch::factory()->create(['name' => 'Branch B']);

        $manager = User::factory()->create(['role' => 'manager', 'branch_id' => $branchA->id]);

        $productA = Product::factory()->create(['branch_id' => $branchA->id, 'name' => 'Product Alpha']);
        $productB = Product::factory()->create(['branch_id' => $branchB->id, 'name' => 'Product Beta']);

        $response = $this->actingAs($manager)->get('/test/branch/products');
        $response->assertStatus(200);

        $data = $response->json();
        $ids = array_column($data, 'id');

        $this->assertContains($productA->id, $ids);
        $this->assertNotContains($productB->id, $ids);
    }

    /** @test */
    public function admin_sees_all_branch_products()
    {
        $branchA = Branch::factory()->create(['name' => 'Branch A']);
        $branchB = Branch::factory()->create(['name' => 'Branch B']);

        $admin = User::factory()->create(['role' => 'admin']);

        $productA = Product::factory()->create(['branch_id' => $branchA->id, 'name' => 'Product Alpha']);
        $productB = Product::factory()->create(['branch_id' => $branchB->id, 'name' => 'Product Beta']);

        $response = $this->actingAs($admin)->get('/test/branch/products');
        $response->assertStatus(200);

        $data = $response->json();
        $ids = array_column($data, 'id');

        $this->assertContains($productA->id, $ids);
        $this->assertContains($productB->id, $ids);
    }
}
