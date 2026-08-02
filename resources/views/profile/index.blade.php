@extends('master')

@section('title', 'Marketplace - Your Account')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Your Account</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Orders -->
        <a href="{{ route('orders.index') }}" class="block p-6 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-start gap-4">
            <i class="fa-solid fa-box text-3xl text-amazon-orange mt-1"></i>
            <div>
                <h3 class="font-bold text-lg">Your Orders</h3>
                <p class="text-gray-600 text-sm">Track, return, or buy things again</p>
            </div>
        </a>

        <!-- Login & security -->
        <a href="#" class="block p-6 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-start gap-4">
            <i class="fa-solid fa-shield-halved text-3xl text-amazon-orange mt-1"></i>
            <div>
                <h3 class="font-bold text-lg">Login & security</h3>
                <p class="text-gray-600 text-sm">Edit login, name, and mobile number</p>
            </div>
        </a>

        <!-- Prime -->
        <a href="#" class="block p-6 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-start gap-4">
            <i class="fa-brands fa-amazon text-3xl text-amazon-orange mt-1"></i>
            <div>
                <h3 class="font-bold text-lg">Prime</h3>
                <p class="text-gray-600 text-sm">View benefits and payment settings</p>
            </div>
        </a>

        <!-- Your Addresses -->
        <a href="#" class="block p-6 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-start gap-4">
            <i class="fa-solid fa-location-dot text-3xl text-amazon-orange mt-1"></i>
            <div>
                <h3 class="font-bold text-lg">Your Addresses</h3>
                <p class="text-gray-600 text-sm">Edit addresses for orders and gifts</p>
            </div>
        </a>

        <!-- Payment options -->
        <a href="#" class="block p-6 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-start gap-4">
            <i class="fa-solid fa-credit-card text-3xl text-amazon-orange mt-1"></i>
            <div>
                <h3 class="font-bold text-lg">Your Payments</h3>
                <p class="text-gray-600 text-sm">Manage payment methods and settings</p>
            </div>
        </a>

        <!-- Wishlists -->
        <a href="{{ route('wishlist.index') }}" class="block p-6 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-start gap-4">
            <i class="fa-solid fa-heart text-3xl text-amazon-orange mt-1"></i>
            <div>
                <h3 class="font-bold text-lg">Your Lists</h3>
                <p class="text-gray-600 text-sm">View, modify, and share your lists</p>
            </div>
        </a>
    </div>
</div>
@endsection

