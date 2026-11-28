<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'rating'=> 'required|integer|min:1|max:5',
            'text'  => 'required|string',
            'image' => 'required|image|max:2048',
        ]);

        $path = $request->file('image')->store('reviews', 'public');

        Review::create([
            'product_id' => $product->id,
            'user_id'    => auth()->id(),
            'name'       => $data['name'],
            'email'      => $data['email'],
            'rating'     => $data['rating'],
            'text'       => $data['text'],
            'image_url'  => $path,
        ]);

        return back()->with('success', 'Отзыв отправлен на модерацию');
    }
}
