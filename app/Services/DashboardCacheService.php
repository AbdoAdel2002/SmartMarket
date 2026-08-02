<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Inventory;
use Illuminate\Support\Facades\Cache;

class DashboardCacheService
{
    protected const CACHE_KEY = 'dashboard.stats';
    protected const CACHE_TTL = 300;

    public static function getStats(?int $branchId = null): array
    {
        $key = $branchId ? self::CACHE_KEY . ".branch.{$branchId}" : self::CACHE_KEY . '.all';

        return Cache::remember($key, self::CACHE_TTL, function () use ($branchId) {
            $query = fn ($model) => $branchId ? $model->where('branch_id', $branchId) : $model;

            return [
                'products' => Product::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->count(),
                'active_products' => Product::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->where('is_active', true)->count(),
                'categories' => Category::query()->count(),
                'orders' => Order::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->count(),
                'users' => User::query()->where('role', 'user')->count(),
                'low_stock' => Product::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->where('stock_quantity', '<=', 8)->count(),
                'revenue' => Order::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                    ->where('payment_status', 'paid')
                    ->sum('total_amount'),
                'pending_orders' => Order::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
                    ->where('status', 'pending')
                    ->count(),
            ];
        });
    }

    public static function invalidate(?int $branchId = null): void
    {
        Cache::forget(self::CACHE_KEY . '.all');
        if ($branchId) {
            Cache::forget(self::CACHE_KEY . ".branch.{$branchId}");
        }
    }

    public static function invalidateAll(): void
    {
        Cache::forget(self::CACHE_KEY . '.all');
    }
}
