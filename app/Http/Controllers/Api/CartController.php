<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CartItemResource;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();

        if (! $cart) {
            return response()->json(['data' => null, 'message' => 'Cart is empty']);
        }

        return response()->json(['data' => new CartResource($cart)]);
    }

    public function add(Request $request): JsonResponse
    {
        $user = $this->currentUser($request);
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        if (! $product->is_available) {
            return response()->json(['error' => 'Product not available'], 400);
        }

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        $cartItem = CartItem::firstOrNew(['cart_id' => $cart->id, 'product_id' => $product->id]);
        $cartItem->quantity = ($cartItem->quantity ?? 0) + (int) $data['quantity'];
        $cartItem->price = $product->price;
        $cartItem->save();

        $cartItem->load('product');

        return response()->json(['data' => new CartItemResource($cartItem)], 201);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        $user = $this->currentUser($request);
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($cartItem->cart->user_id !== $user->id) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $data = $request->validate(['quantity' => 'required|integer|min:0']);

        if ($data['quantity'] === 0) {
            $cartItem->delete();

            return response()->json(['message' => 'Item removed from cart']);
        }

        $cartItem->update(['quantity' => $data['quantity']]);
        $cartItem->load('product');

        return response()->json(['data' => new CartItemResource($cartItem)]);
    }

    public function remove(Request $request, CartItem $cartItem): JsonResponse
    {
        $user = $this->currentUser($request);
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($cartItem->cart->user_id !== $user->id) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }
}
