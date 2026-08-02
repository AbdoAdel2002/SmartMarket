<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUserUse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CouponService
{
    public function validate(?string $code, ?int $branchId, float $subtotal, ?User $user = null): array
    {
        if (empty($code)) {
            return ['discount' => 0.0, 'coupon' => null];
        }

        // Lock coupon row for update to prevent race conditions
        $coupon = Coupon::query()
            ->where('code', $code)
            ->when($branchId !== null, function ($q) use ($branchId) {
                $q->where(function ($qq) use ($branchId) {
                    $qq->whereNull('branch_id')->orWhere('branch_id', $branchId);
                });
            })
            ->lockForUpdate()
            ->first();

        if (! $coupon) {
            return ['discount' => 0.0, 'coupon' => null];
        }
        if (! $coupon->is_active) {
            return ['discount' => 0.0, 'coupon' => null];
        }
        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return ['discount' => 0.0, 'coupon' => null];
        }
        if ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
            return ['discount' => 0.0, 'coupon' => $coupon];
        }
        if ($coupon->min_order_amount && $subtotal < $coupon->min_order_amount) {
            return ['discount' => 0.0, 'coupon' => $coupon];
        }
        $discount = 0.0;
        // Flash sale or coupon discount logic
        if ($coupon->flash_sale ?? false) {
            if ($coupon->flash_type === 'percent') {
                $discount = $subtotal * (($coupon->flash_value ?? 0) / 100);
            } else {
                $discount = (float) ($coupon->flash_value ?? 0);
            }
        } else {
            if ($coupon->type === 'percent' || $coupon->type === 'percentage') {
                $discount = $subtotal * ($coupon->value / 100);
            } else {
                $discount = (float) $coupon->value;
            }
        }

        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        // Cap discount if max_discount is provided
        if (isset($coupon->max_discount) && $coupon->max_discount !== null) {
            $discount = min($discount, (float) $coupon->max_discount);
        }

        return ['discount' => $discount, 'coupon' => $coupon];
    }

    public function recordUsage(Coupon $coupon, ?User $user): void
    {
        if (! $coupon) {
            return;
        }
        // Global usage increment
        if ($coupon->max_uses) {
            DB::table('coupons')->where('id', $coupon->id)->increment('used_count');
        }
        // Per-user usage
        if ($user) {
            $cu = CouponUserUse::firstOrCreate(['coupon_id' => $coupon->id, 'user_id' => $user->id], ['uses' => 0]);
            $cu->increment('uses');
        }
    }
}
