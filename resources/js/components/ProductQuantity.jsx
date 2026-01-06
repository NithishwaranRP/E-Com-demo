import React, { useState, useEffect } from 'react';
import { apiService } from '../services/api';

const ProductQuantity = ({ productId }) => {
    const [quantity, setQuantity] = useState(0);
    const [loading, setLoading] = useState(false);
    const [cartItemId, setCartItemId] = useState(null);

    useEffect(() => {
        checkCartQuantity();
    }, [productId]);

    const checkCartQuantity = async () => {
        try {
            const result = await apiService.getCart();
            if (result.fromBackend && result.carts) {
                const cartItem = result.carts.find(item => item.product_id === productId);
                if (cartItem) {
                    setQuantity(cartItem.quantity);
                    setCartItemId(cartItem.id);
                } else {
                    setQuantity(0);
                    setCartItemId(null);
                }
            }
        } catch (error) {
            console.error('Error checking cart:', error);
        }
    };

    const handleAdd = async () => {
        setLoading(true);
        try {
            if (quantity === 0) {
                // Add new item to cart
                const result = await apiService.addToCart(productId, 1);
                if (result.success && result.fromBackend) {
                    await checkCartQuantity();
                    updateCartCount();
                    showCartNotification();
                }
            } else {
                // Update existing item
                if (cartItemId) {
                    const result = await apiService.updateCart(cartItemId, quantity + 1);
                    if (result.success && result.fromBackend) {
                        setQuantity(quantity + 1);
                        updateCartCount();
                    }
                }
            }
        } catch (error) {
            console.error('Error updating cart:', error);
        } finally {
            setLoading(false);
        }
    };

    const handleSubtract = async () => {
        if (quantity <= 0) return;
        
        setLoading(true);
        try {
            if (quantity === 1) {
                // Remove from cart
                if (cartItemId) {
                    const result = await apiService.removeFromCart(cartItemId);
                    if (result.success && result.fromBackend) {
                        setQuantity(0);
                        setCartItemId(null);
                        updateCartCount();
                    }
                }
            } else {
                // Decrease quantity
                if (cartItemId) {
                    const result = await apiService.updateCart(cartItemId, quantity - 1);
                    if (result.success && result.fromBackend) {
                        setQuantity(quantity - 1);
                        updateCartCount();
                    }
                }
            }
        } catch (error) {
            console.error('Error updating cart:', error);
        } finally {
            setLoading(false);
        }
    };

    const updateCartCount = async () => {
        try {
            const result = await apiService.getCart();
            const countElement = document.getElementById('cart-count');
            if (countElement) {
                countElement.textContent = result.count || 0;
            }
            window.dispatchEvent(new Event('cartUpdated'));
        } catch (error) {
            console.error('Error updating cart count:', error);
        }
    };

    const showCartNotification = () => {
        const existing = document.getElementById('cart-notification');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.id = 'cart-notification';
        notification.className = 'fixed top-20 right-4 bg-white border border-gray-200 rounded-lg shadow-xl p-4 z-50 max-w-sm animate-slide-in';
        notification.style.transition = 'all 0.3s ease-out';
        
        const closeNotification = () => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) notification.remove();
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

        const closeBtn = notification.querySelector('button[type="button"]');
        const continueBtn = notification.querySelectorAll('button[type="button"]')[1];
        
        if (closeBtn) closeBtn.addEventListener('click', closeNotification);
        if (continueBtn) continueBtn.addEventListener('click', closeNotification);

        document.body.appendChild(notification);
        setTimeout(() => {
            if (notification.parentNode) closeNotification();
        }, 5000);
    };

    return (
        <div className="flex items-center gap-2 w-full">
            <button
                onClick={handleSubtract}
                disabled={loading || quantity === 0}
                className="w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                -
            </button>
            <span className="w-10 sm:w-12 text-center text-sm sm:text-base font-semibold">
                {quantity}
            </span>
            <button
                onClick={handleAdd}
                disabled={loading}
                className="w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed bg-green-600 text-white hover:bg-green-700 border-green-600"
            >
                +
            </button>
        </div>
    );
};

export default ProductQuantity;

