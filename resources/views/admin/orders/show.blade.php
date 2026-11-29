@extends('layouts.admin')
@section('content')
    <h1>Заказ #{{ $order->id }}</h1>
    <div style="background:white;padding:20px;border-radius:8px;">
        <p><b>Покупатель:</b> {{ $order->user->name ?? '—' }} ({{ $order->user->email ?? '—' }})</p>
        <p><b>Телефон:</b> {{ $order->recipient_phone ?? '—' }}</p>
        <p><b>Адрес:</b> {{ $order->delivery_address ?? '—' }}</p>
        <p><b>Доставка:</b> {{ $order->deliveryMethod->name ?? '—' }}</p>
        <p><b>Оплата:</b> {{ $order->paymentMethod->name ?? '—' }}</p>
        <p><b>Сумма:</b> {{ number_format($order->total, 0) }} ₽</p>
        <p><b>Статус доставки:</b> {{ $order->shipping_status }}</p>
        <p><b>Статус оплаты:</b> {{ $order->payment_status }}</p>
        @if($order->cdek_tracking_number)
            <p><b>Трек-номер СДЭК:</b> {{ $order->cdek_tracking_number }}</p>
        @endif

        <h3 style="margin-top:20px;">Состав заказа</h3>
        <table class="admin-table" style="margin-top:10px;">
            <thead><tr><th>Товар</th><th>Кол-во</th><th>Цена</th><th>Сумма</th></tr></thead>
            <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? '—' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price_at_purchase, 0) }} ₽</td>
                    <td>{{ number_format($item->quantity * $item->price_at_purchase, 0) }} ₽</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <a href="{{ route('admin.orders.edit', $order) }}" class="btn-add" style="margin-top:20px;display:inline-block;">Изменить статус</a>
    </div>
@endsection
