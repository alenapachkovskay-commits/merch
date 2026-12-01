<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Promocode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::where('user_id', auth()->id())
            ->with('product')
            ->get();

        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);

        $appliedPromocode = session('cart_promocode_code');
        $discountAmount = session('cart_discount_amount', 0);

        $total = max(0, $subtotal - $discountAmount);

        return view('cart', compact('items', 'subtotal', 'discountAmount', 'total', 'appliedPromocode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $item = CartItem::firstOrNew([
            'user_id'    => auth()->id(),
            'product_id' => $request->product_id,
        ]);

        $item->quantity = ($item->quantity ?? 0) + 1;
        $item->save();

        return response()->json([
            'id' => $item->id,
            'quantity' => $item->quantity,
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = CartItem::where('user_id', auth()->id())->findOrFail($id);
        $newQty = max(0, (int) $request->input('quantity', $item->quantity));

        if ($newQty <= 0) {
            $item->delete();
        } else {
            $item->quantity = $newQty;
            $item->save();
        }

        return response()->json($this->getCartSummary());
    }

    public function destroy($id)
    {
        CartItem::where('user_id', auth()->id())->findOrFail($id)->delete();
        return response()->json($this->getCartSummary());
    }

    public function promocode(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $promocode = \App\Models\Promocode::where('code', strtoupper(trim($request->code)))
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
            })
            ->first();

        if (!$promocode) {
            return response()->json(['error' => 'Промокод не найден, неактивен или исчерпан'], 422);
        }

        // Считаем корзину
        $items = \App\Models\CartItem::where('user_id', auth()->id())->with('product')->get();
        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);

        // Считаем скидку в зависимости от типа
        if ($promocode->discount_type === 'percent') {
            $discount = round($subtotal * $promocode->discount_value / 100);
        } else {
            $discount = $promocode->discount_value; // фиксированная сумма
        }

        $discount = min($discount, $subtotal); // скидка не больше суммы
        $total = $subtotal - $discount;

        // Сохраняем в сессию
        session([
            'cart_promocode_id' => $promocode->id,
            'cart_discount_type' => $promocode->discount_type,
            'cart_discount_value' => $promocode->discount_value,
            'cart_discount_amount' => $discount,
            'cart_promocode_code' => $promocode->code,
        ]);

        return response()->json([
            'totalCount' => $items->sum('quantity'),
            'subtotal' => number_format($subtotal, 0),
            'discount' => number_format($discount, 0),
            'total' => number_format($total, 0),
        ]);
    }

// Вспомогательный метод для получения итогов
    private function getCartSummary()
    {
        $items = CartItem::where('user_id', auth()->id())->with('product')->get();
        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $totalCount = $items->sum('quantity');

        $discount = session('cart_discount_amount', 0);
        $total = max(0, $subtotal - $discount);

        return [
            'totalCount' => $totalCount,
            'subtotal' => number_format($subtotal, 0),
            'discount' => number_format($discount, 0),
            'total' => number_format($total, 0),
        ];
    }
}
