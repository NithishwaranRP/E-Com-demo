<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $sessionId = Session::getId();
        $carts = Cart::where('session_id', $sessionId)
            ->with('product')
            ->get();

        $subtotal = $carts->sum(function ($cart) {
            if (!$cart->product) {
                return 0;
            }
            return $cart->quantity * $cart->product->final_price;
        });

        return response()->json([
            'carts' => $carts,
            'subtotal' => $subtotal,
            'count' => $carts->sum('quantity'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $sessionId = Session::getId();
        $product = Product::findOrFail($request->product_id);

        $cart = Cart::where('session_id', $sessionId)
            ->where('product_id', $request->product_id)
            ->first();

        if ($cart) {
            $cart->quantity += $request->quantity;
            $cart->save();
        } else {
            Cart::create([
                'session_id' => $sessionId,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json(['message' => 'Product added to cart']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $sessionId = Session::getId();
        $cart = Cart::where('id', $id)
            ->where('session_id', $sessionId)
            ->firstOrFail();

        $cart->quantity = $request->quantity;
        $cart->save();

        return response()->json(['message' => 'Cart updated']);
    }

    public function destroy($id)
    {
        $sessionId = Session::getId();
        $cart = Cart::where('id', $id)
            ->where('session_id', $sessionId)
            ->firstOrFail();
        
        $cart->delete();
        return response()->json(['message' => 'Item removed from cart']);
    }
}

