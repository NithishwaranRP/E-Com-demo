import React, { useState, useEffect } from 'react';
import { apiService } from '../services/api';
import AddToCart from './AddToCart';
import AddToWishlist from './AddToWishlist';

const ProductListing = () => {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [categoryId, setCategoryId] = useState('');
    const [sort, setSort] = useState('');
    const [search, setSearch] = useState('');
    const [backendMessage, setBackendMessage] = useState('');

    useEffect(() => {
        loadProducts();
    }, [categoryId, sort, search]);

    const loadProducts = async () => {
        setLoading(true);
        try {
            const params = {};
            if (categoryId) params.category_id = categoryId;
            if (sort) params.sort = sort;
            if (search) params.search = search;

            const result = await apiService.getProducts(params);
            const productsData = result.data || [];
            setProducts(Array.isArray(productsData) ? productsData : []);
            setBackendMessage(result.fromBackend ? '' : result.message || '');
        } catch (error) {
            console.error('Error loading products:', error);
            setProducts([]);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        // Get initial values from URL or window object
        const urlParams = new URLSearchParams(window.location.search);
        const catId = urlParams.get('category_id') || window.selectedCategory || '';
        const searchTerm = urlParams.get('search') || window.searchTerm || '';
        
        if (catId) setCategoryId(catId);
        if (searchTerm) setSearch(searchTerm);

        // Listen for category filter events from homepage buttons
        const handleCategoryFilter = (e) => {
            const newCategoryId = e.detail.categoryId || '';
            setCategoryId(newCategoryId);
        };

        window.addEventListener('categoryFilter', handleCategoryFilter);

        // Listen for search from header
        const handleSearch = (e) => {
            if (e.detail && e.detail.search) {
                setSearch(e.detail.search);
            }
        };

        window.addEventListener('productSearch', handleSearch);

        return () => {
            window.removeEventListener('categoryFilter', handleCategoryFilter);
            window.removeEventListener('productSearch', handleSearch);
        };
    }, []);

    if (loading) {
        return (
            <div className="flex justify-center items-center py-12">
                <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
            </div>
        );
    }

    return (
        <div>
            {backendMessage && (
                <div className="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p className="text-sm text-yellow-800">{backendMessage}</p>
                </div>
            )}
            <div className="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 lg:gap-6">
                {products.map((product) => (
                    <div key={product.id} className="product-card group">
                        <a href={`${window.location.pathname}?product=${product.id}`} className="block">
                            <div className="relative overflow-hidden">
                                <img 
                                    src={product.image ? `/storage/${product.image}` : 'https://via.placeholder.com/300'} 
                                    alt={product.name} 
                                    className="w-full h-32 sm:h-40 md:h-48 object-cover group-hover:scale-110 transition-transform duration-300"
                                />
                                {product.sale_price && (
                                    <span className="absolute top-1 left-1 sm:top-2 sm:left-2 bg-green-600 text-white px-1.5 sm:px-2 py-0.5 sm:py-1 rounded text-[10px] sm:text-xs font-semibold z-10">
                                        {Math.round(((product.price - product.sale_price) / product.price) * 100)}% Off
                                    </span>
                                )}
                            </div>
                        </a>
                        <div className="p-2 sm:p-4">
                            <p className="text-xs sm:text-sm text-gray-500 mb-1 line-clamp-1">{product.category?.name || 'Grocery'}</p>
                            <a href={`${window.location.pathname}?product=${product.id}`} className="block">
                                <h3 className="font-semibold mb-1 sm:mb-2 text-xs sm:text-sm md:text-base hover:text-green-600 transition-colors cursor-pointer line-clamp-2">{product.name}</h3>
                            </a>
                            <p className="text-[10px] sm:text-xs text-gray-500 mb-2">{product.weight || '500g Pack'}</p>
                            <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-0 mb-2 sm:mb-3">
                                <div>
                                    {product.sale_price ? (
                                        <>
                                            <span className="text-sm sm:text-base lg:text-lg font-bold text-green-600">
                                                ${parseFloat(product.sale_price).toFixed(2)}
                                            </span>
                                            <span className="text-xs sm:text-sm text-gray-400 line-through ml-1 sm:ml-2">
                                                ${parseFloat(product.price).toFixed(2)}
                                            </span>
                                        </>
                                    ) : (
                                        <span className="text-sm sm:text-base lg:text-lg font-bold text-green-600">
                                            ${parseFloat(product.price).toFixed(2)}
                                        </span>
                                    )}
                                </div>
                            </div>
                            <div className="flex items-center gap-2">
                                <AddToCart productId={product.id} redirectToCart={false} />
                                <AddToWishlist productId={product.id} />
                            </div>
                        </div>
                    </div>
                ))}
            </div>
            {products.length === 0 && (
                <div className="text-center py-12">
                    <p className="text-gray-500">No products found.</p>
                </div>
            )}
        </div>
    );
};

export default ProductListing;

