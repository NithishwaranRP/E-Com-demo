

<?php $__env->startSection('title', 'Track Your Order - Ekomart'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6">Track Your Order</h1>

    <!-- Order Tracking Form -->
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6 <?php echo e(isset($order) ? 'mb-6' : ''); ?>">
        <?php if(isset($order)): ?>
            <h3 class="text-lg font-semibold mb-4">Track Another Order</h3>
        <?php else: ?>
            <h2 class="text-xl font-bold mb-4">Enter Order Number</h2>
        <?php endif; ?>
        <form action="<?php echo e(route('order.tracking')); ?>" method="GET">
            <div class="mb-4">
                <label for="order_number" class="block text-sm font-medium mb-2">Order Number</label>
                <input type="text" 
                       id="order_number"
                       name="order_number" 
                       required 
                       class="input-field <?php $__errorArgs = ['order_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       placeholder="Enter your order number (e.g., ORD-XXXXXXXXXX)"
                       value="<?php echo e(old('order_number', request('order_number'))); ?>">
                <?php $__errorArgs = ['order_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button type="submit" class="btn-primary w-full">Track Order</button>
        </form>
    </div>

    <!-- Order Details -->
    <?php if(isset($order)): ?>
    <div class="max-w-4xl mx-auto">
        <!-- Order Status Timeline -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold mb-6">Order Status</h2>
            
            <!-- Status Timeline -->
            <div class="relative">
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                
                <!-- Pending -->
                <div class="relative flex items-start mb-8">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full <?php echo e(in_array($order->status, ['pending', 'processing', 'shipped', 'delivered']) ? 'bg-green-600' : 'bg-gray-300'); ?> text-white z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-6 mt-2">
                        <h3 class="text-lg font-semibold">Order Placed</h3>
                        <p class="text-sm text-gray-500"><?php echo e($order->created_at->format('F d, Y h:i A')); ?></p>
                    </div>
                </div>

                <!-- Processing -->
                <div class="relative flex items-start mb-8">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full <?php echo e(in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-green-600' : 'bg-gray-300'); ?> text-white z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-6 mt-2">
                        <h3 class="text-lg font-semibold">Processing</h3>
                        <p class="text-sm text-gray-500"><?php echo e(in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'Order is being prepared' : 'Waiting'); ?></p>
                    </div>
                </div>

                <!-- Shipped -->
                <div class="relative flex items-start mb-8">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full <?php echo e(in_array($order->status, ['shipped', 'delivered']) ? 'bg-green-600' : 'bg-gray-300'); ?> text-white z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                    </div>
                    <div class="ml-6 mt-2">
                        <h3 class="text-lg font-semibold">Shipped</h3>
                        <p class="text-sm text-gray-500"><?php echo e(in_array($order->status, ['shipped', 'delivered']) ? 'Order is on the way' : 'Waiting'); ?></p>
                    </div>
                </div>

                <!-- Delivered -->
                <div class="relative flex items-start">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full <?php echo e($order->status == 'delivered' ? 'bg-green-600' : 'bg-gray-300'); ?> text-white z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-6 mt-2">
                        <h3 class="text-lg font-semibold">Delivered</h3>
                        <p class="text-sm text-gray-500"><?php echo e($order->status == 'delivered' ? 'Order delivered successfully' : 'Pending'); ?></p>
                    </div>
                </div>

                <!-- Cancelled Status (if applicable) -->
                <?php if($order->status == 'cancelled'): ?>
                <div class="relative flex items-start mt-8">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full bg-red-600 text-white z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="ml-6 mt-2">
                        <h3 class="text-lg font-semibold text-red-600">Order Cancelled</h3>
                        <p class="text-sm text-gray-500">This order has been cancelled</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Order Details</h2>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Order Number</p>
                    <p class="font-semibold"><?php echo e($order->order_number); ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Order Date</p>
                    <p class="font-semibold"><?php echo e($order->created_at->format('F d, Y')); ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Payment Status</p>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                        <?php if($order->payment_status == 'paid'): ?> bg-green-100 text-green-800
                        <?php elseif($order->payment_status == 'failed'): ?> bg-red-100 text-red-800
                        <?php else: ?> bg-yellow-100 text-yellow-800
                        <?php endif; ?>">
                        <?php echo e(ucfirst($order->payment_status)); ?>

                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Amount</p>
                    <p class="font-semibold text-green-600">$<?php echo e(number_format($order->total, 2)); ?></p>
                </div>
            </div>

            <!-- Order Items -->
            <h3 class="font-bold mb-3">Items Ordered</h3>
            <div class="space-y-3">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-4 pb-3 border-b">
                    <img src="<?php echo e($item->product && $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/60'); ?>" 
                         alt="<?php echo e($item->product_name); ?>" 
                         class="w-16 h-16 object-cover rounded">
                    <div class="flex-1">
                        <h4 class="font-semibold"><?php echo e($item->product_name); ?></h4>
                        <p class="text-sm text-gray-500">Quantity: <?php echo e($item->quantity); ?> × $<?php echo e(number_format($item->price, 2)); ?></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">$<?php echo e(number_format($item->subtotal, 2)); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Shipping Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold mb-2">Contact</h3>
                    <p class="text-sm"><?php echo e($order->customer_name); ?></p>
                    <p class="text-sm"><?php echo e($order->customer_email); ?></p>
                    <p class="text-sm"><?php echo e($order->customer_phone); ?></p>
                </div>
                <div>
                    <h3 class="font-semibold mb-2">Address</h3>
                    <p class="text-sm"><?php echo e($order->shipping_address); ?></p>
                </div>
            </div>
        </div>

        <!-- Track Another Order -->
        <div class="mt-6 text-center">
            <a href="<?php echo e(route('order.tracking')); ?>" class="btn-secondary inline-block">Track Another Order</a>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\New folder\resources\views/order-tracking.blade.php ENDPATH**/ ?>