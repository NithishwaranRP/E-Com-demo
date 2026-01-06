# Fixed: Admin Dashboard 500 Server Error

## Problem
When accessing `/admin/dashboard`, a **500 SERVER ERROR** was displayed.

## Root Cause
The error log showed:
```
Cannot redeclare App\Models\Order::$casts at D:/New folder/app/Models/Order.php:42
```

The `$casts` property was declared **twice** in the `Order` model:
- First declaration at lines 30-35 (decimal casts)
- Second declaration at lines 42-45 (datetime casts)

This caused a PHP fatal error because you cannot declare the same class property twice.

## Solution
Merged both `$casts` declarations into one:

```php
protected $casts = [
    'subtotal' => 'decimal:2',
    'shipping_cost' => 'decimal:2',
    'discount' => 'decimal:2',
    'total' => 'decimal:2',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];
```

## What Was Done
1. ✅ Fixed `app/Models/Order.php` - Merged duplicate `$casts` property
2. ✅ Cleared all Laravel caches with `php artisan optimize:clear`
3. ✅ Added redirect from `/admin` to `/admin/login` in routes

## Admin Login Credentials
- **Email**: admin@ekomart.com
- **Password**: admin123

## Access Admin Panel
1. Go to: `http://localhost:8000/admin/login`
2. Login with the credentials above
3. You'll be redirected to the dashboard

## Admin Features Available
- ✅ **Dashboard** - View statistics (products, categories, orders, revenue)
- ✅ **Products** - Create, edit, delete products
- ✅ **Categories** - Manage product categories
- ✅ **Sliders** - Manage homepage sliders
- ✅ **Orders** - View and manage customer orders

The admin panel should now work perfectly! 🎉

