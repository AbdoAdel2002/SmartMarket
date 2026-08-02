<?php

namespace App\Services;

use App\Models\Product;

class SalesSignalsService
{
    public function getStockStatus(Product $product): array
    {
        $quantity = $product->stock_quantity ?? 0;

        if ($quantity <= 0) {
            return [
                'status' => 'out-of-stock',
                'label' => 'out_of_stock',
                'message' => 'Out of stock',
                'urgency' => 'high',
            ];
        }

        if ($quantity <= 5) {
            return [
                'status' => 'low-stock',
                'label' => 'low_stock',
                'message' => "Only {$quantity} left",
                'urgency' => 'high',
            ];
        }

        if ($quantity <= 10) {
            return [
                'status' => 'limited-stock',
                'label' => 'limited_stock',
                'message' => "{$quantity} left",
                'urgency' => 'medium',
            ];
        }

        return [
            'status' => 'in-stock',
            'label' => 'in_stock',
            'message' => 'In stock',
            'urgency' => 'low',
        ];
    }

    public function shouldShowUrgency(Product $product): bool
    {
        $quantity = $product->stock_quantity ?? 0;
        
        return $product->created_at->diffInHours(now()) < 48 
            && $quantity > 0 
            && $quantity <= 10;
    }

    public function isLowStock(Product $product): bool
    {
        return ($product->stock_quantity ?? 0) <= 5;
    }

    public function getDeliveryEstimate(): array
    {
        return [
            'min_days' => 2,
            'max_days' => 5,
            'free_threshold' => 250,
            'express_available' => true,
        ];
    }
}