<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class MerchController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $products = Product::where('is_active', true)
            ->when($request->category, fn($q, $c) => $q->where('category_id', $c))
            ->with('category')
            ->get();
        return view('merch', compact('products', 'categories'));
    }
}
