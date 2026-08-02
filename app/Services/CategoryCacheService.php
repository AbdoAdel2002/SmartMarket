<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryCacheService
{
    protected const CACHE_KEY = 'categories.all';
    protected const CACHE_KEY_SORTED = 'categories.all.sorted';
    protected const CACHE_TTL = 3600;

    public static function getAll(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Category::all();
        });
    }

    public static function getSorted(): Collection
    {
        return Cache::remember(self::CACHE_KEY_SORTED, self::CACHE_TTL, function () {
            return Category::query()->orderBy('name')->get();
        });
    }

    public static function invalidate(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::CACHE_KEY_SORTED);
    }
}