<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CouponsSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            // ── Active Percentage Coupons ──────────────────────────────
            [
                'code'             => 'WELCOME20',
                'type'             => 'percentage',
                'value'            => 20,
                'min_order_amount' => 200,
                'max_uses'         => 500,
                'used_count'       => 87,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addMonths(3),
                'per_user_limit'   => 1,
            ],
            [
                'code'             => 'SUMMER30',
                'type'             => 'percentage',
                'value'            => 30,
                'min_order_amount' => 500,
                'max_uses'         => 200,
                'used_count'       => 143,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addDays(45),
                'per_user_limit'   => 2,
            ],
            [
                'code'             => 'VIP50',
                'type'             => 'percentage',
                'value'            => 50,
                'min_order_amount' => 1000,
                'max_uses'         => 100,
                'used_count'       => 22,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addMonths(6),
                'per_user_limit'   => 1,
            ],
            [
                'code'             => 'NEWUSER15',
                'type'             => 'percentage',
                'value'            => 15,
                'min_order_amount' => 100,
                'max_uses'         => 1000,
                'used_count'       => 356,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addYear(),
                'per_user_limit'   => 1,
            ],
            [
                'code'             => 'RAMADAN25',
                'type'             => 'percentage',
                'value'            => 25,
                'min_order_amount' => 300,
                'max_uses'         => 300,
                'used_count'       => 299,
                'is_active'        => false,
                'expires_at'       => Carbon::now()->subDays(10),
                'per_user_limit'   => 1,
            ],

            // ── Fixed Amount Coupons ───────────────────────────────────
            [
                'code'             => 'SAVE100',
                'type'             => 'fixed',
                'value'            => 100,
                'min_order_amount' => 400,
                'max_uses'         => 250,
                'used_count'       => 58,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addMonths(2),
                'per_user_limit'   => 1,
            ],
            [
                'code'             => 'FLASH50',
                'type'             => 'fixed',
                'value'            => 50,
                'min_order_amount' => 150,
                'max_uses'         => 100,
                'used_count'       => 100,
                'is_active'        => false,
                'expires_at'       => Carbon::now()->subDays(5),
                'per_user_limit'   => 1,
                'flash_sale'       => true,
                'flash_type'       => 'fixed',
                'flash_value'      => 50,
            ],
            [
                'code'             => 'FREESHIP',
                'type'             => 'fixed',
                'value'            => 30,
                'min_order_amount' => 250,
                'max_uses'         => 500,
                'used_count'       => 112,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addMonths(4),
                'per_user_limit'   => 3,
            ],
            [
                'code'             => 'BLACKFRI200',
                'type'             => 'fixed',
                'value'            => 200,
                'min_order_amount' => 800,
                'max_uses'         => 150,
                'used_count'       => 150,
                'is_active'        => false,
                'expires_at'       => Carbon::now()->subMonth(),
                'per_user_limit'   => 1,
            ],
            [
                'code'             => 'LOYAL75',
                'type'             => 'fixed',
                'value'            => 75,
                'min_order_amount' => 350,
                'max_uses'         => 400,
                'used_count'       => 64,
                'is_active'        => true,
                'expires_at'       => Carbon::now()->addMonths(5),
                'per_user_limit'   => 2,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(
                ['code' => $coupon['code']],
                array_merge([
                    'flash_sale'   => false,
                    'flash_type'   => null,
                    'flash_value'  => null,
                    'max_discount' => null,
                    'branch_id'    => null,
                    'starts_at'    => null,
                    'ends_at'      => null,
                ], $coupon)
            );
        }
    }
}
