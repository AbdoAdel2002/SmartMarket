@extends('master')

@section('title', 'Marketplace - Home')

@section('content')

<!-- Hero Banner Carousel (Placeholder style) -->
<div class="relative w-full h-[300px] md:h-[400px] bg-gradient-to-r from-blue-900 to-blue-600 flex items-center justify-center overflow-hidden mb-[-100px] md:mb-[-150px]">
    <div class="text-center z-10 px-4 mt-[-80px] md:mt-[-100px]">
        <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 drop-shadow-lg">Welcome to the New Marketplace</h1>
        <p class="text-lg text-blue-100 mb-6 drop-shadow">Millions of products at your fingertips.</p>
        <a href="{{ route('shop.index') }}" class="bg-amazon-orange text-amazon font-bold px-8 py-3 rounded hover:bg-yellow-500 transition shadow-lg">Shop Now</a>
    </div>
    <!-- Fade overlay to blend with cards below -->
    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-[#eaeded] to-transparent"></div>
</div>

<div class="container mx-auto px-4 z-20 relative">
    
    <!-- Featured Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
        @forelse($categories as $category)
            <div class="bg-white p-5 shadow-sm rounded border border-gray-200 h-96 flex flex-col">
                <h3 class="text-xl font-bold mb-4">{{ $category->name }}</h3>
                <div class="flex-grow bg-gray-100 rounded overflow-hidden flex items-center justify-center mb-4">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="object-cover h-full w-full">
                    @else
                        <i class="fa-solid fa-box text-gray-300 text-6xl"></i>
                    @endif
                </div>
                <a href="{{ route('shop.category', $category->slug) }}" class="text-sm text-blue-600 hover:text-amazon-orange hover:underline">See more</a>
            </div>
        @empty
            <!-- Placeholder Categories if none exist -->
            <div class="bg-white p-5 shadow-sm rounded border border-gray-200 h-96 flex flex-col">
                <h3 class="text-xl font-bold mb-4">Electronics</h3>
                <div class="flex-grow bg-gray-100 rounded overflow-hidden flex items-center justify-center mb-4">
                    <i class="fa-solid fa-laptop text-gray-300 text-6xl"></i>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm text-blue-600 hover:text-amazon-orange hover:underline">Shop now</a>
            </div>
            <div class="bg-white p-5 shadow-sm rounded border border-gray-200 h-96 flex flex-col">
                <h3 class="text-xl font-bold mb-4">Fashion</h3>
                <div class="flex-grow bg-gray-100 rounded overflow-hidden flex items-center justify-center mb-4">
                    <i class="fa-solid fa-shirt text-gray-300 text-6xl"></i>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm text-blue-600 hover:text-amazon-orange hover:underline">Shop now</a>
            </div>
            <div class="bg-white p-5 shadow-sm rounded border border-gray-200 h-96 flex flex-col">
                <h3 class="text-xl font-bold mb-4">Home & Kitchen</h3>
                <div class="flex-grow bg-gray-100 rounded overflow-hidden flex items-center justify-center mb-4">
                    <i class="fa-solid fa-couch text-gray-300 text-6xl"></i>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm text-blue-600 hover:text-amazon-orange hover:underline">Shop now</a>
            </div>
            @guest
            <div class="bg-white p-5 shadow-sm rounded border border-gray-200 h-96 flex flex-col bg-amazon text-white">
                <h3 class="text-xl font-bold mb-4 text-gray-800">Sign in for the best experience</h3>
                <a href="{{ route('login') }}" class="bg-amazon-orange text-amazon text-center py-2 rounded-md font-bold hover:bg-yellow-500 mb-2">Sign in securely</a>
                <a href="{{ route('register') }}" class="text-center text-blue-600 hover:underline text-sm mt-auto">Create an account</a>
            </div>
            @endguest
        @endforelse
    </div>

    <!-- Best Sellers Slider (Simulated with grid) -->
    <div class="bg-white p-6 shadow-sm rounded border border-gray-200 mb-8">
        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
            Top Sellers <a href="{{ route('shop.index') }}" class="text-sm text-blue-600 hover:text-amazon-orange hover:underline font-normal">Shop now</a>
        </h2>
        <div class="flex overflow-x-auto pb-4 gap-6 no-scrollbar">
            @forelse($bestSellers as $product)
                <div class="flex-none w-48 group">
                    <a href="{{ route('shop.show', $product->id) }}">
                        <div class="bg-gray-50 h-48 mb-2 flex items-center justify-center rounded overflow-hidden">
                            @if($product->featured_image)
                                <img src="{{ asset('storage/' . $product->featured_image) }}" class="max-h-full max-w-full object-contain">
                            @else
                                <i class="fa-solid fa-image text-gray-300 text-4xl"></i>
                            @endif
                        </div>
                        <h4 class="text-sm text-blue-600 group-hover:text-amazon-orange group-hover:underline truncate">{{ $product->name }}</h4>
                        <div class="text-yellow-500 text-xs my-1">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fa-solid fa-star {{ $i < $product->rating ? 'text-yellow-500' : 'text-gray-300' }}"></i>
                            @endfor
                            <span class="text-blue-600 ml-1">({{ rand(10, 500) }})</span>
                        </div>
                        <div class="font-bold text-lg">{{ \App\Support\Money::egp($product->price) }}</div>
                    </a>
                </div>
            @empty
                <p class="text-gray-500 text-sm">No products found. Start adding products from the admin panel.</p>
            @endforelse
        </div>
    </div>
    
</div>

@endsection

