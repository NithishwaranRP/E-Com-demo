

<?php $__env->startSection('title', 'Dashboard - Admin'); ?>

<?php $__env->startSection('content'); ?>
<div>
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 mb-2">Total Products</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo e($stats['products']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 mb-2">Total Categories</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo e($stats['categories']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 mb-2">Total Orders</h3>
            <p class="text-3xl font-bold text-green-600"><?php echo e($stats['orders']); ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-gray-600 mb-2">Total Revenue</h3>
            <p class="text-3xl font-bold text-green-600">$<?php echo e(number_format($stats['revenue'], 2)); ?></p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\New folder\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>