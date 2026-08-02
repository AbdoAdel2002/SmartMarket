@extends('master')

@section('title', 'Marketplace - Your Orders')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="flex items-center gap-2 text-sm mb-4 text-gray-600">
        <a href="{{ route('profile.index') }}" class="hover:underline hover:text-amazon-orange">Your Account</a> &rsaquo; <span class="text-amazon-orange font-bold">Your Orders</span>
    </div>
    
    <h1 class="text-3xl font-bold mb-6">Your Orders</h1>

    <div class="space-y-6">
        @forelse($orders as $order)
            <div class="border border-gray-300 rounded-lg overflow-hidden">
                <div class="bg-gray-100 p-4 flex flex-col sm:flex-row justify-between text-sm text-gray-600 border-b border-gray-300">
                    <div class="flex gap-8 mb-2 sm:mb-0">
                        <div>
                            <div class="uppercase">Order Placed</div>
                            <div>{{ $order->created_at->format('F d, Y') }}</div>
                        </div>
                        <div>
                            <div class="uppercase">Total</div>
                            <div>{{ \App\Support\Money::egp($order->total_amount) }}</div>
                        </div>
                        <div>
                            <div class="uppercase">Ship To</div>
                            <div class="text-blue-600 hover:text-amazon-orange hover:underline cursor-pointer">{{ Auth::user()->name }} <i class="fa-solid fa-angle-down"></i></div>
                        </div>
                    </div>
                    <div class="text-left sm:text-right">
                        <div class="uppercase">Order # {{ $order->id }}</div>
                        <div class="flex gap-2 sm:justify-end">
                            <a href="#" class="text-blue-600 hover:text-amazon-orange hover:underline">View order details</a>
                            <span class="text-gray-300">|</span>
                            <a href="#" class="text-blue-600 hover:text-amazon-orange hover:underline">Invoice</a>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-white">
                    <h3 class="font-bold text-lg mb-4 text-green-700">Status: {{ ucfirst($order->status) }}</h3>
                    
                    @foreach($order->items as $item)
                        <div class="flex flex-col sm:flex-row gap-4 mb-4 border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <div class="w-20 h-20 flex-shrink-0">
                                @if($item->product->featured_image)
                                    <img src="{{ asset('storage/' . $item->product->featured_image) }}" class="max-h-full object-contain">
                                @else
                                    <i class="fa-solid fa-image text-gray-300 text-4xl"></i>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <a href="{{ route('shop.show', $item->product->id) }}" class="font-bold text-blue-600 hover:text-amazon-orange hover:underline">{{ $item->product->display_name }}</a>
                                <div class="text-sm text-gray-600 mt-1">Quantity: {{ $item->quantity }}</div>
                                <div class="text-red-700 font-bold mt-1">{{ \App\Support\Money::egp($item->price) }}</div>
                            </div>
                            <div class="w-full sm:w-48 space-y-2">
                                <a href="{{ route('shop.show', $item->product->id) }}" class="block text-center bg-amazon-yellow hover:bg-yellow-500 text-sm py-1 px-4 rounded shadow-sm border border-yellow-600">Buy it again</a>
                                <a href="#" class="block text-center bg-gray-100 hover:bg-gray-200 text-sm py-1 px-4 rounded shadow-sm border border-gray-300">Write a product review</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-600 mb-4">You have not placed any orders yet.</p>
                <a href="{{ route('shop.index') }}" class="bg-amazon-yellow hover:bg-yellow-500 font-bold py-2 px-6 rounded shadow border border-yellow-600 inline-block">Start Shopping</a>
            </div>
        @endforelse
    </div>
</div>
@endsection

