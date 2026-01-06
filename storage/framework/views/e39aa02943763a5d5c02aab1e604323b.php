<?php $__env->startSection('title', 'Ekomart - Grocery Store'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Promotional Banner -->
    <div class="bg-gray-100 py-2">
        <div class="container mx-auto px-4">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-2 sm:gap-0">
                <a href="#product-listing" class="btn-secondary w-full sm:w-auto text-center">View Products</a>
                <a href="#product-listing" class="btn-primary w-full sm:w-auto flex items-center justify-center gap-2">
                    Get 30% Discount Now
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded">Sale</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Sliders Carousel -->
    <?php if($sliders->count() > 0): ?>
    <section class="relative bg-gray-50 py-4 sm:py-6">
        <div class="container mx-auto px-4">
            <div id="slider-carousel" class="relative overflow-hidden rounded-lg">
                <div class="slider-container flex transition-transform duration-500 ease-in-out" style="transform: translateX(0%)">
                    <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="slider-slide min-w-full" data-index="<?php echo e($index); ?>">
                        <div class="relative bg-gradient-to-r from-gray-800 to-gray-900 text-white rounded-lg overflow-hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8 items-center p-6 sm:p-8 md:p-12">
                                <div class="text-center md:text-left">
                                    <?php if($slider->subtitle): ?>
                                    <p class="text-green-400 text-sm sm:text-base mb-2 font-semibold"><?php echo e($slider->subtitle); ?></p>
                                    <?php endif; ?>
                                    <h2 class="text-responsive-2xl sm:text-3xl md:text-4xl font-bold mb-4"><?php echo e($slider->title); ?></h2>
                                    <?php if($slider->link): ?>
                                    <a href="<?php echo e($slider->link); ?>" class="btn-primary inline-block mt-4">
                                        Shop Now →
                                    </a>
                                    <?php else: ?>
                                    <a href="<?php echo e(route('shop.index')); ?>" class="btn-primary inline-block mt-4">
                                        Shop Now →
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <div class="relative">
                                    <img src="<?php echo e($slider->image ? asset('storage/' . $slider->image) : 'https://via.placeholder.com/600x300'); ?>" 
                                        alt="<?php echo e($slider->title); ?>" 
                                        class="w-full h-48 sm:h-64 md:h-80 object-cover rounded-lg">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <?php if($sliders->count() > 1): ?>
                <!-- Navigation Arrows -->
                <button id="slider-prev" class="absolute left-2 sm:left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 text-gray-800 p-2 rounded-full shadow-lg transition-all z-10">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="slider-next" class="absolute right-2 sm:right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 text-gray-800 p-2 rounded-full shadow-lg transition-all z-10">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
                
                <!-- Dots Indicator -->
                <div class="flex justify-center gap-2 mt-4">
                    <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="slider-dot w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-gray-300 hover:bg-green-600 transition-colors <?php echo e($index === 0 ? 'bg-green-600' : ''); ?>" 
                            data-slide="<?php echo e($index); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-gray-800 to-gray-900 text-white py-12 sm:py-16 lg:py-20">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 items-center">
                <div class="text-center md:text-left">
                    <div class="bg-green-600 inline-block px-3 sm:px-4 py-2 rounded-md mb-4">
                        <span class="text-xs sm:text-sm font-semibold">Get up to 30% off on your first $150 purchase</span>
                    </div>
                    <h1 class="text-responsive-3xl sm:text-4xl lg:text-5xl font-bold mb-4 sm:mb-6">Do not miss our amazing grocery deals</h1>
                    <a href="#product-listing" class="btn-primary inline-block">
                        Shop Now →
                    </a>
                </div>
                <div class="relative order-first md:order-last">
                    <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=600" alt="Grocery" class="rounded-lg w-full h-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-8 sm:py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-10 gap-3 sm:gap-4">
                <?php $__currentLoopData = $categories->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="category-filter-btn text-center p-3 sm:p-4 hover:bg-gray-50 rounded-lg cursor-pointer transition-all hover:scale-105 active:scale-95 group touch-manipulation" data-category="<?php echo e($category->id); ?>">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 bg-green-100 group-hover:bg-green-200 rounded-full flex items-center justify-center mx-auto mb-2 transition-colors">
                        <span class="text-xl sm:text-2xl"><?php echo e($category->icon ?? '📦'); ?></span>
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-gray-700 group-hover:text-green-600 transition-colors line-clamp-2"><?php echo e($category->name); ?></p>
                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-8 sm:py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 sm:gap-6">
                <div class="text-center p-4 sm:p-6 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold mb-1 sm:mb-2 text-sm sm:text-base">Wide Assortment</h3>
                    <p class="text-xs sm:text-sm text-gray-600">Orders $50 or more</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-sm">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold mb-2">Easy Return Policy</h3>
                    <p class="text-sm text-gray-600">Orders $50 or more</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-sm">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold mb-2">Best Prices & Offers</h3>
                    <p class="text-sm text-gray-600">Orders $50 or more</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-sm">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold mb-2">Support 24/7</h3>
                    <p class="text-sm text-gray-600">Orders $50 or more</p>
                </div>
                <div class="text-center p-6 bg-white rounded-lg shadow-sm">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold mb-2">Best Prices & Offers</h3>
                    <p class="text-sm text-gray-600">Orders $50 or more</p>
                </div>
            </div>
        </div>
    </section>

    <!-- All Products Section (Laravel Blade) -->
    <section id="product-listing" class="py-8 sm:py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8 gap-4 sm:gap-0">
                <h2 class="text-responsive-2xl sm:text-3xl font-bold">All Products</h2>
                
                <!-- Category Filter -->
                <div class="flex flex-wrap gap-2">
                    <a href="<?php echo e(route('home')); ?>" class="px-4 py-2 rounded-md text-sm font-semibold transition-colors <?php echo e(!$selectedCategory ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?>">
                        All
                    </a>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('home', ['category_id' => $category->id])); ?>" class="px-4 py-2 rounded-md text-sm font-semibold transition-colors <?php echo e($selectedCategory == $category->id ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?>">
                        <?php echo e($category->name); ?>

                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            
            <!-- Products Grid -->
            <?php if($products->count() > 0): ?>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-card group">
                    <div class="relative overflow-hidden">
                        <img src="<?php echo e($product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300'); ?>" 
                            alt="<?php echo e($product->name); ?>" 
                            class="w-full h-32 sm:h-40 md:h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                        <?php if($product->sale_price): ?>
                        <span class="absolute top-1 left-1 sm:top-2 sm:left-2 bg-green-600 text-white px-1.5 sm:px-2 py-0.5 sm:py-1 rounded text-[10px] sm:text-xs font-semibold z-10">
                            <?php echo e($product->discount_percentage); ?>% Off
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="p-2 sm:p-4">
                        <p class="text-xs sm:text-sm text-gray-500 mb-1 line-clamp-1"><?php echo e($product->category->name ?? 'Grocery'); ?></p>
                        <h3 class="font-semibold mb-1 sm:mb-2 text-xs sm:text-sm md:text-base line-clamp-2"><?php echo e($product->name); ?></h3>
                        <p class="text-[10px] sm:text-xs text-gray-500 mb-2"><?php echo e($product->weight ?? '500g Pack'); ?></p>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-0 mb-3">
                            <div>
                                <?php if($product->sale_price): ?>
                                <span class="text-sm sm:text-base lg:text-lg font-bold text-green-600">
                                    $<?php echo e(number_format($product->sale_price, 2)); ?>

                                </span>
                                <span class="text-xs sm:text-sm text-gray-400 line-through ml-1 sm:ml-2">
                                    $<?php echo e(number_format($product->price, 2)); ?>

                                </span>
                                <?php else: ?>
                                <span class="text-sm sm:text-base lg:text-lg font-bold text-green-600">
                                    $<?php echo e(number_format($product->price, 2)); ?>

                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Quantity Controls with Add to Cart -->
                        <div class="flex items-center gap-2">
                            <div class="flex items-center border border-gray-300 rounded-md overflow-hidden flex-1">
                                <button type="button" onclick="updateQuantity(<?php echo e($product->id); ?>, -1)" class="quantity-btn px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold transition-colors">
                                    -
                                </button>
                                <input type="number" id="qty-<?php echo e($product->id); ?>" value="1" min="1" class="quantity-input w-12 sm:w-16 text-center text-sm sm:text-base border-0 focus:outline-none focus:ring-0" readonly>
                                <button type="button" onclick="updateQuantity(<?php echo e($product->id); ?>, 1)" class="quantity-btn px-2 sm:px-3 py-1.5 sm:py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold transition-colors">
                                    +
                                </button>
                            </div>
                            <button type="button" onclick="addToCart(<?php echo e($product->id); ?>)" class="btn-primary flex-1 px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm">
                                Add
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <!-- Pagination -->
            <div class="mt-6">
                <?php echo e($products->links()); ?>

            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">No products found.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Slider Carousel Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sliderContainer = document.querySelector('.slider-container');
        const slides = document.querySelectorAll('.slider-slide');
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        const dots = document.querySelectorAll('.slider-dot');
        
        if (!sliderContainer || slides.length <= 1) return;
        
        let currentSlide = 0;
        const totalSlides = slides.length;
        
        function goToSlide(index) {
            currentSlide = index;
            sliderContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            // Update dots
            dots.forEach((dot, i) => {
                if (i === currentSlide) {
                    dot.classList.add('bg-green-600');
                    dot.classList.remove('bg-gray-300');
                } else {
                    dot.classList.remove('bg-green-600');
                    dot.classList.add('bg-gray-300');
                }
            });
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            goToSlide(currentSlide);
        }
        
        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            goToSlide(currentSlide);
        }
        
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => goToSlide(index));
        });
        
        // Auto-play slider (optional - changes every 5 seconds)
        let autoPlayInterval = setInterval(nextSlide, 5000);
        
        // Pause on hover
        const carousel = document.getElementById('slider-carousel');
        if (carousel) {
            carousel.addEventListener('mouseenter', () => clearInterval(autoPlayInterval));
            carousel.addEventListener('mouseleave', () => {
                autoPlayInterval = setInterval(nextSlide, 5000);
            });
        }

    });

    // Quantity Controls
    function updateQuantity(productId, change) {
        const input = document.getElementById('qty-' + productId);
        let currentQty = parseInt(input.value) || 1;
        let newQty = currentQty + change;
        
        if (newQty < 1) newQty = 1;
        input.value = newQty;
    }

    // Add to Cart
    async function addToCart(productId) {
        const quantity = parseInt(document.getElementById('qty-' + productId).value) || 1;
        const btn = event.target;
        const originalText = btn.textContent;
        
        btn.disabled = true;
        btn.textContent = 'Adding...';
        
        try {
            const response = await fetch('/api/cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            });
            
            const data = await response.json();
            
            if (response.ok) {
                btn.textContent = '✓ Added!';
                btn.classList.add('bg-green-700');
                
                // Update cart count
                updateCartCount();
                
                // Show notification
                showCartNotification();
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('bg-green-700');
                    btn.disabled = false;
                }, 2000);
            } else {
                alert(data.message || 'Failed to add product to cart');
                btn.textContent = originalText;
                btn.disabled = false;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to add product to cart');
            btn.textContent = originalText;
            btn.disabled = false;
        }
    }

    // Update Cart Count
    async function updateCartCount() {
        try {
            const response = await fetch('/api/cart');
            const data = await response.json();
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = data.count || 0;
            }
        } catch (error) {
            console.error('Error updating cart count:', error);
        }
    }

    // Show Cart Notification
    function showCartNotification() {
        const existing = document.getElementById('cart-notification');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.id = 'cart-notification';
        notification.className = 'fixed top-20 right-4 bg-white border border-gray-200 rounded-lg shadow-xl p-4 z-50 max-w-sm animate-slide-in';
        notification.style.transition = 'all 0.3s ease-out';
        
        notification.innerHTML = `
            <div class="flex items-center gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900">Product added to cart!</p>
                    <p class="text-xs text-gray-500 mt-1">Cart updated successfully</p>
                </div>
                <button type="button" onclick="this.closest('#cart-notification').remove()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mt-3 flex gap-2">
                <a href="/checkout" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                    View Cart
                </a>
                <button type="button" onclick="this.closest('#cart-notification').remove()" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                    Continue
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateCartCount();
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\New folder\resources\views/home.blade.php ENDPATH**/ ?>