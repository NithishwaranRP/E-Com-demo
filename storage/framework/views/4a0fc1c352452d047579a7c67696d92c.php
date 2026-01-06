

<?php $__env->startSection('title', 'Order Details - ' . $order->order_number); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Order Details</h1>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn-secondary">Back to Orders</a>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2">
            <!-- Order Info -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Order #<?php echo e($order->order_number); ?></h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Order Date</p>
                        <p class="font-medium"><?php echo e($order->created_at->format('F d, Y h:i A')); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Order Status</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            <?php if($order->status == 'delivered'): ?> bg-green-100 text-green-800
                            <?php elseif($order->status == 'shipped'): ?> bg-blue-100 text-blue-800
                            <?php elseif($order->status == 'processing'): ?> bg-yellow-100 text-yellow-800
                            <?php elseif($order->status == 'cancelled'): ?> bg-red-100 text-red-800
                            <?php else: ?> bg-gray-100 text-gray-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst($order->status)); ?>

                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Payment Status</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            <?php if($order->payment_status == 'paid'): ?> bg-green-100 text-green-800
                            <?php elseif($order->payment_status == 'failed'): ?> bg-red-100 text-red-800
                            <?php elseif($order->payment_status == 'refunded'): ?> bg-purple-100 text-purple-800
                            <?php else: ?> bg-gray-100 text-gray-800
                            <?php endif; ?>">
                            <?php echo e(ucfirst($order->payment_status)); ?>

                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Order Items</h2>
                <div class="space-y-4">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-4 pb-4 border-b">
                        <img src="<?php echo e($item->product && $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/80'); ?>" 
                             alt="<?php echo e($item->product_name); ?>" 
                             class="w-20 h-20 object-cover rounded">
                        <div class="flex-1">
                            <h3 class="font-semibold"><?php echo e($item->product_name); ?></h3>
                            <p class="text-sm text-gray-500">Quantity: <?php echo e($item->quantity); ?></p>
                            <p class="text-sm text-gray-500">Price: $<?php echo e(number_format($item->price, 2)); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold">$<?php echo e(number_format($item->subtotal, 2)); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Order Totals -->
                <div class="mt-6 space-y-2">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span class="font-semibold">$<?php echo e(number_format($order->subtotal, 2)); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Shipping:</span>
                        <span class="font-semibold"><?php echo e($order->shipping_cost > 0 ? '$' . number_format($order->shipping_cost, 2) : 'Free'); ?></span>
                    </div>
                    <?php if($order->discount > 0): ?>
                    <div class="flex justify-between text-green-600">
                        <span>Discount:</span>
                        <span class="font-semibold">-$<?php echo e(number_format($order->discount, 2)); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-lg font-bold pt-2 border-t">
                        <span>Total:</span>
                        <span class="text-green-600">$<?php echo e(number_format($order->total, 2)); ?></span>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Customer Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-semibold mb-2">Contact Details</h3>
                        <p class="text-sm"><strong>Name:</strong> <?php echo e($order->customer_name); ?></p>
                        <p class="text-sm"><strong>Email:</strong> <?php echo e($order->customer_email); ?></p>
                        <p class="text-sm"><strong>Phone:</strong> <?php echo e($order->customer_phone); ?></p>
                    </div>
                    <div>
                        <h3 class="font-semibold mb-2">Shipping Address</h3>
                        <p class="text-sm"><?php echo e($order->shipping_address); ?></p>
                    </div>
                    <?php if($order->billing_address && $order->billing_address != $order->shipping_address): ?>
                    <div>
                        <h3 class="font-semibold mb-2">Billing Address</h3>
                        <p class="text-sm"><?php echo e($order->billing_address); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Status Management -->
        <div class="lg:col-span-1">
            <!-- Update Order Status -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Update Order Status</h2>
                <form action="<?php echo e(route('admin.orders.update-status', $order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Order Status</label>
                        <select name="status" class="input-field" required>
                            <option value="pending" <?php echo e($order->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="processing" <?php echo e($order->status == 'processing' ? 'selected' : ''); ?>>Processing</option>
                            <option value="shipped" <?php echo e($order->status == 'shipped' ? 'selected' : ''); ?>>Shipped</option>
                            <option value="delivered" <?php echo e($order->status == 'delivered' ? 'selected' : ''); ?>>Delivered</option>
                            <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full">Update Status</button>
                </form>
            </div>

            <!-- Update Payment Status -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Update Payment Status</h2>
                <form action="<?php echo e(route('admin.orders.update-payment-status', $order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Payment Status</label>
                        <select name="payment_status" class="input-field" required>
                            <option value="pending" <?php echo e($order->payment_status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="paid" <?php echo e($order->payment_status == 'paid' ? 'selected' : ''); ?>>Paid</option>
                            <option value="failed" <?php echo e($order->payment_status == 'failed' ? 'selected' : ''); ?>>Failed</option>
                            <option value="refunded" <?php echo e($order->payment_status == 'refunded' ? 'selected' : ''); ?>>Refunded</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full">Update Payment</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\New folder\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>