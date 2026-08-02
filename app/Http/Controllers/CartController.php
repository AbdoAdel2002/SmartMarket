<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\AddItemRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $this->resolveCart($request, false);

        if ($cart) {
            $cart->load('items.product.category');
        }

        $items = $cart?->items ?? collect();
        $summary = $this->calculateSummary($items);

        return view('cart.index', [
            'cart' => $cart,
            'items' => $items,
            'summary' => $summary,
        ]);
    }

    public function add(AddItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $quantity = $validated['quantity'] ?? 1;

        $product = Product::query()
            ->where('id', $validated['product_id'])
            ->where('is_active', true)
            ->firstOrFail();

        if (! $product->in_stock) {
            return back()->with('error', app()->getLocale() === 'en'
                ? 'This item is currently unavailable.'
                : 'هذا المنتج غير متاح حاليًا.');
        }

        $availableStock = $this->getAvailableStock($product->id);

        $cart = $this->resolveCart($request, true);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);

        $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;
        if ($newQuantity > $availableStock) {
            return back()->with('error', app()->getLocale() === 'en'
                ? 'Requested quantity exceeds available stock.'
                : 'الكمية المطلوبة أكبر من المخزون المتاح.');
        }

        $item->quantity = $newQuantity;
        $item->price = $product->price;
        $item->save();

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Item added to cart.'
            : 'تمت إضافة المنتج إلى السلة.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $cart = $this->resolveCart($request, false);
        abort_if(! $cart || $item->cart_id !== $cart->id, 404);

        $availableStock = $this->getAvailableStock($item->product_id);
        if ($validated['quantity'] > $availableStock) {
            return back()->with('error', app()->getLocale() === 'en'
                ? "Only {$availableStock} item(s) available."
                : "المتوفر فقط {$availableStock} قطعة.");
        }

        $item->update(['quantity' => $validated['quantity']]);

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Cart updated successfully.'
            : 'تم تحديث السلة بنجاح.');
    }

    public function remove(Request $request, CartItem $item): RedirectResponse
    {
        $cart = $this->resolveCart($request, false);
        abort_if(! $cart || $item->cart_id !== $cart->id, 404);

        $item->delete();

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Item removed from cart.'
            : 'تم حذف المنتج من السلة.');
    }

    private function resolveCart(Request $request, bool $create = true): ?Cart
    {
        $sessionId = $request->session()->getId();
        $branchId = session('current_branch_id');

        if ($request->user()) {
            $userCart = Cart::query()->firstOrCreate(
                ['user_id' => $request->user()->id],
                ['session_id' => $sessionId, 'branch_id' => $branchId],
            );

            if ($branchId && $userCart->branch_id !== $branchId) {
                $userCart->update(['branch_id' => $branchId]);
            }

            $guestCart = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $sessionId)
                ->where('id', '!=', $userCart->id)
                ->first();

            if ($guestCart) {
                foreach ($guestCart->items as $guestItem) {
                    $existing = $userCart->items()->firstOrNew(['product_id' => $guestItem->product_id]);
                    $existing->quantity = ($existing->exists ? $existing->quantity : 0) + $guestItem->quantity;
                    $existing->price = $guestItem->price;
                    $existing->save();
                }

                $guestCart->delete();
            }

            return $userCart;
        }

        if (! $create) {
            return Cart::query()->whereNull('user_id')->where('session_id', $sessionId)->first();
        }

        return Cart::query()->firstOrCreate(
            ['session_id' => $sessionId, 'user_id' => null],
            ['branch_id' => $branchId],
        );
    }

    private function calculateSummary(Collection $items): array
    {
        $subtotal = (float) $items->sum(fn (CartItem $item) => $item->quantity * $item->price);
        $shipping = $subtotal > 0 && $subtotal < 250 ? 18 : 0;
        $tax = round($subtotal * 0.14, 2);
        $total = round($subtotal + $shipping + $tax, 2);

        return compact('subtotal', 'shipping', 'tax', 'total');
    }

    private function getAvailableStock(int $productId): int
    {
        $branchId = session('current_branch_id');

        $product = Product::find($productId);
        if (! $product) {
            return 0;
        }

        if (! $branchId || ! $product->branch_id) {
            return (int) ($product->stock_quantity ?? 0);
        }

        $inventoryQty = Inventory::where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->value('quantity');

        return $inventoryQty !== null ? (int) $inventoryQty : (int) ($product->stock_quantity ?? 0);
    }
}
