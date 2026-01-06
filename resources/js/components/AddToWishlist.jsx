import React, { useState, useEffect } from 'react';
import { apiService } from '../services/api';

const AddToWishlist = ({ productId }) => {
    const [isInWishlist, setIsInWishlist] = useState(false);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        checkWishlist();
    }, [productId]);

    const checkWishlist = async () => {
        try {
            const result = await apiService.getWishlist();
            if (result.fromBackend) {
                const exists = result.wishlists.some(w => w.product_id === productId);
                setIsInWishlist(exists);
            }
        } catch (error) {
            console.error('Error checking wishlist:', error);
        }
    };

    const handleToggleWishlist = async () => {
        setLoading(true);
        try {
            if (isInWishlist) {
                const result = await apiService.getWishlist();
                if (result.fromBackend) {
                    const wishlistItem = result.wishlists.find(w => w.product_id === productId);
                    if (wishlistItem) {
                        const removeResult = await apiService.removeFromWishlist(wishlistItem.id);
                        if (removeResult.success && removeResult.fromBackend) {
                            setIsInWishlist(false);
                            updateWishlistCount();
                        } else {
                            alert(removeResult.message || 'Wishlist removal will be available when backend is ready.');
                        }
                    }
                } else {
                    alert('Wishlist will be available when backend is ready.');
                }
            } else {
                const result = await apiService.addToWishlist(productId);
                if (result.success && result.fromBackend) {
                    setIsInWishlist(true);
                    updateWishlistCount();
                } else {
                    alert(result.message || 'Wishlist functionality will be available when backend is ready.');
                }
            }
        } catch (error) {
            console.error('Error updating wishlist:', error);
            alert('Failed to update wishlist');
        } finally {
            setLoading(false);
        }
    };

    const updateWishlistCount = async () => {
        try {
            const result = await apiService.getWishlist();
            const countElement = document.getElementById('wishlist-count');
            if (countElement) {
                countElement.textContent = result.count || 0;
            }
            // Dispatch event for other components
            window.dispatchEvent(new Event('wishlistUpdated'));
        } catch (error) {
            console.error('Error updating wishlist count:', error);
        }
    };

    return (
        <button
            onClick={handleToggleWishlist}
            disabled={loading}
            className={`icon-btn transition-colors active:scale-95 ${
                isInWishlist
                    ? 'bg-red-100 text-red-600 hover:bg-red-200'
                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
            } ${loading ? 'opacity-50 cursor-not-allowed' : ''}`}
            title={isInWishlist ? 'Remove from wishlist' : 'Add to wishlist'}
        >
            <svg className="w-4 h-4 sm:w-5 sm:h-5" fill={isInWishlist ? 'currentColor' : 'none'} stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    );
};

export default AddToWishlist;

