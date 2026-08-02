<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Support\Money;
use App\Support\QueryHelper;
use App\Services\Shop\ProductShowPageBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->visible()
            ->orderBy('name')
            ->get();

        $products = $this->buildQuery($request)
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => null,
            'sort' => $request->string('sort', 'featured')->value(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->string('q', '');

        if ($query->length() < 2) {
            return response()->json([]);
        }

        $products = Product::query()
            ->select(['id', 'name', 'price', 'primary_image', 'slug'])
            ->where('is_active', true)
            ->where(function (Builder $q) use ($query) {
                $term = QueryHelper::likeContains((string) $query);

                $q->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term);
            })
            ->limit(8)
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => $p->price,
                'price_formatted' => Money::egp((float) $p->price),
                'image' => $p->primary_image,
            ]);

        return response()->json($products);
    }

    public function category(Category $category, Request $request): View
    {
        abort_unless($category->is_visible, 404);

        $categories = Category::query()
            ->visible()
            ->orderBy('name')
            ->get();

        $products = $this->buildQuery($request, $category)
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $category,
            'sort' => $request->string('sort', 'featured')->value(),
        ]);
    }

    public function show(Product $product, ProductShowPageBuilder $builder): View
    {
        return view('shop.show', $builder->build($product));
    }

    public function storeReview(Product $product, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:1200'],
        ]);

        Review::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
            ],
        );

        $product->refreshRating();

        return back()->with(
            'success',
            app()->getLocale() === 'en'
                ? 'Thanks! Your review has been saved.'
                : 'شكرًا لك، تم حفظ تقييمك.'
        );
    }

    private function buildQuery(Request $request, ?Category $forcedCategory = null): Builder
    {
        $query = Product::query()
            ->where('is_active', true)
            ->with(['category', 'directProductCategory'])
            ->withCount('reviews');

        if ($forcedCategory) {
            abort_unless($forcedCategory->is_visible, 404);

            $categoryIds = $this->resolveCategoryPageIds($forcedCategory);

            $query->where(function (Builder $builder) use ($categoryIds): void {
                $builder->whereIn('category_id', $categoryIds)
                    ->orWhereIn('direct_product_category_id', $categoryIds);
            });
        } elseif ($request->filled('category')) {
            $categorySlug = $request->string('category')->value();

            $selectedCategory = Category::query()
                ->where('slug', $categorySlug)
                ->where('is_visible', true)
                ->first();

            if ($selectedCategory) {
                $categoryIds = $this->resolveCategoryPageIds($selectedCategory);

                $query->where(function (Builder $builder) use ($categoryIds): void {
                    $builder->whereIn('category_id', $categoryIds)
                        ->orWhereIn('direct_product_category_id', $categoryIds);
                });
            }
        }

        if ($request->filled('q')) {
            $search = trim($request->string('q')->value());
            $term = QueryHelper::likeContains($search);

            $query->where(function (Builder $builder) use ($term): void {
                $builder->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('sku', 'like', $term);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        match ($request->string('sort', 'featured')->value()) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'newest' => $query->latest(),
            'rating' => $query->orderByDesc('rating'),
            default => $query->orderByDesc('rating')->orderByDesc('created_at'),
        };

        return $query;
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
}