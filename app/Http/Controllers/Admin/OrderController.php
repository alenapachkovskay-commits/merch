<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'deliveryMethod', 'paymentMethod'])
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'deliveryMethod', 'paymentMethod', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['items.product', 'deliveryMethod', 'paymentMethod', 'user']);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'shipping_status' => 'required|in:new,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'cdek_tracking_number' => 'nullable|string|max:100',
        ]);

        $newShipping = $data['shipping_status'];
        $newPayment = $data['payment_status'];
        $currentShipping = $order->shipping_status;
        $currentPayment = $order->payment_status;

        // 1. Нельзя вернуть то, что не было оплачено
        if ($newPayment === 'refunded' && $currentPayment !== 'paid') {
            return back()->withErrors([
                'payment_status' => 'Нельзя оформить возврат для неоплаченного заказа.'
            ])->withInput();
        }

        // 2. Разрешённые переходы статусов доставки
        $allowedTransitions = [
            'new' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => [],
            'cancelled' => [],
        ];

        if ($newShipping !== $currentShipping) {
            if (!in_array($newShipping, $allowedTransitions[$currentShipping] ?? [])) {
                return back()->withErrors([
                    'shipping_status' => "Нельзя перейти из статуса '{$currentShipping}' в '{$newShipping}'."
                ])->withInput();
            }
        }

        // 3. Логичные комбинации
        $invalidCombinations = [
            'shipped' => ['unpaid'],
            'delivered' => ['unpaid'],
        ];

        if (isset($invalidCombinations[$newShipping]) && in_array($newPayment, $invalidCombinations[$newShipping])) {
            return back()->withErrors([
                'payment_status' => "Статус доставки '{$newShipping}' несовместим со статусом оплаты '{$newPayment}'"
            ])->withInput();
        }

        // 4. Трек-номер для СДЭК
        $isCdek = $order->deliveryMethod && $order->deliveryMethod->type === 'cdek';
        if ($isCdek) {
            $trackingValue = $data['cdek_tracking_number'] ?? $order->cdek_tracking_number;
            if (in_array($newShipping, ['shipped', 'delivered']) && empty($trackingValue)) {
                return back()->withErrors([
                    'cdek_tracking_number' => 'Для статуса «Отправлен»/«Доставлен» обязателен трек-номер СДЭК'
                ])->withInput();
            }
        }

        $order->update($data);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Статус заказа обновлён');
    }
}
