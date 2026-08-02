<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    public function index(Request $request)
    {
        $user = $this->currentUser($request);
        $query = Product::query();
        if ($user) {
            $query = $query->visibleToUser($user);
        }
        $products = $query->get();

        return ProductResource::collection($products);
    }
}
