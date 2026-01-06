@extends('layouts.app')

@section('title', 'Checkout - Ekomart')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 sm:py-8">
    <h1 class="text-responsive-2xl sm:text-3xl font-bold mb-4 sm:mb-6">Checkout</h1>
    
    @if($carts->count() > 0)
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
            <!-- Order Items -->
            <div class="order-2 lg:order-1">
                <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Order Items</h2>
                <div class="space-y-3 sm:space-y-4">
                    @foreach($carts as $cart)
                    @if($cart->product)
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-3 sm:p-4 border border-gray-200 rounded-lg">
                        <img 
                            src="{{ $cart->product->image ? asset('storage/' . $cart->product->image) : 'https://via.placeholder.com/100' }}" 
                            alt="{{ $cart->product->name }}"
                            class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-sm sm:text-base line-clamp-2">{{ $cart->product->name }}</h3>
                            <p class="text-xs sm:text-sm text-gray-500 mb-1">
                                {{ $cart->product->category->name ?? 'Grocery' }} • {{ $cart->product->weight ?? '500g Pack' }}
                            </p>
                            <p class="text-xs sm:text-sm text-gray-600 font-medium">
                                @if($cart->product->sale_price)
                                <span class="text-green-600">${{ number_format($cart->product->sale_price, 2) }}</span>
                                <span class="text-gray-400 line-through ml-1">${{ number_format($cart->product->price, 2) }}</span>
                                @else
                                <span class="text-green-600">${{ number_format($cart->product->price, 2) }}</span>
                                @endif
                                <span class="text-gray-500 ml-2">each</span>
                            </p>
                            <div class="flex items-center gap-2 mt-2">
                                <button type="button" onclick="updateCartQuantity({{ $cart->id }}, {{ $cart->quantity - 1 }})" class="quantity-btn w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold">
                                    -
                                </button>
                                <span class="w-10 sm:w-12 text-center text-sm sm:text-base font-semibold" id="qty-display-{{ $cart->id }}">{{ $cart->quantity }}</span>
                                <button type="button" onclick="updateCartQuantity({{ $cart->id }}, {{ $cart->quantity + 1 }})" class="quantity-btn w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold">
                                    +
                                </button>
                                <button type="button" onclick="removeCartItem({{ $cart->id }})" class="ml-2 sm:ml-4 text-red-600 hover:text-red-700 text-xs sm:text-sm font-medium">
                                    Remove
                                </button>
                            </div>
                        </div>
                        <div class="text-right sm:text-left w-full sm:w-auto">
                            <p class="font-bold text-sm sm:text-base" id="price-{{ $cart->id }}">
                                ${{ number_format(($cart->product->final_price ?? $cart->product->price ?? 0) * $cart->quantity, 2) }}
                            </p>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            <!-- Checkout Form -->
            <div class="order-1 lg:order-2">
                <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Shipping Information</h2>
                <div class="space-y-3 sm:space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Full Name *</label>
                        <input type="text" name="customer_name" required class="input-field" value="{{ old('customer_name') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email *</label>
                        <input type="email" name="customer_email" required class="input-field" value="{{ old('customer_email') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone *</label>
                        <input type="tel" name="customer_phone" required class="input-field" value="{{ old('customer_phone') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Shipping Address *</label>
                        <textarea name="shipping_address" required rows="3" class="input-field">{{ old('shipping_address') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Billing Address</label>
                        <textarea name="billing_address" rows="3" class="input-field">{{ old('billing_address') }}</textarea>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="mt-4 sm:mt-6 p-4 bg-gray-50 rounded-lg sticky top-20">
                    <h3 class="font-bold mb-3 text-base sm:text-lg">Order Summary</h3>
                    <div class="space-y-2 text-sm sm:text-base">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="font-semibold" id="subtotal">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping:</span>
                            <span class="font-semibold" id="shipping">{{ $shippingCost == 0 ? 'Free' : '$' . number_format($shippingCost, 2) }}</span>
                        </div>
                        @if($subtotal < 125)
                        <p class="text-xs sm:text-sm text-gray-500 mt-2">
                            Spend ${{ number_format(125 - $subtotal, 2) }} more for free shipping
                        </p>
                        @endif
                        <div class="flex justify-between font-bold text-base sm:text-lg pt-2 border-t border-gray-300">
                            <span>Total:</span>
                            <span class="text-green-600" id="total">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary w-full mt-4">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
    @else
    <div class="text-center py-12">
        <p class="text-gray-500 text-lg mb-4">Your cart is empty.</p>
        <a href="{{ route('home') }}" class="btn-primary inline-block">Continue Shopping</a>
    </div>
    @endif
</div>

@push('scripts')
<script>
    async function updateCartQuantity(cartId, newQuantity) {
        if (newQuantity < 1) {
            removeCartItem(cartId);
            return;
        }

        try {
            const response = await fetch(`/api/cart/${cartId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ quantity: newQuantity })
            });

            if (response.ok) {
                const data = await response.json();
                location.reload(); // Reload to update totals
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to update quantity');
        }
    }

    async function removeCartItem(cartId) {
        if (!confirm('Remove this item from cart?')) return;

        try {
            const response = await fetch(`/api/cart/${cartId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            if (response.ok) {
                location.reload();
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to remove item');
        }
    }
</script>
@endpush
@endsection

