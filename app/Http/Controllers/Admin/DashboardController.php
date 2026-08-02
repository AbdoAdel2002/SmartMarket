<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\DashboardCacheService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = DashboardCacheService::getStats();

        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->take(8)
            ->get();

        $lowStockProducts = Product::query()
            ->where('stock_quantity', '<=', 8)
            ->orderBy('stock_quantity')
            ->take(8)
            ->get();

        $topCategories = Category::query()
            ->visible()
            ->withCount('products')
            ->orderByDesc('products_count')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts', 'topCategories'));
    }
}
