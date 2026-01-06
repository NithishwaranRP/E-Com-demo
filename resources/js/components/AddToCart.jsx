import React, { useState } from 'react';
import { apiService } from '../services/api';

const AddToCart = ({ productId, redirectToCart = false }) => {
    const [loading, setLoading] = useState(false);
    const [added, setAdded] = useState(false);

    const handleAddToCart = async () => {
        setLoading(true);
        try {
            const result = await apiService.addToCart(productId, 1);
            if (result.success && result.fromBackend) {
                setAdded(true);
                updateCartCount();
                
                // Show success notification
                showCartNotification();
                
                // Redirect to cart if enabled
                if (redirectToCart) {
                    setTimeout(() => {
                        window.location.href = '/checkout';
                    }, 1000);
                } else {
                    setTimeout(() => setAdded(false), 2000);
                }
            } else {
                alert(result.message || 'Cart functionality will be available when backend is ready.');
            }
        } catch (error) {
            console.error('Error adding to cart:', error);
            alert('Failed to add product to cart');
        } finally {
            setLoading(false);
        }
    };

    const showCartNotification = () => {
        // Remove existing notification if any
        const existing = document.getElementById('cart-notification');
        if (existing) {
            existing.remove();
        }

        // Create notification
        const notification = document.createElement('div');
        notification.id = 'cart-notification';
        notification.className = 'fixed top-20 right-4 bg-white border border-gray-200 rounded-lg shadow-xl p-4 z-50 max-w-sm animate-slide-in';
        notification.style.transition = 'all 0.3s ease-out';
        
        const closeNotification = () => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        };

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
                <button type="button" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="mt-3 flex gap-2">
                <a href="/checkout" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                    View Cart
                </a>
                <button type="button" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                    Continue Shopping
                </button>
            </div>
        `;

        // Add event listeners
        const closeBtn = notification.querySelector('button[type="button"]');
        const continueBtn = notification.querySelectorAll('button[type="button"]')[1];
        
        if (closeBtn) {
            closeBtn.addEventListener('click', closeNotification);
        }
        if (continueBtn) {
            continueBtn.addEventListener('click', closeNotification);
        }

        document.body.appendChild(notification);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                closeNotification();
            }
        }, 5000);
    };

    const updateCartCount = async () => {
        try {
            const result = await apiService.getCart();
            const countElement = document.getElementById('cart-count');
            if (countElement) {
                countElement.textContent = result.count || 0;
            }
            // Dispatch event for other components
            window.dispatchEvent(new Event('cartUpdated'));
        } catch (error) {
            console.error('Error updating cart count:', error);
        }
    };

    return (
        <button
            onClick={handleAddToCart}
            disabled={loading || added}
            className={`flex-1 px-2 sm:px-4 py-1.5 sm:py-2 rounded-md text-xs sm:text-sm font-semibold transition-all active:scale-95 min-h-[44px] ${
                added
                    ? 'bg-green-700 text-white cursor-default'
                    : 'bg-green-600 hover:bg-green-700 text-white'
            } ${loading ? 'opacity-50 cursor-not-allowed' : ''}`}
        >
            {loading ? 'Adding...' : added ? '✓ Added!' : 'Add to Cart'}
        </button>
    );
};

export default AddToCart;

