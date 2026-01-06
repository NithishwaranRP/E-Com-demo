<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $selectedCategory = $request->get('category_id');
        $search = $request->get('search');
        return view('shop.index', compact('categories', 'selectedCategory', 'search'));
    }
}

