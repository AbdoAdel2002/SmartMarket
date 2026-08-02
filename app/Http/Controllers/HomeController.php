<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredCategories = Category::query()
            ->visible()
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderByRaw('COALESCE(parent_id, 0) = 0 DESC')
            ->orderBy('name')
            ->get();

        $bestSellers = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->orderByDesc('rating')
            ->take(10)
            ->get();

        $deals = Product::query()
            ->where('is_active', true)
            ->whereNotNull('compare_at_price')
            ->whereColumn('compare_at_price', '>', 'price')
            ->with('category')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        $newArrivals = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        return view('home.index', compact('featuredCategories', 'bestSellers', 'deals', 'newArrivals'));
    }
}
