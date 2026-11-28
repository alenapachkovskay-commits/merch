<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $products = Product::whereHas('favorites', fn($q) => $q->where('user_id', auth()->id()))
            ->with('category')
            ->get();
        return view('favorites', compact('products'));
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $fav = Favorite::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($fav) {
            $fav->delete();
            return response()->json(['status' => 'removed']);
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);
        return response()->json(['status' => 'added']);
    }
}
