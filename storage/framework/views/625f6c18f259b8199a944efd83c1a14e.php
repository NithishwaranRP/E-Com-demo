<footer class="bg-gray-900 text-white mt-12 sm:mt-16">
    <div class="container mx-auto px-4 py-8 sm:py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <!-- About Company -->
            <div>
                <h3 class="text-xl font-bold mb-4">About Company</h3>
                <p class="text-gray-400 mb-4">Have Question? Call Us 24/7</p>
                <p class="text-green-500 font-semibold mb-4">+258 3692 2569</p>
                <div class="text-gray-400 text-sm space-y-1">
                    <p>Monday - Friday: 8:00am - 6:00pm</p>
                    <p>Saturday: 8:00am - 6:00pm</p>
                    <p>Sunday: Service Close</p>
                </div>
            </div>
            
            <!-- Our Stores -->
            <div>
                <h3 class="text-xl font-bold mb-4">Our Stores</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Delivery Information</a></li>
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors">Terms & Conditions</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Support Center</a></li>
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors">Careers</a></li>
                </ul>
            </div>
            
            <!-- Shop Categories -->
            <div>
                <h3 class="text-xl font-bold mb-4">Shop Categories</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="<?php echo e(route('about')); ?>" class="hover:text-white transition-colors">Information</a></li>
                    <li><a href="<?php echo e(route('about')); ?>" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="<?php echo e(route('shop.index')); ?>" class="hover:text-white transition-colors">Shop Now</a></li>
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-white transition-colors">Nest Stories</a></li>
                </ul>
            </div>
            
            <!-- Useful Links -->
            <div>
                <h3 class="text-xl font-bold mb-4">Useful Links</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Cancellation & Returns</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Report Infringement</a></li>
                    <li><a href="<?php echo e(route('checkout')); ?>" class="hover:text-white transition-colors">Payments</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Shipping</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">FAQ</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Newsletter -->
        <div class="mt-6 sm:mt-8 pt-6 sm:pt-8 border-t border-gray-800 sm:col-span-2 lg:col-span-4">
            <div class="max-w-md mx-auto lg:mx-0">
                <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Our Newsletter</h3>
                <p class="text-gray-400 mb-4 text-sm sm:text-base">Subscribe to the mailing list to receive updates on the new arrivals and other discounts</p>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="email" placeholder="Enter your email" 
                        class="input-field bg-gray-800 border-gray-700 text-white placeholder-gray-400">
                    <button class="btn-primary whitespace-nowrap">
                        Subscribe
                    </button>
                </div>
                <label class="flex items-center gap-2 mt-2 text-xs sm:text-sm text-gray-400 cursor-pointer">
                    <input type="checkbox" class="rounded w-4 h-4">
                    <span>I would like to receive news and special offer</span>
                </label>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="mt-6 sm:mt-8 pt-6 sm:pt-8 border-t border-gray-800 flex flex-col sm:flex-row justify-between items-center gap-4 sm:col-span-2 lg:col-span-4">
            <p class="text-gray-400 text-xs sm:text-sm text-center sm:text-left">Copyright 2025 © Ekomart. All rights reserved.</p>
            <div class="flex items-center gap-3 sm:gap-4">
                <span class="text-gray-400 text-xs sm:text-sm">Follow Us:</span>
                <a href="#" class="hover:text-green-500 transition-colors text-sm sm:text-base">Facebook</a>
                <a href="#" class="hover:text-green-500 transition-colors text-sm sm:text-base">Twitter</a>
                <a href="#" class="hover:text-green-500 transition-colors text-sm sm:text-base">Instagram</a>
            </div>
        </div>
    </div>
</footer>

<?php /**PATH D:\New folder\resources\views/partials/footer.blade.php ENDPATH**/ ?>