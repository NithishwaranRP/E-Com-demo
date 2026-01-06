import React, { useState, useEffect } from 'react';
import { apiService } from '../services/api';

const Checkout = () => {
    const [cart, setCart] = useState([]);
    const [loading, setLoading] = useState(true);
    const [submitting, setSubmitting] = useState(false);
    const [backendMessage, setBackendMessage] = useState('');
    const [formData, setFormData] = useState({
        customer_name: '',
        customer_email: '',
        customer_phone: '',
        shipping_address: '',
        billing_address: '',
    });

    useEffect(() => {
        loadCart();
    }, []);

    const loadCart = async () => {
        try {
            const result = await apiService.getCart();
            setCart(result.carts || []);
            setBackendMessage(result.fromBackend ? '' : result.message || '');
        } catch (error) {
            console.error('Error loading cart:', error);
            setCart([]);
        } finally {
            setLoading(false);
        }
    };

    const updateQuantity = async (cartId, quantity) => {
        if (quantity < 1) return;
        try {
            const result = await apiService.updateCart(cartId, quantity);
            if (result.success && result.fromBackend) {
                loadCart();
            } else {
                alert(result.message || 'Cart update will be available when backend is ready.');
            }
        } catch (error) {
            console.error('Error updating quantity:', error);
            alert('Failed to update quantity');
        }
    };

    const removeItem = async (cartId) => {
        try {
            const result = await apiService.removeFromCart(cartId);
            if (result.success && result.fromBackend) {
                loadCart();
            } else {
                alert(result.message || 'Cart removal will be available when backend is ready.');
            }
        } catch (error) {
            console.error('Error removing item:', error);
            alert('Failed to remove item');
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            const form = e.target;
            const formDataObj = new FormData(form);
            const orderData = {
                customer_name: formDataObj.get('customer_name'),
                customer_email: formDataObj.get('customer_email'),
                customer_phone: formDataObj.get('customer_phone'),
                shipping_address: formDataObj.get('shipping_address'),
                billing_address: formDataObj.get('billing_address') || formDataObj.get('shipping_address'),
            };

            // Try API first, then fallback to form submission
            const result = await apiService.placeOrder(orderData);
            
            if (result.success && result.fromBackend && result.redirect) {
                window.location.href = result.redirect;
            } else if (result.success && !result.fromBackend) {
                // Mock order - redirect to success page
                const orderNumber = result.orderNumber || 'ORD-MOCK-' + Date.now();
                window.location.href = `/order-success/${orderNumber}`;
            } else {
                // Fallback to form submission
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formDataObj,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                
                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    const data = await response.json();
                    if (data.errors) {
                        alert('Please fix the errors in the form');
                    }
                }
            }
        } catch (error) {
            console.error('Error submitting order:', error);
            alert('Failed to place order. Please try again.');
        } finally {
            setSubmitting(false);
        }
    };

    if (loading) {
        return (
            <div className="flex justify-center items-center py-12">
                <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
            </div>
        );
    }

    const subtotal = cart.reduce((sum, item) => {
        const price = item.product.sale_price || item.product.price;
        return sum + (price * item.quantity);
    }, 0);

    const shippingCost = subtotal >= 125 ? 0 : 10;
    const total = subtotal + shippingCost;

    return (
        <div className="max-w-4xl mx-auto">
            <h1 className="text-responsive-2xl sm:text-3xl font-bold mb-4 sm:mb-6">Checkout</h1>
            
            {backendMessage && (
                <div className="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p className="text-sm text-yellow-800">{backendMessage}</p>
                </div>
            )}
            
            <form action="/checkout" method="POST" onSubmit={handleSubmit}>
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
                    {/* Order Items */}
                    <div className="order-2 lg:order-1">
                        <h2 className="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Order Items</h2>
                        <div className="space-y-3 sm:space-y-4">
                            {cart.map((item) => (
                                <div key={item.id} className="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-3 sm:p-4 border border-gray-200 rounded-lg">
                                    <img 
                                        src={item.product.image ? `/storage/${item.product.image}` : 'https://via.placeholder.com/100'} 
                                        alt={item.product.name}
                                        className="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded flex-shrink-0"
                                    />
                                    <div className="flex-1 min-w-0">
                                        <h3 className="font-semibold text-sm sm:text-base line-clamp-2">{item.product.name}</h3>
                                        <p className="text-xs sm:text-sm text-gray-500">
                                            ${parseFloat(item.product.sale_price || item.product.price).toFixed(2)} each
                                        </p>
                                        <div className="flex items-center gap-2 mt-2">
                                            <button
                                                type="button"
                                                onClick={() => updateQuantity(item.id, item.quantity - 1)}
                                                className="w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold"
                                            >
                                                -
                                            </button>
                                            <span className="w-10 sm:w-12 text-center text-sm sm:text-base font-semibold">{item.quantity}</span>
                                            <button
                                                type="button"
                                                onClick={() => updateQuantity(item.id, item.quantity + 1)}
                                                className="w-8 h-8 sm:w-10 sm:h-10 border border-gray-300 rounded hover:bg-gray-100 active:scale-95 transition-all flex items-center justify-center font-bold"
                                            >
                                                +
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => removeItem(item.id)}
                                                className="ml-2 sm:ml-4 text-red-600 hover:text-red-700 text-xs sm:text-sm font-medium"
                                            >
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                    <div className="text-right sm:text-left w-full sm:w-auto">
                                        <p className="font-bold text-sm sm:text-base">
                                            ${(parseFloat(item.product.sale_price || item.product.price) * item.quantity).toFixed(2)}
                                        </p>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Checkout Form */}
                    <div className="order-1 lg:order-2">
                        <h2 className="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Shipping Information</h2>
                        <div className="space-y-3 sm:space-y-4">
                            <div>
                                <label className="block text-sm font-medium mb-1">Full Name *</label>
                                <input
                                    type="text"
                                    name="customer_name"
                                    required
                                    className="input-field"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium mb-1">Email *</label>
                                <input
                                    type="email"
                                    name="customer_email"
                                    required
                                    className="input-field"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium mb-1">Phone *</label>
                                <input
                                    type="tel"
                                    name="customer_phone"
                                    required
                                    className="input-field"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium mb-1">Shipping Address *</label>
                                <textarea
                                    name="shipping_address"
                                    required
                                    rows="3"
                                    className="input-field"
                                ></textarea>
                            </div>
                            <div>
                                <label className="block text-sm font-medium mb-1">Billing Address</label>
                                <textarea
                                    name="billing_address"
                                    rows="3"
                                    className="input-field"
                                ></textarea>
                            </div>
                        </div>

                        {/* Order Summary */}
                        <div className="mt-4 sm:mt-6 p-4 bg-gray-50 rounded-lg sticky top-20">
                            <h3 className="font-bold mb-3 text-base sm:text-lg">Order Summary</h3>
                            <div className="space-y-2 text-sm sm:text-base">
                                <div className="flex justify-between">
                                    <span>Subtotal:</span>
                                    <span className="font-semibold">${subtotal.toFixed(2)}</span>
                                </div>
                                <div className="flex justify-between">
                                    <span>Shipping:</span>
                                    <span className="font-semibold">{shippingCost === 0 ? 'Free' : `$${shippingCost.toFixed(2)}`}</span>
                                </div>
                                {subtotal < 125 && (
                                    <p className="text-xs sm:text-sm text-gray-500 mt-2">
                                        Spend ${(125 - subtotal).toFixed(2)} more for free shipping
                                    </p>
                                )}
                                <div className="flex justify-between font-bold text-base sm:text-lg pt-2 border-t border-gray-300">
                                    <span>Total:</span>
                                    <span className="text-green-600">${total.toFixed(2)}</span>
                                </div>
                            </div>
                            <button
                                type="submit"
                                disabled={submitting || cart.length === 0}
                                className="btn-primary w-full mt-4 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {submitting ? 'Processing...' : 'Place Order'}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    );
};

export default Checkout;

