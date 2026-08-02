<?php

namespace App\Services;

use App\Models\Product;
use App\Support\QueryHelper;
use Illuminate\Support\Facades\Cache;

class EnterpriseSearchService
{
    private const CACHE_TTL = 300;

    public function search(string $query, int $limit = 8): array
    {
        if (strlen($query) < 2) {
            return [];
        }

        $normalized = $this->normalizeQuery($query);

        return Cache::remember("search:{$normalized}", self::CACHE_TTL, function () use ($query, $limit) {
            $term = QueryHelper::likeContains($query);

            return Product::query()
                ->select(['id', 'name', 'price', 'compare_at_price', 'primary_image', 'category_id', 'sku'])
                ->where('is_active', true)
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', $term)
                      ->orWhere('sku', 'like', $term)
                      ->orWhere('description', 'like', $term);
                })
                ->with('category:id,name')
                ->limit($limit)
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'compare_at_price' => $product->compare_at_price,
                        'image' => $product->primary_image,
                        'category' => $product->category?->name,
                        'sku' => $product->sku,
                    ];
                })
                ->toArray();
        });
    }

    public function getRecentSearches(): array
    {
        return session('recent_searches', []);
    }

    public function addRecentSearch(string $query): void
    {
        if (strlen($query) < 2) {
            return;
        }

        $searches = session('recent_searches', []);
        
        $searches = array_filter($searches, fn($s) => $s !== $query);
        
        array_unshift($searches, $query);
        
        session(['recent_searches' => array_slice($searches, 0, 5)]);
    }

    public function clearRecentSearches(): void
    {
        session()->forget('recent_searches');
    }

    private function normalizeQuery(string $query): string
    {
        return strtolower(trim($query));
    }

    public function getSuggestions(string $query, int $limit = 5): array
    {
        if (strlen($query) < 2) {
            return $this->getRecentSearches();
        }

        return Cache::remember("suggestions:{$query}", 120, function () use ($query, $limit) {
            return Product::query()
                ->where('is_active', true)
                ->where('name', 'like', QueryHelper::likeStartsWith($query))
                ->pluck('name')
                ->take($limit)
                ->toArray();
        });
    }
}