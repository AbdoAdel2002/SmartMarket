@extends('master')

@section('title', 'Marketplace - Your Lists')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center gap-2 text-sm mb-4 text-gray-600">
        <a href="{{ route('profile.index') }}" class="hover:underline hover:text-amazon-orange">Your Account</a> &rsaquo; <span class="text-amazon-orange font-bold">Your Lists</span>
    </div>

    <h1 class="text-3xl font-bold mb-6">Your Wishlist</h1>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($wishlists as $wishlist)
            <div class="bg-white p-4 shadow-sm rounded border border-gray-200 flex flex-col">
                <a href="{{ route('shop.show', $wishlist->product->id) }}" class="flex-grow">
                    <div class="h-40 mb-4 flex items-center justify-center bg-gray-50 rounded">
                        @if($wishlist->product->featured_image)
                            <img src="{{ asset('storage/' . $wishlist->product->featured_image) }}" class="max-h-full object-contain">
                        @else
                            <i class="fa-solid fa-image text-gray-300 text-4xl"></i>
                        @endif
                    </div>
                    <h4 class="text-sm text-blue-600 hover:text-amazon-orange hover:underline line-clamp-2 mb-2">{{ $wishlist->product->display_name }}</h4>
                    <div class="font-bold text-red-700 mb-4">{{ \App\Support\Money::egp($wishlist->product->price) }}</div>
                </a>
                
                <div class="mt-auto space-y-2">
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full text-center bg-amazon-yellow hover:bg-yellow-500 text-sm py-1 px-4 rounded-full shadow border border-yellow-600">Add to Cart</button>
                    </form>
                    
                    <form action="{{ route('wishlist.toggle') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                        <button type="submit" class="w-full text-center bg-gray-100 hover:bg-gray-200 text-sm py-1 px-4 rounded-full shadow border border-gray-300">Remove</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-500">
                <i class="fa-regular fa-heart text-4xl mb-4 text-gray-300"></i>
                <h3 class="text-xl font-bold mb-2">Your Wishlist is empty</h3>
                <p>Start saving your favorite items for later.</p>
                <a href="{{ route('shop.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">Continue shopping</a>
            </div>
        @endforelse
    </div>
</div>
@endsection

