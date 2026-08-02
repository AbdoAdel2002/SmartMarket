<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $query = Order::where('user_id', $user->id);
        if ($user->isAdmin()) {
            $query = Order::query();
        }

        return response()->json(['orders' => $query->get()]);
    }
}
