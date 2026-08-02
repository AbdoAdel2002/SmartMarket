<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class Phase7CouponImportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_see_coupon_import_page()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'couponadmin@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/coupons/import');
        $response->assertStatus(200);
    }

    /** @test */
    public function non_admin_cannot_access_coupon_import_page()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $user = User::create(['name' => 'User', 'email' => 'user2@example.com', 'password' => bcrypt('secret'), 'role' => 'user', 'branch_id' => $branch->id]);
        $this->actingAs($user);
        $response = $this->get('/legacy-admin/coupons/import');
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_import_valid_fixed_coupon()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'importcoupon@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);

        $csv = "code,type,value,branch_id,is_active\n".
               'WELCOME,fixed,10,'.$branch->id.",true\n";
        $file = UploadedFile::fake()->createWithContent('coupons.csv', $csv);
        $response = $this->post('/legacy-admin/coupons/import', ['file' => $file]);
        $response->assertStatus(200);
        $coupon = Coupon::where('code', 'WELCOME')->first();
        $this->assertNotNull($coupon);
        $this->assertEquals('fixed', $coupon->type);
        $this->assertEquals(10.0, (float) $coupon->value);
        $this->assertEquals($branch->id, $coupon->branch_id);
        $this->assertTrue((bool) $coupon->is_active);
    }

    /** @test */
    public function admin_can_import_valid_percent_coupon()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'importpercent@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);

        $csv = "code,type,value,branch_id\n".
               'PERCENT10,percent,10,'.$branch->id."\n";
        $file = UploadedFile::fake()->createWithContent('coupons.csv', $csv);
        $response = $this->post('/legacy-admin/coupons/import', ['file' => $file]);
        $response->assertStatus(200);
        $coupon = Coupon::where('code', 'PERCENT10')->first();
        $this->assertNotNull($coupon);
        $this->assertEquals('percent', $coupon->type);
        $this->assertEquals(10.0, (float) $coupon->value);
        $this->assertEquals($branch->id, $coupon->branch_id);
    }

    /** @test */
    public function admin_can_import_global_coupon_with_empty_branch_id()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $csv = "code,type,value\nGLOBAL,fixed,5\n";
        $file = UploadedFile::fake()->createWithContent('coupons.csv', $csv);
        $response = $this->post('/legacy-admin/coupons/import', ['file' => $file]);
        $response->assertStatus(200);
        $coupon = Coupon::where('code', 'GLOBAL')->first();
        $this->assertNotNull($coupon);
        $this->assertNull($coupon->branch_id);
    }

    /** @test */
    public function coupon_is_upserted_by_code()
    {
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'upsertcoupon@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        // Pre-create
        Coupon::create(['code' => 'UP', 'type' => 'fixed', 'value' => 5, 'branch_id' => $branch->id]);

        $csv = "code,type,value,branch_id\nUP,fixed,7,".$branch->id."\n";
        $file = UploadedFile::fake()->createWithContent('coupons.csv', $csv);
        $response = $this->post('/legacy-admin/coupons/import', ['file' => $file]);
        $response->assertStatus(200);
        $coupon = Coupon::where('code', 'UP')->first();
        $this->assertNotNull($coupon);
        $this->assertEquals(7.0, (float) $coupon->value);
    }

    /** @test */
    public function invalid_rows_are_reported()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $csv = "code,type,value\nBAD,unknown,5\n";
        $file = UploadedFile::fake()->createWithContent('coupons.csv', $csv);
        $response = $this->post('/legacy-admin/coupons/import', ['file' => $file]);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertIsArray($data['errors']);
    }

    /** @test */
    public function structurally_invalid_csv_is_rejected()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $csv = "badheader1,badheader2\nvalue1,value2\n";
        $file = UploadedFile::fake()->createWithContent('coupons.csv', $csv);
        $response = $this->post('/legacy-admin/coupons/import', ['file' => $file]);
        $response->assertStatus(422);
    }

    /** @test */
    public function product_import_still_works()
    {
        // Reuse existing product import test scenario by calling the endpoint
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'importcouponproduct@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $csv = "name,sku,price,branch_id,description,category_id,stock,status\nWidgetCoupon,WC-1,9.99,".$branch->id.",Test, ,5,active\n";
        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);
        $response = $this->post('/legacy-admin/products/import', ['file' => $file]);
        $response->assertStatus(200);
    }

    /** @test */
    public function inventory_import_still_works()
    {
        // Ensure inventory import page remains accessible
        $branch = Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'importinventory@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/inventory/import');
        $response->assertStatus(200);
    }

    /** @test */
    public function orders_export_still_works()
    {
        $branch = Branch::first() ?? Branch::create(['name' => 'Main', 'location' => 'HQ', 'is_active' => true]);
        $admin = User::create(['name' => 'Admin', 'email' => 'exportcoupon@example.com', 'password' => bcrypt('secret'), 'role' => 'admin', 'branch_id' => $branch->id]);
        $this->actingAs($admin);
        $response = $this->get('/legacy-admin/orders/export-csv');
        $response->assertStatus(200);
    }
}
