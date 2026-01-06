@extends('layouts.app')

@section('title', 'About Us - Ekomart')

@section('content')
<div class="container mx-auto px-4 py-6 sm:py-8 lg:py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-responsive-3xl sm:text-4xl font-bold mb-6 sm:mb-8 text-center">About Ekomart</h1>
        
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold mb-4 text-green-600">Who We Are</h2>
            <p class="text-gray-700 mb-4 leading-relaxed">
                Ekomart is your trusted online grocery store, bringing fresh produce and quality products right to your doorstep. 
                We are committed to providing the best shopping experience with a wide selection of groceries, competitive prices, 
                and convenient delivery options.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Our mission is to make grocery shopping easy, convenient, and affordable for everyone. We source our products 
                from trusted suppliers to ensure quality and freshness in every order.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Quality Products</h3>
                <p class="text-gray-600 text-sm">We ensure all products meet our high quality standards</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Fast Delivery</h3>
                <p class="text-gray-600 text-sm">Quick and reliable delivery to your doorstep</p>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-lg mb-2">Best Prices</h3>
                <p class="text-gray-600 text-sm">Competitive prices and great deals every day</p>
            </div>
        </div>

        <div class="bg-green-50 rounded-lg p-8 text-center">
            <h2 class="text-2xl font-bold mb-4">Ready to Start Shopping?</h2>
            <p class="text-gray-700 mb-6">Explore our wide range of products and enjoy great deals!</p>
            <a href="{{ route('shop.index') }}" class="btn-primary inline-block">
                Shop Now →
            </a>
        </div>
    </div>
</div>
@endsection

