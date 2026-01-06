# Cart Flow Documentation - Laravel Implementation

## ✅ Current Implementation Status

### 1. **Product Listing (Homepage)**
- ✅ All products loaded from database (`Product` model)
- ✅ Each product has:
  - Quantity selector (+/- buttons)
  - Add button
  - Dynamic pricing (sale price support)
  - Category and weight display

### 2. **Add to Cart Flow**

#### When User Clicks "Add":
```javascript
// File: resources/views/home.blade.php (lines 330-381)
async function addToCart(productId) {
    const quantity = parseInt(document.getElementById('qty-' + productId).value) || 1;
    
    // API Call to Laravel Backend
    const response = await fetch('/api/cart', {
        method: 'POST',
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    });
    
    // Update cart count in header
    updateCartCount();
    
    // Show success notification with "View Cart" button
    showCartNotification();
}
```

#### Backend Processing:
```php
// File: app/Http/Controllers/Api/CartController.php (lines 34-59)
public function store(Request $request)
{
    $sessionId = Session::getId();
    
    // Check if product already in cart
    $cart = Cart::where('session_id', $sessionId)
        ->where('product_id', $request->product_id)
        ->first();
    
    if ($cart) {
        // Increase quantity (no duplication)
        $cart->quantity += $request->quantity;
        $cart->save();
    } else {
        // Create new cart item
        Cart::create([
            'session_id' => $sessionId,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
        ]);
    }
}
```

### 3. **Cart Count Update**
- ✅ Cart icon badge updates automatically
- ✅ Uses API call to get real-time count
```javascript
// File: resources/views/home.blade.php (lines 384-395)
async function updateCartCount() {
    const response = await fetch('/api/cart');
    const data = await response.json();
    document.getElementById('cart-count').textContent = data.count || 0;
}
```

### 4. **Cart/Checkout Page**

#### Data Source:
```php
// File: app/Http/Controllers/CheckoutController.php (lines 14-49)
public function index()
{
    $sessionId = Session::getId();
    
    // ✅ ONLY fetches from cart table (NOT products directly)
    $carts = Cart::where('session_id', $sessionId)
        ->with('product')  // Load product details
        ->get();
    
    // Filter valid products
    $validCarts = $carts->filter(function ($cart) {
        return $cart->product !== null;
    });
    
    // Calculate totals from cart data
    $subtotal = $validCarts->sum(function ($cart) {
        return $cart->quantity * $cart->product->final_price;
    });
    
    return view('checkout', [
        'carts' => $validCarts,  // Cart items (not products)
        'subtotal' => $subtotal,
        'shippingCost' => $shippingCost,
        'total' => $total
    ]);
}
```

#### Cart Page Features:
- ✅ Lists all added products
- ✅ Shows:
  - Product name
  - Product image
  - Category & weight
  - Price (with sale price)
  - Quantity (editable with +/-)
  - Subtotal per item
- ✅ Allows:
  - Increase/decrease quantity
  - Remove product
  - Real-time total updates

### 5. **Checkout Process**
```php
// File: app/Http/Controllers/CheckoutController.php (lines 51-107)
public function store(Request $request)
{
    $sessionId = Session::getId();
    
    // ✅ Fetch ONLY from cart (single source of truth)
    $carts = Cart::where('session_id', $sessionId)
        ->with('product')
        ->get();
    
    // Create order from cart data
    $order = Order::create([...]);
    
    // Create order items from cart
    foreach ($carts as $cart) {
        OrderItem::create([
            'product_id' => $cart->product_id,
            'quantity' => $cart->quantity,
            'price' => $cart->product->final_price,
        ]);
    }
    
    // Clear cart after order
    Cart::where('session_id', $sessionId)->delete();
}
```

## 🎯 Key Rules Compliance

### ✅ Cart is Single Source of Truth
- Checkout NEVER fetches products directly
- Checkout ONLY uses cart items
- All quantities come from cart table

### ✅ No Duplication
- If product exists in cart, quantity increases
- No duplicate cart entries

### ✅ Persistent Storage
- Cart data stored in database (`carts` table)
- Session-based for guest users
- Survives page refreshes

### ✅ Shared Across Pages
- Product page → adds to cart
- Cart page → reads from cart
- Checkout page → reads from cart
- All use same cart data

## 📊 Database Schema

### Carts Table:
```sql
- id (primary key)
- session_id (for guest users)
- user_id (nullable, for logged-in users)
- product_id (foreign key to products)
- quantity (integer)
- created_at
- updated_at
```

### Flow:
1. User adds product → saved to `carts` table
2. Cart icon → counts from `carts` table
3. Checkout page → loads from `carts` table
4. Order placed → creates order from `carts` table
5. Cart cleared → deletes from `carts` table

## 🔧 API Endpoints

- `POST /api/cart` - Add product to cart
- `GET /api/cart` - Get all cart items & count
- `PUT /api/cart/{id}` - Update quantity
- `DELETE /api/cart/{id}` - Remove item
- `GET /checkout` - View cart/checkout page
- `POST /checkout` - Place order

## ✅ Everything is Laravel (No Static Data)

All data comes from database:
- Products → `products` table
- Cart → `carts` table
- Orders → `orders` table
- Order Items → `order_items` table

No hardcoded or static data anywhere! 🎉

