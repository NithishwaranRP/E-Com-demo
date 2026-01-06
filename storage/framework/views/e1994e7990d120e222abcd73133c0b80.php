<?php $__env->startSection('title', 'Checkout - Ekomart'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-2 sm:px-4 py-4 sm:py-8">
    <h1 class="text-responsive-2xl sm:text-3xl font-bold mb-4 sm:mb-6">Checkout</h1>
    
    <?php if($carts->count() > 0): ?>
    <form action="<?php echo e(route('checkout.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
            <!-- Order Items -->
            <div class="order-2 lg:order-1">
                <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Order Items</h2>
                <div class="space-y-3 sm:space-y-4">
                    <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($cart->product): ?>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-3 sm:p-4 border border-gray-200 rounded-lg">
                        <img 
                            src="<?php echo e($cart->product->image ? asset('storage/' . $cart->product->image) : 'https://via.placeholder.com/100'); ?>" 
                            alt="<?php echo e($cart->product->name); ?>"
                            class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-sm sm:text-base line-clamp-2"><?php echo e($cart->product->name); ?></h3>
                            <p class="text-xs sm:text-sm text-gray-500 mb-1">
                                <?php echo e($cart->product->category->name ?? 'Grocery'); ?> • <?php echo e($cart->product->weight ?? '500g Pack'); ?>

                            </p>
                            <p class="text-xs sm:text-sm text-gray-600 font-medium">
                                <?php if($cart->product->sale_price): ?>
                                <span class="text-green-600">$<?php echo e(number_format($cart->product->sale_price, 2)); ?></span>
                                <span class="text-gray-400 line-through ml-1">$<?php echo e(number_format($cart->product->price, 2)); ?></span>
                                <?php else: ?>
                                <span class="text-green-600">$<?php echo e(number_format($cart->product->price, 2)); ?></span>
                                <?php endif; ?>
                                <span class="text-gray-500 ml-2">each</span>
                            </p>
                            <div class="flex items-center gap-2 mt-2">
                                <button type="button" onclick="updateCartQuantity(<?php echo e($cart->id); ?>, <?php echo e($cart->quantity - 1); ?>)" class="quantity-btn w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold">
                                    -
                                </button>
                                <span class="w-10 sm:w-12 text-center text-sm sm:text-base font-semibold" id="qty-display-<?php echo e($cart->id); ?>"><?php echo e($cart->quantity); ?></span>
                                <button type="button" onclick="updateCartQuantity(<?php echo e($cart->id); ?>, <?php echo e($cart->quantity + 1); ?>)" class="quantity-btn w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold">
                                    +
                                </button>
                                <button type="button" onclick="removeCartItem(<?php echo e($cart->id); ?>)" class="ml-2 sm:ml-4 text-red-600 hover:text-red-700 text-xs sm:text-sm font-medium">
                                    Remove
                                </button>
                            </div>
                        </div>
                        <div class="text-right sm:text-left w-full sm:w-auto">
                            <p class="font-bold text-sm sm:text-base" id="price-<?php echo e($cart->id); ?>">
                                $<?php echo e(number_format(($cart->product->final_price ?? $cart->product->price ?? 0) * $cart->quantity, 2)); ?>

                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Checkout Form -->
            <div class="order-1 lg:order-2">
                <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Shipping Information</h2>
                <div class="space-y-3 sm:space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Full Name *</label>
                        <input type="text" name="customer_name" required class="input-field" value="<?php echo e(old('customer_name')); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email *</label>
                        <input type="email" name="customer_email" required class="input-field" value="<?php echo e(old('customer_email')); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Phone *</label>
                        <input type="tel" name="customer_phone" required class="input-field" value="<?php echo e(old('customer_phone')); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Shipping Address *</label>
                        <textarea name="shipping_address" required rows="3" class="input-field"><?php echo e(old('shipping_address')); ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Billing Address</label>
                        <textarea name="billing_address" rows="3" class="input-field"><?php echo e(old('billing_address')); ?></textarea>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="mt-4 sm:mt-6 p-4 bg-gray-50 rounded-lg sticky top-20">
                    <h3 class="font-bold mb-3 text-base sm:text-lg">Order Summary</h3>
                    <div class="space-y-2 text-sm sm:text-base">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="font-semibold" id="subtotal">$<?php echo e(number_format($subtotal, 2)); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping:</span>
                            <span class="font-semibold" id="shipping"><?php echo e($shippingCost == 0 ? 'Free' : '$' . number_format($shippingCost, 2)); ?></span>
                        </div>
                        <?php if($subtotal < 125): ?>
                        <p class="text-xs sm:text-sm text-gray-500 mt-2">
                            Spend $<?php echo e(number_format(125 - $subtotal, 2)); ?> more for free shipping
                        </p>
                        <?php endif; ?>
                        <div class="flex justify-between font-bold text-base sm:text-lg pt-2 border-t border-gray-300">
                            <span>Total:</span>
                            <span class="text-green-600" id="total">$<?php echo e(number_format($total, 2)); ?></span>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary w-full mt-4">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
    <?php else: ?>
    <div class="text-center py-12">
        <p class="text-gray-500 text-lg mb-4">Your cart is empty.</p>
        <a href="<?php echo e(route('home')); ?>" class="btn-primary inline-block">Continue Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\New folder\resources\views/checkout.blade.php ENDPATH**/ ?>