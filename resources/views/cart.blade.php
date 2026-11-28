@extends('layouts.app')

@section('title', 'Корзина — Yong.lixx')

@section('content')
    <div class="cart-page">
        <div class="cart-top">
            <h1 class="page-title">Корзина</h1>
            <a href="{{ route('profile.edit') }}" class="back-link">Вернуться в профиль →</a>
        </div>

        @include('partials.cart-tabs', ['active' => 'cart'])

        @if($items->count())
            <div class="cart-layout">
                <!-- Список товаров -->
                <div class="cart-list">
                    @foreach($items as $item)
                        <div class="cart-item">
                            <img src="{{ asset('images/' . $item->product->image_url) }}"
                                 alt="{{ $item->product->name }}">

                            <div class="cart-item-info">
                                <p class="cart-item-name">{{ $item->product->name }}</p>
                                <p class="cart-item-unit">{{ number_format($item->product->price, 0) }} ₽/шт</p>
                            </div>

                            <form method="POST" action="{{ route('cart.update', $item->id) }}" class="qty-form">
                                @csrf @method('PATCH')
                                <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}"
                                        class="qty-btn" {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                                <span class="qty-value">{{ $item->quantity }}</span>
                                <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}"
                                        class="qty-btn">+</button>
                            </form>

                            <p class="cart-item-total">{{ number_format($item->product->price * $item->quantity, 0) }} ₽</p>

                            <form method="POST" action="{{ route('cart.destroy', $item->id) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="remove-btn" aria-label="Удалить">✕</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <!-- Сайдбар -->
                <div class="cart-sidebar">
                    <form method="POST" action="{{ route('cart.promocode') }}" class="promocode-box">
                        @csrf
                        <p class="promocode-label">Введите промокод</p>
                        <div class="promocode-row">
                            <input type="text" name="code" value="{{ session('promocode') }}"
                                   class="promocode-input" placeholder="Промокод">
                            <button type="submit" class="promocode-btn">✓</button>
                        </div>
                        @if(session('promocode_error'))
                            <p class="promocode-error">{{ session('promocode_error') }}</p>
                        @endif
                    </form>

                    <div class="cart-summary">
                        <p class="summary-row">
                            <span>Товары ({{ $items->sum('quantity') }})</span>
                            <span>{{ number_format($subtotal, 0) }} ₽</span>
                        </p>
                        @if($discount > 0)
                            <p class="summary-row discount-row">
                                <span>Скидка</span>
                                <span>−{{ number_format($discount, 0) }} ₽</span>
                            </p>
                        @endif
                        <p class="summary-row total-row">
                            <span>Итого:</span>
                            <span>{{ number_format($total, 0) }} ₽</span>
                        </p>
                        <a href="#" class="btn-checkout">Оформить заказ</a>
                    </div>
                </div>
            </div>
        @else
            <p class="empty-cart">Корзина пуста</p>
            <a href="{{ route('merch') }}" class="btn-back">Перейти к покупкам</a>
        @endif
    </div>
@endsection
