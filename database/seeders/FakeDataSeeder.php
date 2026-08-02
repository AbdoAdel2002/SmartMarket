<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FakeDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first() ?? User::factory()->create(['role' => 'admin']);

        // 1. Force Create Fake Branches
        $branches = [
            ['name' => 'Main Hub', 'location' => 'Downtown New York, NY', 'is_active' => true],
            ['name' => 'Westside Branch', 'location' => 'Santa Monica, CA', 'is_active' => true],
            ['name' => 'East Coast Warehouse', 'location' => 'Miami, FL', 'is_active' => true],
            ['name' => 'Central Retail', 'location' => 'Chicago, IL', 'is_active' => false],
        ];
        foreach ($branches as $b) {
            Branch::updateOrCreate(['name' => $b['name']], $b);
        }

        // 2. Force Create Fake Categories
        $categories = [
            'Electronics', 'Clothing', 'Home & Garden', 'Sports', 'Toys', 'Books', 'Automotive', 'Health & Beauty'
        ];
        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat], [
                'slug' => Str::slug($cat),
                'is_active' => true,
            ]);
        }
        $cats = Category::all();

        // 3. Force Create Fake Products (Only if there are less than 20)
        if (Product::count() < 20) {
            Product::factory()->count(40)->create(function () use ($admin, $cats) {
                return [
                    'admin_id' => $admin->id,
                    'user_id' => $admin->id,
                    'category_id' => $cats->random()->id,
                ];
            });
        }
        $products = Product::all();

        // 4. Force Create Fake Inventories
        if (class_exists(Inventory::class)) {
            $allBranches = Branch::all();
            if ($allBranches->count() > 0) {
                foreach ($products as $p) {
                    if (Inventory::where('product_id', $p->id)->count() === 0) {
                        Inventory::create([
                            'product_id' => $p->id,
                            'branch_id' => $allBranches->random()->id,
                            'quantity' => rand(5, 150),
                            'low_stock_threshold' => 10,
                        ]);
                    }
                }
            }
        }

        // 5. Force Create Fake Coupons
        if (class_exists(Coupon::class)) {
            $coupons = [
                ['code' => 'WELCOME20', 'type' => 'percentage', 'value' => 20, 'is_active' => true, 'max_uses' => 100, 'used_count' => 12, 'expires_at' => Carbon::now()->addMonths(2)],
                ['code' => 'SUMMER50', 'type' => 'fixed', 'value' => 50, 'is_active' => true, 'max_uses' => 500, 'used_count' => 150, 'expires_at' => Carbon::now()->addMonths(1)],
                ['code' => 'FLASH10', 'type' => 'percentage', 'value' => 10, 'is_active' => false, 'max_uses' => 50, 'used_count' => 50, 'expires_at' => Carbon::now()->subDays(5)],
            ];
            foreach ($coupons as $c) {
                Coupon::updateOrCreate(['code' => $c['code']], $c);
            }
        }

        // 6. Force Create Fake Orders
        if (Order::count() < 15) {
            Order::factory()->count(35)->create();
        }
    }
}
