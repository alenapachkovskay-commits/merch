@extends('layouts.app')

@section('title', 'Аккаунт — Yong.lixx')

@section('content')
    <div class="dashboard-page">
        <div class="dashboard-header">
            <h1 class="page-title">Акаунт</h1>
            <div style="display: flex; gap: 25px; align-items: center; font-family: 'Comic Sans MS'">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-admin">Админ-панель</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Выход →</button>
                </form>
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-info">
                <div class="avatar-circle">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('images/avatars/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                    @endif
                </div>
                <div class="profile-data">
                    <p class="profile-name">{{ auth()->user()->name }}</p>
                    <p class="profile-phone">{{ auth()->user()->phone ?? 'телефон не указан' }}</p>
                    <p class="profile-email">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <div class="profile-tabs-wrap">
                @include('partials.cart-tabs', ['active' => ''])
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
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="order-link">
                                    #{{ $order->id }}
                                </a>
                            </td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $order->payment_status_text }}</td>
                            <td>{{ $order->shipping_status_text }}</td>
                            <td>{{ number_format($order->total, 0) }} ₽</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="4" class="orders-total-label">Сумма выполненных заказов:</td>
                        <td class="orders-total-value">{{ number_format($orders->sum('total'), 0) }} ₽</td>
                    </tr>
                    </tfoot>
                </table>
            @else
                <p class="no-orders">Заказов пока нет</p>
            @endif
        </div>
    </div>
@endsection
