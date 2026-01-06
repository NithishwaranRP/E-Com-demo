<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        // If order_number is provided in query string, search for order
        if ($request->has('order_number') && $request->filled('order_number')) {
            $orderNumber = $request->input('order_number');
            
            $order = Order::where('order_number', $orderNumber)
                ->with('items.product')
                ->first();

            if (!$order) {
                return view('order-tracking')->withErrors(['order_number' => 'Order not found. Please check your order number.']);
            }

            return view('order-tracking', compact('order'));
        }
        
        return view('order-tracking');
    }
}

