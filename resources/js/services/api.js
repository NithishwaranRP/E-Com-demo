import axios from 'axios';

// Mock data for when backend is not available
const mockProducts = [
    {
        id: 1,
        name: 'Fresh Organic Tomatoes',
        price: '4.99',
        sale_price: '3.99',
        weight: '500g Pack',
        image: null,
        category: { name: 'Vegetables' }
    },
    {
        id: 2,
        name: 'Premium Basmati Rice',
        price: '12.99',
        sale_price: null,
        weight: '1kg Pack',
        image: null,
        category: { name: 'Grains' }
    },
    {
        id: 3,
        name: 'Extra Virgin Olive Oil',
        price: '18.99',
        sale_price: '15.99',
        weight: '500ml Bottle',
        image: null,
        category: { name: 'Oils' }
    },
    {
        id: 4,
        name: 'Fresh Spinach',
        price: '3.49',
        sale_price: null,
        weight: '250g Pack',
        image: null,
        category: { name: 'Vegetables' }
    },
    {
        id: 5,
        name: 'Organic Honey',
        price: '9.99',
        sale_price: '7.99',
        weight: '500g Jar',
        image: null,
        category: { name: 'Condiments' }
    },
    {
        id: 6,
        name: 'Whole Wheat Bread',
        price: '2.99',
        sale_price: null,
        weight: '400g Loaf',
        image: null,
        category: { name: 'Bakery' }
    }
];

// Check if backend is available
// Start with false to assume backend is not ready initially
let backendAvailable = false;
let lastBackendCheck = 0;
const BACKEND_CHECK_INTERVAL = 30000; // Check every 30 seconds
const BACKEND_CHECK_TIMEOUT = 1500; // Fast timeout for quick failure

async function checkBackendStatus(forceCheck = false) {
    const now = Date.now();
    if (!forceCheck && now - lastBackendCheck < BACKEND_CHECK_INTERVAL) {
        return backendAvailable;
    }
    
    lastBackendCheck = now;
    try {
        // Quick check with short timeout
        await axios.get('/api/products', { 
            params: { limit: 1 },
            timeout: BACKEND_CHECK_TIMEOUT,
            validateStatus: (status) => status < 500 // Accept 404, but not 500+
        });
        backendAvailable = true;
    } catch (error) {
        // Network errors, timeouts, or server errors mean backend is not available
        backendAvailable = false;
    }
    return backendAvailable;
}

// API Service with fallback to mock data
export const apiService = {
    async getProducts(params = {}) {
        // Try backend first if we think it's available, otherwise skip check
        if (backendAvailable) {
            try {
                const response = await axios.get('/api/products', { 
                    params,
                    timeout: BACKEND_CHECK_TIMEOUT 
                });
                // Handle both paginated and direct array responses
                const products = response.data.data || response.data || [];
                return {
                    success: true,
                    data: Array.isArray(products) ? products : [],
                    fromBackend: true
                };
            } catch (error) {
                // Backend failed, mark as unavailable and fall through to mock data
                console.warn('Backend request failed, using mock data:', error.message);
                backendAvailable = false;
            }
        } else {
            // Backend not available, check once in background (non-blocking)
            checkBackendStatus(true).catch(() => {});
        }
        
        // Return mock data
        let filteredProducts = [...mockProducts];
        
        if (params.search) {
            const searchLower = params.search.toLowerCase();
            filteredProducts = filteredProducts.filter(p => 
                p.name.toLowerCase().includes(searchLower)
            );
        }
        
        if (params.category_id) {
            // Mock category filtering (in real app, this would match category IDs)
            filteredProducts = filteredProducts.filter((p, index) => 
                index % 2 === 0 || params.category_id === 'all'
            );
        }
        
        if (params.sort) {
            filteredProducts.sort((a, b) => {
                const priceA = parseFloat(a.sale_price || a.price);
                const priceB = parseFloat(b.sale_price || b.price);
                if (params.sort === 'price_asc') return priceA - priceB;
                if (params.sort === 'price_desc') return priceB - priceA;
                return 0;
            });
        }
        
        return {
            success: true,
            data: filteredProducts,
            fromBackend: false,
            message: 'Displaying sample products. Backend connection will be available soon.'
        };
    },

    async getCart() {
        if (backendAvailable) {
            try {
                const response = await axios.get('/api/cart', {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return {
                    success: true,
                    carts: response.data.carts || [],
                    count: response.data.count || 0,
                    fromBackend: true
                };
            } catch (error) {
                console.warn('Backend not available for cart:', error.message);
                backendAvailable = false;
            }
        }
        
        // Return empty cart when backend is not available
        return {
            success: true,
            carts: [],
            count: 0,
            fromBackend: false,
            message: 'Cart will be available when backend is ready.'
        };
    },

    async addToCart(productId, quantity = 1) {
        if (backendAvailable) {
            try {
                await axios.post('/api/cart', {
                    product_id: productId,
                    quantity: quantity
                }, {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return {
                    success: true,
                    fromBackend: true
                };
            } catch (error) {
                console.warn('Backend not available for adding to cart:', error.message);
                backendAvailable = false;
            }
        }
        
        // Simulate success but show message
        return {
            success: false,
            fromBackend: false,
            message: 'Cart functionality will be available when backend is ready.'
        };
    },

    async updateCart(cartId, quantity) {
        if (backendAvailable) {
            try {
                await axios.put(`/api/cart/${cartId}`, { quantity }, {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return { success: true, fromBackend: true };
            } catch (error) {
                console.warn('Backend not available for updating cart:', error.message);
                backendAvailable = false;
            }
        }
        
        return {
            success: false,
            fromBackend: false,
            message: 'Cart update will be available when backend is ready.'
        };
    },

    async removeFromCart(cartId) {
        if (backendAvailable) {
            try {
                await axios.delete(`/api/cart/${cartId}`, {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return { success: true, fromBackend: true };
            } catch (error) {
                console.warn('Backend not available for removing from cart:', error.message);
                backendAvailable = false;
            }
        }
        
        return {
            success: false,
            fromBackend: false,
            message: 'Cart removal will be available when backend is ready.'
        };
    },

    async getWishlist() {
        if (backendAvailable) {
            try {
                const response = await axios.get('/api/wishlist', {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return {
                    success: true,
                    wishlists: response.data.wishlists || [],
                    count: response.data.count || 0,
                    fromBackend: true
                };
            } catch (error) {
                console.warn('Backend not available for wishlist:', error.message);
                backendAvailable = false;
            }
        }
        
        return {
            success: true,
            wishlists: [],
            count: 0,
            fromBackend: false,
            message: 'Wishlist will be available when backend is ready.'
        };
    },

    async addToWishlist(productId) {
        if (backendAvailable) {
            try {
                await axios.post('/api/wishlist', { product_id: productId }, {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return { success: true, fromBackend: true };
            } catch (error) {
                console.warn('Backend not available for adding to wishlist:', error.message);
                backendAvailable = false;
            }
        }
        
        return {
            success: false,
            fromBackend: false,
            message: 'Wishlist functionality will be available when backend is ready.'
        };
    },

    async removeFromWishlist(wishlistId) {
        if (backendAvailable) {
            try {
                await axios.delete(`/api/wishlist/${wishlistId}`, {
                    timeout: BACKEND_CHECK_TIMEOUT
                });
                return { success: true, fromBackend: true };
            } catch (error) {
                console.warn('Backend not available for removing from wishlist:', error.message);
                backendAvailable = false;
            }
        }
        
        return {
            success: false,
            fromBackend: false,
            message: 'Wishlist removal will be available when backend is ready.'
        };
    },

    isBackendAvailable() {
        return backendAvailable;
    },

    async placeOrder(orderData) {
        if (backendAvailable) {
            try {
                const response = await axios.post('/checkout', orderData, {
                    timeout: 10000,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    transformRequest: [(data) => {
                        let formData = new URLSearchParams();
                        for (let key in data) {
                            formData.append(key, data[key]);
                        }
                        return formData;
                    }]
                });
                return {
                    success: true,
                    fromBackend: true,
                    redirect: response.request.responseURL || '/order-success'
                };
            } catch (error) {
                console.warn('Backend not available for placing order:', error.message);
                backendAvailable = false;
            }
        }
        
        // Mock order placement
        return {
            success: true,
            fromBackend: false,
            message: 'Order placed successfully! (Mock)',
            orderNumber: 'ORD-' + Math.random().toString(36).substr(2, 10).toUpperCase()
        };
    },

    // Initialize backend check (non-blocking)
    async initialize() {
        // Do a quick check in the background
        checkBackendStatus(true).catch(() => {});
    }
};

// Auto-initialize on module load (non-blocking)
apiService.initialize();

