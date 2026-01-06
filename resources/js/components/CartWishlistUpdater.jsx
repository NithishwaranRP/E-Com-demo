import React, { useEffect } from 'react';
import { apiService } from '../services/api';

const CartWishlistUpdater = () => {
    useEffect(() => {
        const updateCounts = async () => {
            try {
                // Update cart count
                const cartResult = await apiService.getCart();
                const cartCountElement = document.getElementById('cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = cartResult.count || 0;
                }

                // Update wishlist count
                const wishlistResult = await apiService.getWishlist();
                const wishlistCountElement = document.getElementById('wishlist-count');
                if (wishlistCountElement) {
                    wishlistCountElement.textContent = wishlistResult.count || 0;
                }
            } catch (error) {
                console.error('Error updating counts:', error);
            }
        };

        // Update on mount
        updateCounts();

        // Update every 5 seconds (for cross-tab sync)
        const interval = setInterval(updateCounts, 5000);

        // Listen for custom events from other components
        const handleCartUpdate = () => {
            setTimeout(updateCounts, 500); // Small delay to ensure backend processed
        };

        window.addEventListener('cartUpdated', handleCartUpdate);
        window.addEventListener('wishlistUpdated', handleCartUpdate);

        return () => {
            clearInterval(interval);
            window.removeEventListener('cartUpdated', handleCartUpdate);
            window.removeEventListener('wishlistUpdated', handleCartUpdate);
        };
    }, []);

    return null; // This component doesn't render anything
};

export default CartWishlistUpdater;

