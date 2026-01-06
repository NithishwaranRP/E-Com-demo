import React, { useState, useEffect } from 'react';
import { apiService } from '../services/api';

const BackendStatus = () => {
    // Start with false - assume backend is not ready initially
    const [isBackendAvailable, setIsBackendAvailable] = useState(false);
    const [showBanner, setShowBanner] = useState(false);

    useEffect(() => {
        // Check backend status on mount
        checkBackendStatus();
        
        // Periodically check backend status
        const interval = setInterval(() => {
            checkBackendStatus();
        }, 30000); // Check every 30 seconds

        return () => clearInterval(interval);
    }, []);

    const checkBackendStatus = async () => {
        try {
            // Check if backend is available using the service
            const wasOffline = !apiService.isBackendAvailable();
            
            // Try to get products to check backend status
            const result = await apiService.getProducts({ limit: 1 });
            const nowOnline = result.fromBackend;
            
            setIsBackendAvailable(nowOnline);
            
            // Show banner when backend comes back online
            if (wasOffline && nowOnline) {
                setShowBanner(true);
                setTimeout(() => setShowBanner(false), 5000);
            }
        } catch (error) {
            setIsBackendAvailable(false);
        }
    };

    // Initialize cart and wishlist counts
    useEffect(() => {
        const initializeCounts = async () => {
            try {
                const cartResult = await apiService.getCart();
                const wishlistResult = await apiService.getWishlist();
                
                const cartCountElement = document.getElementById('cart-count');
                const wishlistCountElement = document.getElementById('wishlist-count');
                
                if (cartCountElement && cartResult.fromBackend) {
                    cartCountElement.textContent = cartResult.count || 0;
                }
                
                if (wishlistCountElement && wishlistResult.fromBackend) {
                    wishlistCountElement.textContent = wishlistResult.count || 0;
                }
            } catch (error) {
                console.error('Error initializing counts:', error);
            }
        };

        initializeCounts();
    }, []);

    if (!showBanner && isBackendAvailable) {
        return null;
    }

    return (
        <div className={`fixed top-0 left-0 right-0 z-50 transition-all duration-300 ${
            showBanner ? 'translate-y-0' : '-translate-y-full'
        }`}>
            <div className="bg-green-600 text-white py-2 px-4 text-center text-sm">
                <p>✓ Backend is now connected! All features are available.</p>
            </div>
        </div>
    );
};

export default BackendStatus;

