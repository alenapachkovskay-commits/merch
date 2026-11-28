<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['category', 'reviews' => fn($q) => $q->where('moderation_status', 'approved')->latest()])
            ->findOrFail($id);

        $cartItem = null;
        $isFavorite = false;

        if (auth()->check()) {
            $cartItem = \App\Models\CartItem::where('user_id', auth()->id())
                ->where('product_id', $id)->first();
            $isFavorite = \App\Models\Favorite::where('user_id', auth()->id())
                ->where('product_id', $id)->exists();
        }

        return view('product', compact('product', 'cartItem', 'isFavorite'));
    }
}
