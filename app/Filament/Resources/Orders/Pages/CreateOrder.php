<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->normalizeOrderData($data);
    }

    protected function handleRecordCreation(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $items = $data['items'] ?? [];
            $branchId = (int) ($data['branch_id'] ?? 0);

            unset($data['items']);

            $order = Order::query()->create($data);
            $order->forceFill(['stock_deducted_at' => now()])->save();

            foreach ($items as $item) {
                $this->createOrderItem($order->id, $branchId, $item);
            }

            return $order;
        });
    }

    private function normalizeOrderData(array $data): array
    {
        $items = $data['items'] ?? [];

        foreach ($items as $index => $item) {
            if (empty($item['product_id'])) {
                unset($items[$index]);
                continue;
            }

            $product = Product::query()->find($item['product_id']);

            if (! $product) {
                throw ValidationException::withMessages([
                    "items.{$index}.product_id" => 'Product not found.',
                ]);
            }

            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $price = (float) ($item['price'] ?? 0);

            if ($price <= 0) {
                $price = $this->getProductPrice($product);
            }

            $items[$index]['product_id'] = (int) $product->id;
            $items[$index]['quantity'] = $quantity;
            $items[$index]['price'] = round($price, 2);

            if (Schema::hasColumn('order_items', 'line_total')) {
                $items[$index]['line_total'] = round($quantity * $price, 2);
            }

            if (Schema::hasColumn('order_items', 'product_name')) {
                $items[$index]['product_name'] = method_exists($product, 'getAdminOrderLabel')
                    ? $product->getAdminOrderLabel()
                    : $product->name;
            }

            if (Schema::hasColumn('order_items', 'product_sku')) {
                $items[$index]['product_sku'] = $product->sku ?? null;
            }
        }

        $items = array_values($items);

        if (count($items) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Order must contain at least one product.',
            ]);
        }

        $subtotal = collect($items)->sum(function ($item) {
            return (float) ($item['quantity'] ?? 0) * (float) ($item['price'] ?? 0);
        });

        $subtotal = round($subtotal, 2);

        $discountPercentage = min(100, max(0, (float) ($data['discount_percentage'] ?? 0)));
        $discountAmount = round($subtotal * ($discountPercentage / 100), 2);

        $taxBase = max(0, $subtotal - $discountAmount);
        $taxPercentage = OrderForm::TAX_PERCENTAGE;
        $taxAmount = round($taxBase * ($taxPercentage / 100), 2);

        $shippingFee = max(0, (float) ($data['shipping_fee'] ?? 0));
        $totalAmount = round($taxBase + $taxAmount + $shippingFee, 2);

        $data['items'] = $items;
        $data['subtotal'] = $subtotal;
        $data['discount_percentage'] = $discountPercentage;
        $data['discount_amount'] = $discountAmount;
        $data['tax_percentage'] = $taxPercentage;
        $data['tax_amount'] = $taxAmount;
        $data['shipping_fee'] = round($shippingFee, 2);
        $data['total_amount'] = max(0, $totalAmount);

        return $data;
    }

    private function createOrderItem(int $orderId, int $branchId, array $item): void
    {
        $productId = (int) $item['product_id'];
        $quantity = (int) $item['quantity'];
        $price = (float) $item['price'];

        $product = Product::query()->findOrFail($productId);

        $this->deductInventory($product, $branchId, $quantity);

        $payload = [
            'order_id' => $orderId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $price,
        ];

        if (Schema::hasColumn('order_items', 'product_name')) {
            $payload['product_name'] = $item['product_name']
                ?? (method_exists($product, 'getAdminOrderLabel') ? $product->getAdminOrderLabel() : $product->name);
        }

        if (Schema::hasColumn('order_items', 'product_sku')) {
            $payload['product_sku'] = $item['product_sku'] ?? ($product->sku ?? null);
        }

        if (Schema::hasColumn('order_items', 'line_total')) {
            $payload['line_total'] = round($quantity * $price, 2);
        }

        OrderItem::query()->create($payload);
    }

    private function deductInventory(Product $product, int $branchId, int $quantity): void
    {
        if (Schema::hasTable('inventories') && $branchId > 0) {
            $inventory = Inventory::withoutGlobalScopes()
                ->where('product_id', $product->id)
                ->where('branch_id', $branchId)
                ->lockForUpdate()
                ->first();

            if ($inventory) {
                if ((int) $inventory->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for product: {$product->name}",
                    ]);
                }

                $inventory->decrement('quantity', $quantity);
                return;
            }
        }

        $stockColumn = $this->getProductStockColumn();

        if (! $stockColumn) {
            return;
        }

        $product->refresh();

        if ((int) $product->{$stockColumn} < $quantity) {
            throw ValidationException::withMessages([
                'items' => "Insufficient stock for product: {$product->name}",
            ]);
        }

        $product->decrement($stockColumn, $quantity);
    }

    private function getProductStockColumn(): ?string
    {
        foreach (['stock_quantity', 'stock', 'quantity'] as $column) {
            if (Schema::hasColumn('products', $column)) {
                return $column;
            }
        }

        return null;
    }

    private function getProductPrice(Product $product): float
    {
        foreach (['price', 'sale_price', 'final_price', 'regular_price'] as $column) {
            if (Schema::hasColumn('products', $column) && $product->{$column} !== null) {
                return (float) $product->{$column};
            }
        }

        return 0.0;
    }

    public static function canCreate(): bool
    {
        return true;
    }
}