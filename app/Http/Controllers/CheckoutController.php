<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\DeliveryMethod;
use App\Models\PaymentMethod;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promocode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = CartItem::where('user_id', auth()->id())->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);

        $promocodeId = session('cart_promocode_id');
        $discount = session('cart_discount_amount', 0);
        $promocode = $promocodeId ? Promocode::find($promocodeId) : null;

        return view('checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'promocode' => $promocode,
            'deliveryMethods' => DeliveryMethod::where('is_active', true)->get(),
            'paymentMethods' => PaymentMethod::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $items = CartItem::where('user_id', auth()->id())->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $data = $request->validate([
            'recipient_name'  => ['required', 'string', 'max:150', 'regex:/^[а-яА-ЯёЁ\s\-]+$/u'],
            'recipient_email' => ['required', 'email', 'max:255'],
            'recipient_phone' => ['required', 'string', 'regex:/^[0-9+\s\-\(\)]{10,20}$/'],
            'delivery_method_id' => 'required|exists:delivery_methods,id',
            'payment_method_id'  => 'required|exists:payment_methods,id',
            'delivery_address' => 'nullable|string|max:500',
            'comment'         => 'nullable|string|max:1000',
            'consent_given'   => 'accepted',
        ], [
            'recipient_name.regex' => 'Имя получателя должно содержать только русские буквы',
            'consent_given.accepted' => 'Необходимо согласие на обработку персональных данных',
        ]);

        $deliveryMethod = DeliveryMethod::find($data['delivery_method_id']);

        // Адрес обязателен, если доставка не самовывоз
        if ($deliveryMethod->type !== 'pickup' && empty($data['delivery_address'])) {
            return back()->withErrors(['delivery_address' => 'Укажите адрес доставки'])->withInput();
        }

        $subtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $discount = session('cart_discount_amount', 0);
        $deliveryCost = $deliveryMethod->price_min ?? 0;
        $total = max(0, $subtotal - $discount) + $deliveryCost;

        $order = DB::transaction(function () use ($items, $data, $subtotal, $discount, $deliveryCost, $total) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'recipient_name' => $data['recipient_name'],
                'recipient_email' => $data['recipient_email'],
                'recipient_phone' => $data['recipient_phone'],
                'delivery_address' => $data['delivery_address'] ?? null,
                'delivery_method_id' => $data['delivery_method_id'],
                'payment_method_id' => $data['payment_method_id'],
                'comment' => $data['comment'] ?? null,
                'consent_given' => true,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'delivery_cost' => $deliveryCost,
                'total' => $total,
                'shipping_status' => 'new',
                'payment_status' => 'unpaid',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price_at_purchase' => $item->product->price,
                ]);
            }

            // Списываем счётчик промокода
            if ($promocodeId = session('cart_promocode_id')) {
                $promo = Promocode::find($promocodeId);
                if ($promo) $promo->increment('used_count');
            }

            // Очищаем корзину и сессию промокода
            CartItem::where('user_id', auth()->id())->delete();
            session()->forget([
                'cart_promocode_id',
                'cart_promocode_code',
                'cart_discount_amount',
                'cart_discount_type',
                'cart_discount_value',
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Заказ успешно оформлен!');
    }
}
