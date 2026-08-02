<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase7ProductImportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_see_import_page()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/products/import');
        $response->assertStatus(200);
    }

    /** @test */
    public function non_admin_cannot_access_import_page()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $user = User::create(['name' => 'User', 'email' => 'user-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'user', 'branch_id' => $branch->id]);
        $this->actingAs($user);
        $response = $this->get('/legacy-admin/products/import');
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_import_valid_product_csv()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $importer = User::create(['name' => 'Admin', 'email' => 'importer-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($importer);

        $csv = "name,sku,price,branch_id,description,category_id,stock,status\n".
               'Widget A,WIDGET-A,9.99,'.$branch->id.",A widget, ,5,active\n".
               'Widget B,WIDGET-B,19.99,'.$branch->id.",Another widget, ,3,active\n";
        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);

        $response = $this->post('/legacy-admin/products/import', ['file' => $file]);
        $response->assertStatus(200);

        $p = Product::where('sku', 'WIDGET-A')->first();
        $this->assertNotNull($p);
        $this->assertEquals('Widget A', $p->name);
        $this->assertEquals(9.99, (float) $p->price);
        $inv = Inventory::where(['product_id' => $p->id, 'branch_id' => $branch->id])->first();
        $this->assertNotNull($inv);
        $this->assertEquals(5, $inv->quantity);
    }

    /** @test */
    public function admin_can_upsert_by_sku()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $importer = User::create(['name' => 'Admin', 'email' => 'upsert-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        // Pre-existing product with same SKU
        $existing = Product::create(['name' => 'Old', 'sku' => 'WIDGET-UP', 'price' => 5.0, 'branch_id' => $branch->id, 'stock_quantity' => 2, 'status' => 'active', 'description' => 'Old product description', 'user_id' => $importer->id]);
        Inventory::create(['product_id' => $existing->id, 'branch_id' => $branch->id, 'quantity' => 2]);

        $this->actingAs($importer);
        $csv = "name,sku,price,branch_id,description,category_id,stock,status\n".
               'Widget Upd,WIDGET-UP,12.5,'.$branch->id.",Updated, ,7,active\n";
        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);
        $response = $this->post('/legacy-admin/products/import', ['file' => $file]);
        $response->assertStatus(200);

        $updated = Product::where('sku', 'WIDGET-UP')->first();
        $this->assertNotNull($updated);
        $this->assertEquals('Widget Upd', $updated->name);
        $this->assertEquals(12.5, (float) $updated->price);
        $inv = Inventory::where(['product_id' => $updated->id, 'branch_id' => $branch->id])->first();
        $this->assertNotNull($inv);
        $this->assertEquals(7, $inv->quantity);
    }

    /** @test */
    public function invalid_rows_are_reported()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'errors-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);

        $csv = "name,sku,price,branch_id\n".
               'Valid,VALID-1,9.99,'.$branch->id."\n".
               "Bad,_,abc,999999999\n"; // invalid price and branch
        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);
        $response = $this->post('/legacy-admin/products/import', ['file' => $file]);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertIsArray($data['errors']);
    }

    /** @test */
    public function existing_order_export_still_works()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'exportadmin-'.uniqid().'@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/orders/export-csv');
        $response->assertStatus(200);
    }
}
