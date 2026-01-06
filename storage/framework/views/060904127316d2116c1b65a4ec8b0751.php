<!-- Top Green Bar -->
<div class="bg-green-600 text-white py-2 hidden sm:block">
    <div class="container mx-auto px-4">
        <div class="flex flex-col sm:flex-row justify-between items-center text-xs sm:text-sm gap-2 sm:gap-0">
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4">
                <span class="text-center sm:text-left">FREE delivery on orders over $125!</span>
            </div>
            <div class="text-center sm:text-right">
                <span>Need help? Call Us: <a href="tel:+258326821485" class="font-semibold hover:underline">+258 3268 21485</a></span>
            </div>
        </div>
    </div>
</div>

<!-- Second White Bar - Removed to simplify -->

<!-- Main Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-2 sm:px-4 py-3 sm:py-4">
        <div class="flex items-center justify-between gap-2 sm:gap-4">
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden icon-btn hover:bg-gray-100 text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-green-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-lg sm:text-xl">E</span>
                </div>
                <span class="text-lg sm:text-2xl font-bold text-gray-800 hidden sm:inline">EKOMART</span>
            </a>
            
            
            <!-- Search Bar -->
            <form action="<?php echo e(route('home')); ?>" method="GET" class="flex-1 max-w-2xl mx-2 sm:mx-4 md:mx-8">
                <div class="relative">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search for products..." 
                        class="input-field pr-20 sm:pr-24 text-sm sm:text-base">
                    <button type="submit" class="absolute right-1 sm:right-2 top-1/2 transform -translate-y-1/2 bg-green-600 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-md hover:bg-green-700 transition-colors text-xs sm:text-sm font-medium">
                        <span class="hidden sm:inline">Search</span>
                        <svg class="w-4 h-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
            </form>
            
            <!-- Right Icons -->
            <div class="flex items-center gap-2 sm:gap-4 lg:gap-6">
                <a href="<?php echo e(route('admin.login')); ?>" class="icon-btn hover:bg-gray-100 text-gray-700 hover:text-green-600 transition-colors group flex-col hidden sm:flex">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-xs mt-0.5 hidden lg:block">Account</span>
                </a>
                
                <div class="relative group">
                    <a href="<?php echo e(route('home')); ?>#product-listing" class="icon-btn hover:bg-gray-100 text-gray-700 hover:text-green-600 transition-colors flex-col">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="text-xs mt-0.5 hidden lg:block">Wishlist</span>
                        <span class="absolute -top-0.5 -right-0.5 sm:-top-1 sm:-right-1 bg-green-600 text-white text-xs rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center text-[10px] sm:text-xs" id="wishlist-count">0</span>
                    </a>
                </div>
                
                <div class="relative group">
                    <a href="<?php echo e(route('checkout')); ?>" class="icon-btn hover:bg-gray-100 text-gray-700 hover:text-green-600 transition-colors flex-col">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="text-xs mt-0.5 hidden lg:block">Cart</span>
                        <span class="absolute -top-0.5 -right-0.5 sm:-top-1 sm:-right-1 bg-green-600 text-white text-xs rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center text-[10px] sm:text-xs" id="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Navigation Menu - Desktop -->
<nav class="bg-white border-b border-gray-200 hidden lg:block">
    <div class="container mx-auto px-4">
        <ul class="flex items-center gap-6 xl:gap-8 py-3">
            <li><a href="<?php echo e(route('home')); ?>" class="text-gray-700 hover:text-green-600 font-medium transition-colors py-2 <?php echo e(request()->routeIs('home') ? 'text-green-600 border-b-2 border-green-600' : ''); ?>">Home</a></li>
            <li><a href="<?php echo e(route('order.tracking')); ?>" class="text-gray-700 hover:text-green-600 font-medium transition-colors py-2 <?php echo e(request()->routeIs('order.tracking') || request()->routeIs('order.track') ? 'text-green-600 border-b-2 border-green-600' : ''); ?>">Track Order</a></li>
            <li><a href="<?php echo e(route('about')); ?>" class="text-gray-700 hover:text-green-600 font-medium transition-colors py-2 <?php echo e(request()->routeIs('about') ? 'text-green-600 border-b-2 border-green-600' : ''); ?>">About</a></li>
            <li><a href="<?php echo e(route('contact')); ?>" class="text-gray-700 hover:text-green-600 font-medium transition-colors py-2 <?php echo e(request()->routeIs('contact') ? 'text-green-600 border-b-2 border-green-600' : ''); ?>">Contact</a></li>
        </ul>
    </div>
</nav>

<!-- Mobile Menu -->
<div id="mobile-menu" class="mobile-menu mobile-menu-hidden lg:hidden">
    <div class="p-4">
        <div class="flex justify-between items-center mb-6">
            <span class="text-xl font-bold text-gray-800">Menu</span>
            <button id="mobile-menu-close" class="icon-btn hover:bg-gray-100 text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <nav class="space-y-2">
            <a href="<?php echo e(route('home')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 rounded-md transition-colors font-medium <?php echo e(request()->routeIs('home') ? 'bg-green-50 text-green-600' : ''); ?>">Home</a>
            <a href="<?php echo e(route('order.tracking')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 rounded-md transition-colors font-medium <?php echo e(request()->routeIs('order.tracking') || request()->routeIs('order.track') ? 'bg-green-50 text-green-600' : ''); ?>">Track Order</a>
            <a href="<?php echo e(route('about')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 rounded-md transition-colors font-medium <?php echo e(request()->routeIs('about') ? 'bg-green-50 text-green-600' : ''); ?>">About</a>
            <a href="<?php echo e(route('contact')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 rounded-md transition-colors font-medium <?php echo e(request()->routeIs('contact') ? 'bg-green-50 text-green-600' : ''); ?>">Contact</a>
            <a href="<?php echo e(route('checkout')); ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 hover:text-green-600 rounded-md transition-colors font-medium">Cart</a>
        </nav>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('mobile-menu-hidden');
            mobileMenu.classList.add('mobile-menu-visible');
            document.body.style.overflow = 'hidden';
        });
    }
    
    if (mobileMenuClose && mobileMenu) {
        mobileMenuClose.addEventListener('click', () => {
            mobileMenu.classList.add('mobile-menu-hidden');
            mobileMenu.classList.remove('mobile-menu-visible');
            document.body.style.overflow = '';
        });
    }
    
    // Close menu when clicking outside
    if (mobileMenu) {
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu) {
                mobileMenu.classList.add('mobile-menu-hidden');
                mobileMenu.classList.remove('mobile-menu-visible');
                document.body.style.overflow = '';
            }
        });
    }

</script>
<?php $__env->stopPush(); ?>

<?php /**PATH D:\New folder\resources\views/partials/header.blade.php ENDPATH**/ ?>