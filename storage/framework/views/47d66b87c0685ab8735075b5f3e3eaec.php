<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin - Ekomart'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white">
            <div class="p-4">
                <h1 class="text-2xl font-bold">Ekomart Admin</h1>
            </div>
            <nav class="mt-8">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-4 py-2 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-gray-700' : ''); ?>">
                    Dashboard
                </a>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="block px-4 py-2 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.products.*') ? 'bg-gray-700' : ''); ?>">
                    Products
                </a>
                <a href="<?php echo e(route('admin.categories.index')); ?>" class="block px-4 py-2 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.categories.*') ? 'bg-gray-700' : ''); ?>">
                    Categories
                </a>
                <a href="<?php echo e(route('admin.sliders.index')); ?>" class="block px-4 py-2 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.sliders.*') ? 'bg-gray-700' : ''); ?>">
                    Sliders
                </a>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="block px-4 py-2 hover:bg-gray-700 <?php echo e(request()->routeIs('admin.orders.*') ? 'bg-gray-700' : ''); ?>">
                    Orders
                </a>
            </nav>
            <div class="absolute bottom-4 left-4 right-4">
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 px-4 py-2 rounded-md">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-8">
                <?php if(session('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if(isset($errors) && $errors->any()): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
</body>
</html>

<?php /**PATH D:\New folder\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>