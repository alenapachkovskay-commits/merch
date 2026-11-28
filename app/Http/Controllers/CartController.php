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

        $discount = 0;
        if ($code = session('promocode')) {
            $promo = Promocode::where('code', $code)
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->first();

            if ($promo) {
                $discount = $promo->discount_type === 'percent'
                    ? $subtotal * $promo->discount_value / 100
                    : min($promo->discount_value, $subtotal);
            }
        }

        $total = max(0, $subtotal - $discount);

        return view('cart', compact('items', 'subtotal', 'discount', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $item = CartItem::firstOrNew([
            'user_id'  => auth()->id(),
            'product_id' => $request->product_id,
        ]);

        $item->quantity = ($item->quantity ?? 0) + 1;
        $item->save();

        return back()->with('success', 'Товар добавлен в корзину');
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

        return back();
    }

    public function destroy($id)
    {
        CartItem::where('user_id', auth()->id())->findOrFail($id)->delete();
        return back();
    }

    public function promocode(Request $request)
    {
        $code = trim($request->input('code'));

        if (!$code) {
            session()->forget(['promocode', 'promocode_error']);
            return back();
        }

        $promo = Promocode::where('code', $code)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')
                    ->orWhere('used_count', '<', DB::raw('usage_limit'));
            })
            ->first();

        if ($promo) {
            session(['promocode' => $code]);
            session()->forget('promocode_error');
        } else {
            session()->forget('promocode');
            session(['promocode_error' => 'Промокод недействителен']);
        }

        return back();
    }
}
