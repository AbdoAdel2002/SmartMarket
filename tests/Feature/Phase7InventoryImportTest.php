<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase7InventoryImportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_see_inventory_import_page()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'invadmin@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/inventory/import');
        $response->assertStatus(200);
    }

    /** @test */
    public function non_admin_cannot_access_inventory_import_page()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $user = User::create(['name' => 'User', 'email' => 'user2@example.com', 'password' => bcrypt('secret'), 'role' => 'user', 'branch_id' => $branch->id]);
        $this->actingAs($user);
        $response = $this->get('/legacy-admin/inventory/import');
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_import_inventory_by_product_id()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'invpid@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $product = Product::create(['name' => 'Widget', 'sku' => 'WGT-1', 'price' => 10, 'branch_id' => $branch->id, 'stock_quantity' => 5, 'is_active' => true, 'status' => 'available', 'user_id' => $admin->id, 'description' => 'Test product description']);

        $csv = "product_id,branch_id,quantity\n".
               $product->id.','.$branch->id.",10\n";
        $file = UploadedFile::fake()->createWithContent('inventory.csv', $csv);
        $response = $this->post('/legacy-admin/inventory/import', ['file' => $file]);
        $response->assertStatus(200);
        $inv = Inventory::where(['product_id' => $product->id, 'branch_id' => $branch->id])->first();
        $this->assertNotNull($inv);
        $this->assertEquals(10, $inv->quantity);
    }

    /** @test */
    public function admin_can_import_inventory_by_sku()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'invsku@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $product = Product::create(['name' => 'Widget SKU', 'sku' => 'SKU-INV', 'price' => 15, 'branch_id' => $branch->id, 'stock_quantity' => 2, 'is_active' => true, 'status' => 'available', 'user_id' => $admin->id, 'description' => 'Test product description']);

        $csv = "sku,branch_id,quantity\n".
               'SKU-INV'.",{$branch->id},7\n";
        $file = UploadedFile::fake()->createWithContent('inventory.csv', $csv);
        $response = $this->post('/legacy-admin/inventory/import', ['file' => $file]);
        $response->assertStatus(200);
        $inv = Inventory::where(['product_id' => $product->id, 'branch_id' => $branch->id])->first();
        $this->assertNotNull($inv);
        $this->assertEquals(7, $inv->quantity);
    }

    /** @test */
    public function inventory_is_upserted_by_product_and_branch()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'upsertinv@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $product = Product::create(['name' => 'Upsert', 'sku' => 'UPS-1', 'price' => 9.99, 'branch_id' => $branch->id, 'stock_quantity' => 1, 'is_active' => true, 'status' => 'available', 'user_id' => $admin->id, 'description' => 'Test product description']);
        Inventory::updateOrCreate(['product_id' => $product->id, 'branch_id' => $branch->id], ['quantity' => 4]);

        $csv = "product_id,branch_id,quantity\n".
               $product->id.",{$branch->id},8\n";
        $file = UploadedFile::fake()->createWithContent('inventory.csv', $csv);
        $response = $this->post('/legacy-admin/inventory/import', ['file' => $file]);
        $response->assertStatus(200);
        $inv = Inventory::where(['product_id' => $product->id, 'branch_id' => $branch->id])->first();
        $this->assertNotNull($inv);
        $this->assertEquals(8, $inv->quantity);
    }

    /** @test */
    public function invalid_rows_are_reported()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'inverrors@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);

        $product = Product::create(['name' => 'Item', 'sku' => 'ITEM-1', 'price' => 5, 'branch_id' => $branch->id, 'stock_quantity' => 1, 'is_active' => true, 'status' => 'available', 'user_id' => $admin->id, 'description' => 'Test product description']);

        // invalid: bad branch and negative quantity
        $csv = "product_id,branch_id,quantity\n".
               $product->id.','.$branch->id.",3\n".
               ",999999, -5\n";
        $file = UploadedFile::fake()->createWithContent('inventory.csv', $csv);
        $response = $this->post('/legacy-admin/inventory/import', ['file' => $file]);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertIsArray($data['errors']);
    }

    /** @test */
    public function structurally_invalid_csv_is_rejected()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'invstruct@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);

        // Missing required columns
        $csv = "badheader1,badheader2\n".
               "data1,data2\n";
        $file = UploadedFile::fake()->createWithContent('inventory.csv', $csv);
        $response = $this->post('/legacy-admin/inventory/import', ['file' => $file]);
        $response->assertStatus(422);
    }

    /** @test */
    public function orders_export_still_works()
    {
        $branch = Branch::first() ?? Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'exportinv@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/orders/export-csv');
        $response->assertStatus(200);
    }
}
