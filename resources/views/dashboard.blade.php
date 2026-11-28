@extends('layouts.app')

@section('content')
    <div class="dashboard-page">
        <div class="dashboard-header">
            <h1 class="page-title">Аккаунт</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Выход →</button>
            </form>
        </div>

        <div class="dashboard-top">
            <div class="profile-info">
                <div class="avatar-circle"></div>
                <div class="profile-data">
                    <p class="profile-name">{{ auth()->user()->name }}</p>
                    <p class="profile-phone">+{{ substr(auth()->user()->phone ?? '0000000000', 1, 4) }}****</p>
                    <p class="profile-email">{{ substr(auth()->user()->email, 0, 4) }}*****@gmail.com</p>
                </div>
            </div>

            <div class="profile-actions">
                <a href="{{ route('cart.index') }}" class="btn-action">Корзина</a>
                <a href="{{ route('favorites.index') }}" class="btn-action">Избранное</a>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="edit-profile-link">редактировать профиль</a>

        <div class="orders-section">
            <h2 class="section-title">История заказов</h2>

            @if($orders->count())
                <table class="orders-table">
                    <thead>
                    <tr>
                        <th>Номер заказа</th>
                        <th>Дата</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                        <th>Сумма заказа</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->payment_status === 'paid' ? 'Оплачен' : 'Не оплачен' }}</td>
                            <td>{{ $order->shipping_status }}</td>
                            <td>{{ number_format($order->total, 0) }} ₽</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <p class="no-orders">Заказов пока нет</p>
            @endif
        </div>
    </div>
@endsection
