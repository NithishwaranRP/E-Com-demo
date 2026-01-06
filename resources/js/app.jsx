import React from 'react';
import { createRoot } from 'react-dom/client';
import Checkout from './components/Checkout';
import CartWishlistUpdater from './components/CartWishlistUpdater';
import '../css/app.css';

// Initialize Cart/Wishlist Count Updater (runs on all pages)
const updaterElement = document.createElement('div');
updaterElement.id = 'cart-wishlist-updater';
document.body.appendChild(updaterElement);
const updaterRoot = createRoot(updaterElement);
updaterRoot.render(<CartWishlistUpdater />);

// Initialize Checkout
const checkoutElement = document.getElementById('checkout');
if (checkoutElement) {
    const root = createRoot(checkoutElement);
    root.render(<Checkout />);
}

