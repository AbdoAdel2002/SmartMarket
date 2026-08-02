<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Branch;
use App\Models\Cart;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Jobs\ProcessOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly CouponService $couponService,
    ) {}

    public function placeOrder(array $data, $user): Order
    {
        $order = DB::transaction(function () use ($data, $user) {
            $cart = Cart::where('user_id', $user->id)
                ->with('items.product')
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => app()->getLocale() === 'en'
                        ? 'Your cart is empty.'
                        : 'سلة التسوق فارغة.',
                ]);
            }

            $summary = $this->calculateSummary($cart->items);

            // Handle Addresses
            $shippingAddress = $this->resolveAddress($data, $user, 'shipping');
            $billingAddress = ($data['billing_same_as_shipping'] ?? false)
                ? $shippingAddress
                : $this->resolveAddress($data, $user, 'billing');

            // Coupon handling via CouponService
            $validation = $this->couponService->validate($data['coupon_code'] ?? null, session('current_branch_id'), $summary['subtotal'], $user);
            $discount = $validation['discount'];
            $couponUsed = $validation['coupon'];

            // Create Order
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'branch_id' => session('current_branch_id'),
                'status' => Order::STATUS_PENDING,
                'subtotal' => $summary['subtotal'],
                'tax_amount' => $summary['tax'],
                'shipping_amount' => $summary['shipping'],
                'discount_amount' => is_array($discount) ? ($discount['discount'] ?? 0) : $discount,
                'total_amount' => $summary['total'] - (is_array($discount) ? ($discount['discount'] ?? 0) : $discount),
                'shipping_address_id' => $shippingAddress->id,
                'billing_address_id' => $billingAddress->id,
                'payment_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $branchId = session('current_branch_id');
                
                // If no branch in session, try to get user's branch
                if (!$branchId && $user->branch_id) {
                    $branchId = $user->branch_id;
                }
                
                // Get inventory for this branch and product
                $inventory = null;
                $availableStock = 0;
                
                if ($branchId) {
                    $inventory = Inventory::query()
                        ->where('branch_id', $branchId)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();
                    
                    if ($inventory) {
                        $availableStock = $inventory->quantity;
                    }
                }
                
                // If no inventory row found, fall back to products.stock_quantity
                if (!$inventory) {
                    $availableStock = $item->product ? $item->product->stock_quantity : 0;
                }
                
                // Validate stock
                if ($availableStock < $item->quantity) {
                    $stockMessage = app()->getLocale() === 'en'
                        ? "{$item->product?->name} is out of stock. Available: {$availableStock}, Requested: {$item->quantity}"
                        : "المنتج {$item->product?->name} غير متوفر. المتاح: {$availableStock}, المطلوب: {$item->quantity}";
                    
                    throw ValidationException::withMessages([
                        'stock' => $stockMessage,
                    ]);
                }
                
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);
                
                // Decrement inventory if branch-based inventory exists
                if ($inventory) {
                    $inventory->decrement('quantity', $item->quantity);
                }
            }

            $cart->items()->delete();

            if (! empty($data['coupon_code'] ?? null) && $discount > 0 && $couponUsed) {
                $this->couponService->recordUsage($couponUsed, $user);
            }

            return $order;
        });

        ProcessOrder::dispatch($order, null, Order::STATUS_PENDING)->afterCommit();

        return $order;
    }

    private function resolveAddress(array $data, $user, string $type): Address
    {
        $prefix = $type.'_';

        if (! empty($data[$prefix.'saved_address_id'])) {
            return Address::where('user_id', $user->id)
                ->where('type', $type)
                ->findOrFail($data[$prefix.'saved_address_id']);
        }

        return Address::create([
            'user_id' => $user->id,
            'type' => $type,
            'full_name' => $data[$prefix.'full_name'],
            'phone' => $data[$prefix.'phone'] ?? null,
            'address_line_1' => $data[$prefix.'address_line_1'],
            'address_line_2' => $data[$prefix.'address_line_2'] ?? null,
            'city' => $data[$prefix.'city'],
            'state' => $data[$prefix.'state'],
            'postal_code' => $data[$prefix.'postal_code'],
            'country' => $data[$prefix.'country'],
            'save_for_later' => $data['save_'.$type.'_address'] ?? false,
        ]);
    }

    private function calculateSummary($items): array
    {
        $subtotal = (float) $items->sum(fn ($item) => $item->price * $item->quantity);
        $shipping = $subtotal > 0 && $subtotal < 250 ? 18 : 0;
        $tax = round($subtotal * 0.14, 2);
        $total = round($subtotal + $shipping + $tax, 2);

        return [
            'subtotal' => $subtotal,
            'shipping' => (float) $shipping,
            'tax' => $tax,
            'total' => $total,
        ];
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
