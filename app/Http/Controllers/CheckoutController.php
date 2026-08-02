<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    protected $checkoutService;
    protected $couponService;

    public function __construct(CheckoutService $checkoutService, \App\Services\CouponService $couponService)
    {
        $this->checkoutService = $checkoutService;
        $this->couponService = $couponService;
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cart = Cart::query()
            ->where('user_id', $request->user()->id)
            ->with('items.product.category')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', app()->getLocale() === 'en'
                ? 'Your cart is empty.'
                : 'سلة التسوق فارغة.');
        }

        $savedAddresses = $request->user()
            ->addresses()
            ->where('save_for_later', true)
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        $shippingAddresses = $savedAddresses
            ->where('type', 'shipping')
            ->values();

        $billingAddresses = $savedAddresses
            ->where('type', 'billing')
            ->values();

        return view('checkout.index', [
            'cart' => $cart,
            'items' => $cart->items,
            'addresses' => $savedAddresses,
            'shippingAddresses' => $shippingAddresses,
            'billingAddresses' => $billingAddresses,
            'summary' => $this->calculateSummary($cart->items),
        ]);
    }

    public function process(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->checkoutService->placeOrder($request->validated(), $request->user());

            return redirect()
                ->route('checkout.success', $order)
                ->with('success', app()->getLocale() === 'en'
                    ? 'Order placed successfully!'
                    : 'تم تنفيذ الطلب بنجاح.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function success(Request $request, Order $order): View
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $order->load(['items.product', 'shippingAddress', 'billingAddress']);

        return view('checkout.success', compact('order'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);
        $code = $request->input('coupon_code');

        $cart = Cart::query()
            ->where('user_id', $request->user()->id)
            ->with('items.product')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        $summary = $this->calculateSummary($cart->items);
        $validation = $this->couponService->validate($code, session('current_branch_id'), $summary['subtotal'], $request->user());

        $discount = is_array($validation['discount']) ? ($validation['discount']['discount'] ?? 0) : $validation['discount'];

        if ($discount > 0) {
            $newTotal = max(0, $summary['total'] - $discount);
            return response()->json([
                'success' => true,
                'discount' => round($discount, 2),
                'new_total' => round($newTotal, 2),
                'message' => app()->getLocale() === 'en' ? 'Coupon applied successfully!' : 'تم تطبيق الكوبون بنجاح!'
            ]);
        }

        $reason = app()->getLocale() === 'en' ? 'Invalid or expired coupon.' : 'كوبون غير صالح أو منتهي الصلاحية.';
        $coupon = $validation['coupon'] ?? null;
        if ($coupon) {
            if (!$coupon->is_active) {
                $reason = app()->getLocale() === 'en' ? 'Coupon is disabled.' : 'هذا الكوبون غير مفعل حالياً.';
            } elseif ($coupon->expires_at && $coupon->expires_at->isPast()) {
                $reason = app()->getLocale() === 'en' ? 'Coupon has expired.' : 'لقد انتهت صلاحية هذا الكوبون.';
            } elseif ($coupon->max_uses && $coupon->used_count >= $coupon->max_uses) {
                $reason = app()->getLocale() === 'en' ? 'Coupon usage limit reached.' : 'لقد تم تجاوز الحد الأقصى لاستخدام هذا الكوبون.';
            } elseif ($coupon->min_order_amount && $summary['subtotal'] < $coupon->min_order_amount) {
                $reason = app()->getLocale() === 'en' ? 'Minimum order amount not reached.' : 'لم تتجاوز الحد الأدنى للطلب (' . $coupon->min_order_amount . ' ج.م) لتطبيق هذا الكوبون.';
            }
        }

        return response()->json([
            'success' => false,
            'message' => $reason
        ]);
    }

    private function calculateSummary(Collection $items): array
    {
        $subtotal = (float) $items->sum(fn (CartItem $item) => $item->price * $item->quantity);
        $shipping = $subtotal > 0 && $subtotal < 250 ? 18 : 0;
        $tax = round($subtotal * 0.14, 2);
        $total = round($subtotal + $shipping + $tax, 2);

        return compact('subtotal', 'shipping', 'tax', 'total');
    }
}
