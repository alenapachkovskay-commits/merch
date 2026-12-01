@extends('layouts.admin')
@section('content')
    <div class="admin-header">
        <h1>Заказы</h1>
    </div>
    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Дата</th>
            <th>Покупатель</th>
            <th>Сумма</th>
            <th>Оплата</th>
            <th>Доставка</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td>{{ $order->user->name ?? '—' }}</td>
                <td>{{ number_format($order->total, 0) }} ₽</td>
                <td>
                <td>
                    <span class="status-badge status-{{ $order->payment_status }}">
                        {{ $order->payment_status_text }}
                    </span>
                </td>
                <td>
                    <span class="status-badge status-{{ $order->shipping_status }}">
                        {{ $order->shipping_status_text }}
                    </span>
                </td>
                <td class="actions">
                    <a href="{{ route('admin.orders.show', $order) }}">Просмотр</a>
                    <a href="{{ route('admin.orders.edit', $order) }}">Изменить статус</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}
@endsection
