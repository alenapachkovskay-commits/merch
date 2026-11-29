@extends('layouts.admin')
@section('content')
    <h1>Редактировать заказ #{{ $order->id }}</h1>
    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="admin-form">
        @csrf @method('PATCH')
        <label>Статус доставки
            <select name="shipping_status">
                <option value="new" {{ $order->shipping_status === 'new' ? 'selected' : '' }}>Новый</option>
                <option value="processing" {{ $order->shipping_status === 'processing' ? 'selected' : '' }}>В обработке</option>
                <option value="shipped" {{ $order->shipping_status === 'shipped' ? 'selected' : '' }}>Отправлен</option>
                <option value="delivered" {{ $order->shipping_status === 'delivered' ? 'selected' : '' }}>Доставлен</option>
            </select>
        </label>
        <label>Статус оплаты
            <select name="payment_status">
                <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Не оплачен</option>
                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Оплачен</option>
                <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Возврат</option>
            </select>
        </label>
        <label>Трек-номер СДЭК
            <input type="text" name="cdek_tracking_number" value="{{ $order->cdek_tracking_number }}">
        </label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.orders.show', $order) }}">Отмена</a>
    </form>
@endsection
