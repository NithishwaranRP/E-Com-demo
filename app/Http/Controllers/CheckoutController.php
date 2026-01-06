<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        try {
            $sessionId = Session::getId();
            $carts = Cart::where('session_id', $sessionId)
                ->with('product')
                ->get();

            // Filter out carts with missing products
            $validCarts = $carts->filter(function ($cart) {
                return $cart->product !== null;
            });

            $subtotal = $validCarts->sum(function ($cart) {
                return $cart->quantity * $cart->product->final_price;
            });

            $shippingCost = $subtotal >= 125 ? 0 : 10;
            $total = $subtotal + $shippingCost;

            return view('checkout', [
                'carts' => $validCarts,
                'subtotal' => $subtotal,
                'shippingCost' => $shippingCost,
                'total' => $total
            ]);
        } catch (\Exception $e) {
            \Log::error('Checkout error: ' . $e->getMessage());
            return view('checkout', [
                'carts' => collect(),
                'subtotal' => 0,
                'shippingCost' => 0,
                'total' => 0
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
        ]);

        $sessionId = Session::getId();
        $carts = Cart::where('session_id', $sessionId)
            ->with('product')
            ->get();

        if ($carts->isEmpty()) {
            return back()->withErrors(['error' => 'Your cart is empty.']);
        }

        $subtotal = $carts->sum(function ($cart) {
            return $cart->quantity * $cart->product->final_price;
        });

        $shippingCost = $subtotal >= 125 ? 0 : 10;
        $total = $subtotal + $shippingCost;

        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'session_id' => $sessionId,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'billing_address' => $request->billing_address ?? $request->shipping_address,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'discount' => 0,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'product_name' => $cart->product->name,
                'price' => $cart->product->final_price,
                'quantity' => $cart->quantity,
                'subtotal' => $cart->quantity * $cart->product->final_price,
            ]);
        }

        Cart::where('session_id', $sessionId)->delete();

        return redirect()->route('order.success', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }

    public function success($orderNumber)
    {
        // Handle mock orders (starting with ORD-MOCK-)
        if (strpos($orderNumber, 'ORD-MOCK-') === 0) {
            $mockOrder = (object) [
                'order_number' => $orderNumber,
                'customer_name' => 'Guest Customer',
                'customer_email' => 'guest@example.com',
                'total' => 0,
                'status' => 'pending',
                'payment_status' => 'pending',
                'created_at' => now(),
            ];
            return view('order-success', ['order' => $mockOrder, 'isMock' => true]);
        }
        
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return view('order-success', compact('order'));
    }
}

