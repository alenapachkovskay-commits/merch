<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite; // <-- Добавь эту строку
use Illuminate\Http\Request;

class MerchController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Product::where('is_active', true)->with('category');

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        switch ($request->sort) {
            case 'price_asc': $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            default: $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(10)->withQueryString();

        $favoriteIds = [];
        if (auth()->check()) {
            $favoriteIds = Favorite::where('user_id', auth()->id())->pluck('product_id')->toArray();
        }

        return view('merch', compact('products', 'categories', 'favoriteIds')); // <-- Не забудь favoriteIds
    }
}
