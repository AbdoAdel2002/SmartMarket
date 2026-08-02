<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $categories = Category::query()
            ->visible()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'parent_id', 'is_visible', 'is_direct_product_category']);

        return response()->json(['data' => $categories]);
    }
}
