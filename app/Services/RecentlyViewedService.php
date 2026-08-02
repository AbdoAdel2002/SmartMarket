<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class RecentlyViewedService
{
    private const SESSION_KEY = 'recently_viewed_products';
    private const MAX_ITEMS = 12;

    public function add(int $productId, string $productName = null, float $price = null, string $image = null): void
    {
        $items = $this->get();

        $existing = array_filter($items, fn($item) => $item['id'] !== $productId);
        
        array_unshift($existing, [
            'id' => $productId,
            'name' => $productName,
            'price' => $price,
            'image' => $image,
            'viewed_at' => now()->toIso8601String(),
        ]);

        $items = array_slice($existing, 0, self::MAX_ITEMS);

        Session::put(self::SESSION_KEY, $items);
    }

    public function get(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function has(): bool
    {
        return !empty($this->get());
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }
}