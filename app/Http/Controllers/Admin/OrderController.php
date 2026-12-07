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

        // Разрешённые переходы статусов доставки
        $allowedTransitions = [
            'new' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => [],
            'cancelled' => [],
        ];

        // Проверка допустимости перехода (если статус меняется)
        if ($newShipping !== $currentShipping) {
            if (!in_array($newShipping, $allowedTransitions[$currentShipping] ?? [])) {
                return back()->withErrors([
                    'shipping_status' => "Нельзя перейти из статуса '{$currentShipping}' в '{$newShipping}'. Допустимые: " . implode(', ', $allowedTransitions[$currentShipping] ?? ['—'])
                ])->withInput();
            }
        }

        // Проверка логичности комбинации со статусом оплаты
        $invalidCombinations = [
            'shipped' => ['unpaid'],
            'delivered' => ['unpaid'],
            'cancelled' => ['paid'],
        ];

        if (isset($invalidCombinations[$newShipping]) && in_array($newPayment, $invalidCombinations[$newShipping])) {
            return back()->withErrors([
                'payment_status' => "Статус доставки '{$newShipping}' несовместим со статусом оплаты '{$newPayment}'"
            ])->withInput();
        }

        // Проверка трек-номера (обязателен для СДЭК при shipped и delivered)
        $isCdek = $order->deliveryMethod && $order->deliveryMethod->type === 'cdek';

        if ($isCdek) {
            $trackingValue = $data['cdek_tracking_number'] ?? $order->cdek_tracking_number;

            if ($newShipping === 'shipped' && empty($trackingValue)) {
                return back()->withErrors([
                    'cdek_tracking_number' => 'Для статуса «Отправлен» обязателен трек-номер СДЭК'
                ])->withInput();
            }

            if ($newShipping === 'delivered' && empty($trackingValue)) {
                return back()->withErrors([
                    'cdek_tracking_number' => 'Для статуса «Доставлен» должен быть сохранён трек-номер СДЭК'
                ])->withInput();
            }
        }

        // При переходе в cancelled из processing — автоматически ставим возврат, если было оплачено
        if ($newShipping === 'cancelled' && $currentPayment === 'paid' && $newPayment === 'paid') {
            $data['payment_status'] = 'refunded';
        }

        $order->update($data);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Статус заказа обновлён');
    }
}
