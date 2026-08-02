<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\QueryHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with('category')->latest();

        if ($request->filled('q')) {
            $search = trim($request->string('q')->value());
            $term = QueryHelper::likeContains($search);
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', $term)
                ->orWhere('sku', 'like', $term));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            if ($request->string('status') === 'active') {
                $query->where('is_active', true);
            }

            if ($request->string('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->paginate(20)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['admin_id'] = $request->user()->id;
        $validated['user_id'] = $request->user()->id;

        Product::query()->create($validated);

        return redirect()->route('legacy-admin.products.index')->with('success', app()->getLocale() === 'en'
            ? 'Product created successfully.'
            : 'تم إنشاء المنتج بنجاح.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $product->update($validated);

        return redirect()->route('legacy-admin.products.index')->with('success', app()->getLocale() === 'en'
            ? 'Product updated successfully.'
            : 'تم تحديث المنتج بنجاح.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('legacy-admin.products.index')->with('success', app()->getLocale() === 'en'
            ? 'Product deleted successfully.'
            : 'تم حذف المنتج بنجاح.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product?->id)],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'gte:price'],
            'sku' => ['nullable', 'string', 'max:120', Rule::unique('products', 'sku')->ignore($product?->id)],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,out_of_stock'],
            'is_active' => ['nullable', 'boolean'],
            'featured_image' => ['nullable', 'url', 'max:2048'],
            'gallery_images' => ['nullable', 'string'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['gallery_images'] = $this->parseGallery($validated['gallery_images'] ?? null);
        $validated['rating'] = $validated['rating'] ?? ($product?->rating ?? 0);

        if (($validated['stock_quantity'] ?? 0) <= 0) {
            $validated['status'] = 'out_of_stock';
        }

        return $validated;
    }

    private function parseGallery(?string $rawGallery): ?array
    {
        if (! $rawGallery) {
            return null;
        }

        $items = collect(preg_split('/\r\n|\r|\n|,/', $rawGallery))
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->values()
            ->all();

        return empty($items) ? null : $items;
    }
}
