@extends('layouts.app')

@section('title', 'Заказ №' . $order->id)

@section('content')
    <div class="order-page">
        <div class="order-header">
            <a href="{{ route('dashboard') }}" class="back-link">← Обратно в профиль</a>
            <h1 class="page-title">Заказ №{{ $order->id }}</h1>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="order-info-card">
            <h2 class="section-title">Информация о заказе</h2>

            <div class="info-row">
                <span class="info-label">Дата оформления</span>
                <span class="info-value">{{ $order->created_at->format('d.m.Y H:i') }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Сумма и статусы</span>
                <span class="info-value">
        <b>{{ number_format($order->total, 0) }} ₽</b>
        <span class="status-badge status-{{ $order->shipping_status }}">
            {{ $order->shipping_status_text }}
        </span>
        <span class="status-badge status-{{ $order->payment_status }}">
            {{ $order->payment_status_text }}
        </span>
    </span>
            </div>

            <div class="info-row">
                <span class="info-label">Способ оплаты</span>
                <span class="info-value">
                {{ $order->paymentMethod->name ?? '—' }}
                    @if($order->paymentMethod->description)
                        <br><small>{{ $order->paymentMethod->description }}</small>
                    @endif
            </span>
            </div>

            <div class="info-row">
                <span class="info-label">Способ доставки</span>
                <span class="info-value">{{ $order->deliveryMethod->name ?? '—' }}</span>
            </div>

            @if($order->delivery_address)
                <div class="info-row">
                    <span class="info-label">Адрес доставки</span>
                    <span class="info-value">{{ $order->delivery_address }}</span>
                </div>
            @endif

            @if($order->cdek_tracking_number)
                <div class="info-row">
                    <span class="info-label">Трек-номер СДЭК</span>
                    <span class="info-value">{{ $order->cdek_tracking_number }}</span>
                </div>
            @endif

            <div class="info-row">
                <span class="info-label">Получатель</span>
                <span class="info-value">{{ $order->recipient_name }} · {{ $order->recipient_phone }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $order->recipient_email }}</span>
            </div>

            @if($order->comment)
                <div class="info-row">
                    <span class="info-label">Комментарий</span>
                    <span class="info-value">{{ $order->comment }}</span>
                </div>
            @endif
            @if($order->cdek_tracking_number)
                <div class="info-row">
                    <span class="info-label">Трек-номер СДЭК</span>
                    <span class="info-value">{{ $order->cdek_tracking_number }}</span>
                </div>
            @endif
        </div>

        <div class="order-items-card">
            <h2 class="section-title">Состав заказа</h2>
            <table class="order-table">
                <thead>
                <tr>
                    <th>Наименование</th>
                    <th>Кол-во</th>
                    <th>Стоимость</th>
                </tr>
                </thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Товар удалён' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price_at_purchase * $item->quantity, 0) }} ₽</td>
                    </tr>
                @endforeach
                @if($order->delivery_cost > 0)
                    <tr>
                        <td>Доставка</td>
                        <td>—</td>
                        <td>{{ number_format($order->delivery_cost, 0) }} ₽</td>
                    </tr>
                @endif
                @if($order->discount_amount > 0)
                    <tr class="discount-row">
                        <td>Скидка</td>
                        <td>—</td>
                        <td>−{{ number_format($order->discount_amount, 0) }} ₽</td>
                    </tr>
                @endif
                </tbody>
                <tfoot>
                <tr>
                    <td colspan="2"><b>Итого:</b></td>
                    <td><b>{{ number_format($order->total, 0) }} ₽</b></td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
