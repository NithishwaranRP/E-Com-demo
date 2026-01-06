<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class WishlistController extends Controller
{
    public function index()
    {
        $sessionId = Session::getId();
        $wishlists = Wishlist::where('session_id', $sessionId)
            ->with('product')
            ->get();

        return response()->json([
            'wishlists' => $wishlists,
            'count' => $wishlists->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $sessionId = Session::getId();

        $exists = Wishlist::where('session_id', $sessionId)
            ->where('product_id', $request->product_id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'session_id' => $sessionId,
                'product_id' => $request->product_id,
            ]);
        }

        return response()->json(['message' => 'Product added to wishlist']);
    }

    public function destroy(Wishlist $wishlist)
    {
        $wishlist->delete();
        return response()->json(['message' => 'Item removed from wishlist']);
    }
}

