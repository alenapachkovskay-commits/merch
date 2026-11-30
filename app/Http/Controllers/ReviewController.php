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
            'name'  => [
                'required',
                'string',
                'max:150',
                'regex:/^[а-яА-ЯёЁ\s\-]+$/u',
            ],
            'email' => 'required|email|max:255',
            'rating'=> 'required|integer|min:1|max:5',
            'text'  => 'required|string|min:10|max:2000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.regex'  => 'Имя должно содержать только русские буквы',
            'name.max'    => 'Имя не должно превышать 150 символов',
            'text.min'    => 'Текст отзыва должен содержать минимум 10 символов',
            'text.max'    => 'Текст отзыва не должен превышать 2000 символов',
            'image.mimes' => 'Допустимые форматы: JPG, PNG, WebP',
        ]);

        $path = $request->file('image')->store('reviews', 'public');
        $exists = Review::where('email', $data['email'])
            ->where('product_id', $product->id)
            ->where('created_at', '>', now()->subHours(24))
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Вы уже оставляли отзыв на этот товар за последние 24 часа']);
        }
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
