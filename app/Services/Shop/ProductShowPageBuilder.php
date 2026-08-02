<?php

namespace App\Services\Shop;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ProductShowPageBuilder
{
    public function build(Product $product): array
    {
        abort_unless($product->is_active, 404);

        $product->load([
            'reviews.user',
            'reviews' => function ($q) {
                $q->where('is_visible', true)->latest();
            },
            'category',
            'directProductCategory',
        ]);

        app(\App\Services\RecentlyViewedService::class)->add(
            $product->id,
            $product->name,
            (float) $product->price,
            $product->primary_image
        );

        $productVariants = $this->buildVariants($product);

        /** @var User|null $currentUser */
        $currentUser = Auth::user();

        $userReview = $currentUser
            ? $product->reviews->firstWhere('user_id', $currentUser->id)
            : null;

        $isWishlisted = $currentUser
            ? $currentUser->wishlistProducts()->where('product_id', $product->id)->exists()
            : false;

        $relatedProducts = $this->buildRelatedProducts($product);

        $images = collect($product->all_image_urls ?? [])
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($images) && !empty($product->main_image_url)) {
            $images = [$product->main_image_url];
        }

        if (empty($images)) {
            $images = [asset('images/placeholder.png')];
        }

        $displayName = $product->display_name ?? $product->name;
        $stockQty = (int) ($product->stock_quantity ?? 0);
        $hasDiscount = $product->compare_at_price && $product->compare_at_price > $product->price;

        $discount = $hasDiscount
            ? round((($product->compare_at_price - $product->price) / $product->compare_at_price) * 100)
            : 0;

        return [
            'product' => $product,
            'productVariants' => $productVariants,
            'relatedProducts' => $relatedProducts,
            'userReview' => $userReview,
            'isWishlisted' => $isWishlisted,
            'displayName' => $displayName,
            'stockQty' => $stockQty,
            'images' => $images,
            'hasDiscount' => $hasDiscount,
            'discount' => $discount,
        ];
    }

    private function buildVariants(Product $product): Collection
    {
        if (!$product->direct_product_category_id) {
            return collect();
        }

        return Product::query()
            ->where('direct_product_category_id', $product->direct_product_category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('directProductCategory')
            ->get();
    }

    private function buildRelatedProducts(Product $product): Collection
    {
        $relatedProducts = collect();
        $directCategory = $product->directProductCategory;

        if ($directCategory) {
            $relatedCategoryIds = collect();

            $relatedCategoryIds = $relatedCategoryIds->merge(
                $this->collectDescendantCategoryIds($directCategory)
            );

            if ($directCategory->parent_id) {
                $parentCategory = Category::query()
                    ->whereKey($directCategory->parent_id)
                    ->where('is_visible', true)
                    ->first();

                if ($parentCategory) {
                    $relatedCategoryIds->push($parentCategory->id);

                    $relatedCategoryIds = $relatedCategoryIds->merge(
                        $this->collectDescendantCategoryIds($parentCategory)
                    );
                }
            }

            $relatedCategoryIds = $relatedCategoryIds
                ->filter()
                ->unique()
                ->values()
                ->all();

            $relatedProducts = Product::query()
                ->where('is_active', true)
                ->whereKeyNot($product->id)
                ->where(function (Builder $builder) use ($relatedCategoryIds): void {
                    $builder->whereIn('direct_product_category_id', $relatedCategoryIds)
                        ->orWhereIn('category_id', $relatedCategoryIds);
                })
                ->with([
                    'directProductCategory',
                    'category',
                    'reviews' => fn ($q) => $q->where('is_visible', true),
                ])
                ->withCount('reviews')
                ->orderByDesc('rating')
                ->limit(20)
                ->get();
        }

        if ($relatedProducts->isEmpty() && $product->category) {
            $categoryIds = $this->resolveCategoryPageIds($product->category);

            $relatedProducts = Product::query()
                ->where('is_active', true)
                ->whereKeyNot($product->id)
                ->where(function (Builder $builder) use ($categoryIds): void {
                    $builder->whereIn('category_id', $categoryIds)
                        ->orWhereIn('direct_product_category_id', $categoryIds);
                })
                ->with([
                    'category',
                    'directProductCategory',
                    'reviews' => fn ($q) => $q->where('is_visible', true),
                ])
                ->withCount('reviews')
                ->orderByDesc('rating')
                ->limit(20)
                ->get();
        }

        return $relatedProducts;
    }

    private function resolveCategoryPageIds(Category $category): array
    {
        $category->loadMissing('children');

        if ($category->is_direct_product_category) {
            return [$category->id];
        }

        $ids = collect([$category->id]);
        $stack = [$category];
        $visited = [];

        while (!empty($stack)) {
            /** @var Category $current */
            $current = array_pop($stack);

            if (isset($visited[$current->id])) {
                continue;
            }

            $visited[$current->id] = true;

            $current->loadMissing('children');

            foreach ($current->children as $child) {
                if (!$child->is_visible) {
                    continue;
                }

                $ids->push($child->id);

                if ($child->is_direct_product_category) {
                    continue;
                }

                $stack[] = $child;
            }
        }

        return $ids
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function collectDescendantCategoryIds(Category $category): array
    {
        $category->loadMissing('children');

        $ids = collect([$category->id]);
        $stack = [$category];
        $visited = [];

        while (!empty($stack)) {
            /** @var Category $current */
            $current = array_pop($stack);

            if (isset($visited[$current->id])) {
                continue;
            }

            $visited[$current->id] = true;

            $current->loadMissing('children');

            foreach ($current->children as $child) {
                if (!$child->is_visible) {
                    continue;
                }

                $ids->push($child->id);
                $stack[] = $child;
            }
        }

        return $ids
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}