<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $wishlistItems = Wishlist::query()
            ->where('user_id', $request->user()->id)
            ->with('product.category')
            ->latest()
            ->paginate(12);

        return view('account.wishlist.index', compact('wishlistItems'));
    }

    public function toggle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $wishlist = Wishlist::query()->where([
            'user_id' => $request->user()->id,
            'product_id' => $validated['product_id'],
        ])->first();

        if ($wishlist) {
            $wishlist->delete();

            return back()->with('success', app()->getLocale() === 'en'
                ? 'Product removed from wishlist.'
                : 'تمت إزالة المنتج من المفضلة.');
        }

        $product = Product::query()->findOrFail($validated['product_id']);

        Wishlist::query()->create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Product added to wishlist.'
            : 'تمت إضافة المنتج إلى المفضلة.');
    }
}
