<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::where('user_id', auth()->id())
            ->with('product.category')
            ->get();
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        return view('cart', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $item = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);
        $item->quantity = ($item->quantity ?? 0) + 1;
        $item->save();

        return back()->with('success', 'Товар добавлен в корзину');
    }

    public function update(Request $request, $id)
    {
        $item = CartItem::where('user_id', auth()->id())->findOrFail($id);
        $item->quantity = max(1, (int) $request->quantity);
        $item->save();
        return back();
    }

    public function destroy($id)
    {
        CartItem::where('user_id', auth()->id())->findOrFail($id)->delete();
        return back();
    }
}
