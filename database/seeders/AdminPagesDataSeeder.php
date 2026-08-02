<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminPagesDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedOrders();
        $this->seedInventory();
        $this->seedReviews();
    }

    // ────────────────────────────────────────────────
    // 1. ORDERS
    // ────────────────────────────────────────────────
    private function seedOrders(): void
    {
        if (Order::count() >= 20) {
            return;
        }

        $users    = User::all();
        $branches = Branch::all();

        if ($users->isEmpty() || $branches->isEmpty()) {
            return;
        }

        $statuses        = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $paymentStatuses = ['pending', 'paid', 'failed'];
        $paymentMethods  = ['cod', 'card', 'bank_transfer'];

        for ($i = 1; $i <= 40; $i++) {
            $status        = $statuses[array_rand($statuses)];
            $paymentStatus = in_array($status, ['shipped', 'delivered']) ? 'paid' : $paymentStatuses[array_rand($paymentStatuses)];
            $subtotal      = round(rand(150, 2500) + rand(0, 99) / 100, 2);
            $tax           = round($subtotal * 0.14, 2);
            $shipping      = rand(0, 1) ? 0 : 50;
            $discount      = rand(0, 1) ? round($subtotal * 0.1, 2) : 0;
            $total         = $subtotal + $tax + $shipping - $discount;

            Order::create([
                'order_number'      => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id'           => $users->random()->id,
                'branch_id'         => $branches->random()->id,
                'status'            => $status,
                'subtotal'          => $subtotal,
                'tax_percentage'    => 14,
                'tax_amount'        => $tax,
                'shipping_fee'      => $shipping,
                'discount_amount'   => $discount,
                'discount_percentage' => $discount > 0 ? 10 : 0,
                'total_amount'      => max(0, $total),
                'payment_status'    => $paymentStatus,
                'payment_method'    => $paymentMethods[array_rand($paymentMethods)],
                'notes'             => rand(0, 1) ? 'يرجى التواصل قبل التوصيل' : null,
                'created_at'        => Carbon::now()->subDays(rand(0, 120)),
            ]);
        }
    }

    // ────────────────────────────────────────────────
    // 2. INVENTORY
    // ────────────────────────────────────────────────
    private function seedInventory(): void
    {
        if (Inventory::count() >= 30) {
            return;
        }

        $products = Product::all();
        $branches = Branch::all();

        if ($products->isEmpty() || $branches->isEmpty()) {
            return;
        }

        foreach ($products->take(50) as $product) {
            // Assign each product to 1-3 random branches
            $assignedBranches = $branches->random(min(rand(1, 3), $branches->count()));

            foreach ($assignedBranches as $branch) {
                $exists = Inventory::where('product_id', $product->id)
                    ->where('branch_id', $branch->id)
                    ->exists();

                if (! $exists) {
                    $qty = rand(0, 200);
                    Inventory::create([
                        'product_id'          => $product->id,
                        'branch_id'           => $branch->id,
                        'quantity'            => $qty,
                        'low_stock_threshold' => rand(5, 15),
                    ]);
                }
            }
        }
    }

    // ────────────────────────────────────────────────
    // 3. PRODUCT REVIEWS
    // ────────────────────────────────────────────────
    private function seedReviews(): void
    {
        if (ProductReview::count() >= 20) {
            return;
        }

        $products = Product::all();
        $users    = User::all();

        if ($products->isEmpty() || $users->isEmpty()) {
            return;
        }

        $comments = [
            'منتج رائع وجودة ممتازة، سأشتريه مرة أخرى بالتأكيد!',
            'التوصيل كان سريع والمنتج مطابق للوصف تماماً.',
            'جيد لكن الحجم أصغر قليلاً مما توقعت.',
            'ممتاز! أنصح به بشدة لكل من يبحث عن الجودة.',
            'المنتج معقول لكن التعبئة كانت بسيطة.',
            'أفضل شراء قمت به هذا الشهر، شكراً جزيلاً!',
            'الجودة مقبولة بالنسبة للسعر.',
            'وصل في الموعد المحدد وكان بحالة ممتازة.',
            'لا بأس به، لكن كنت أتوقع جودة أفضل.',
            'رائع! الصورة مطابقة تماماً للمنتج الحقيقي.',
            'سعر ممتاز مقارنة بالجودة العالية.',
            'تجربة تسوق رائعة، سأتعامل مع المتجر مجدداً.',
            'المنتج جيد لكن يحتاج تحسينات طفيفة.',
            'خدمة عملاء ممتازة وسرعة في التوصيل.',
            'منتج مطابق للوصف ومريح جداً في الاستخدام.',
        ];

        $usedPairs = [];

        for ($i = 0; $i < 60; $i++) {
            $product = $products->random();
            $user    = $users->random();
            $pairKey = $product->id . '-' . $user->id;

            if (in_array($pairKey, $usedPairs)) {
                continue;
            }

            $usedPairs[] = $pairKey;

            ProductReview::create([
                'product_id' => $product->id,
                'user_id'    => $user->id,
                'rating'     => rand(3, 5),
                'comment'    => $comments[array_rand($comments)],
                'is_visible' => rand(0, 4) !== 0, // 80% visible
                'created_at' => Carbon::now()->subDays(rand(1, 180)),
            ]);
        }
    }
}
