@extends('layouts.app')

@section('title', 'Order Success - Ekomart')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto text-center">
        <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-bold mb-4">Order Placed Successfully!</h1>
        <p class="text-gray-600 mb-6">Thank you for your order. Your order number is:</p>
        <p class="text-2xl font-bold text-green-600 mb-8">{{ $order->order_number }}</p>
        
        @if(isset($isMock) && $isMock)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-yellow-800">This is a mock order for demonstration purposes.</p>
        </div>
        @endif
        
        <div class="bg-white p-6 rounded-lg shadow mb-6 text-left">
            <h2 class="text-xl font-bold mb-4">Order Details</h2>
            <div class="space-y-2">
                @if(!isset($isMock) || !$isMock)
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-semibold">${{ number_format($order->subtotal ?? 0, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping:</span>
                    <span class="font-semibold">${{ number_format($order->shipping_cost ?? 0, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-lg font-bold pt-2 border-t">
                    <span>Total:</span>
                    <span>${{ number_format($order->total ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('order.tracking', ['order_number' => $order->order_number]) }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-md font-semibold text-center w-full sm:w-auto">
                Track This Order
            </a>
            <a href="{{ route('home') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-md font-semibold text-center w-full sm:w-auto">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection

