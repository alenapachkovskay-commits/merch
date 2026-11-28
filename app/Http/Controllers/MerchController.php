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

        $query = Product::where('is_active', true)->with('category');

        // Фильтр по категории
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Сортировка
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(10)->withQueryString();

        return view('merch', compact('products', 'categories'));
    }
}
