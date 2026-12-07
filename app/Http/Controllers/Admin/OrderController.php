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

        // Проверка логичности комбинации статусов
        $shipping = $data['shipping_status'];
        $payment = $data['payment_status'];

        $invalidCombinations = [
            'shipped' => ['unpaid'],
            'delivered' => ['unpaid'],
            'cancelled' => ['paid'],
        ];

        if (isset($invalidCombinations[$shipping]) && in_array($payment, $invalidCombinations[$shipping])) {
            return back()->withErrors([
                'payment_status' => "Нелогичная комбинация: статус доставки '{$shipping}' несовместим со статусом оплаты '{$payment}'"
            ])->withInput();
        }

        $order->update($data);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Статус заказа обновлён');
    }
}
