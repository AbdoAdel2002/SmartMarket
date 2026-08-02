<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount('products')
            ->latest()
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $parentCategories = Category::query()->orderBy('name')->get();

        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'url', 'max:2048'],
            'parent_id' => ['nullable', 'exists:categories,id'],
        ]);

        Category::query()->create($validated);

        return redirect()->route('legacy-admin.categories.index')->with('success', app()->getLocale() === 'en'
            ? 'Category created successfully.'
            : 'تم إنشاء القسم بنجاح.');
    }

    public function edit(Category $category): View
    {
        $parentCategories = Category::query()
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'url', 'max:2048'],
            'parent_id' => ['nullable', 'exists:categories,id', Rule::notIn([$category->id])],
        ]);

        $category->update($validated);

        return redirect()->route('legacy-admin.categories.index')->with('success', app()->getLocale() === 'en'
            ? 'Category updated successfully.'
            : 'تم تحديث القسم بنجاح.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', app()->getLocale() === 'en'
                ? 'Cannot delete category with products. Reassign products first.'
                : 'لا يمكن حذف قسم يحتوي على منتجات. انقل المنتجات أولًا.');
        }

        $category->delete();

        return redirect()->route('legacy-admin.categories.index')->with('success', app()->getLocale() === 'en'
            ? 'Category removed.'
            : 'تم حذف القسم.');
    }
}
