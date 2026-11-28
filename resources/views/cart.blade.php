@extends('layouts.app')

@section('content')
    <div class="cart-page">
        <h1 class="page-title">Корзина</h1>

        @if($items->count())
            <div class="cart-list">
                @foreach($items as $item)
                    <div class="cart-item">
                        <img src="{{ asset('images/' . $item->product->image_url) }}" alt="{{ $item->product->name }}">
                        <div class="cart-item-info">
                            <p class="cart-item-name">{{ $item->product->name }}</p>
                            <p class="cart-item-price">{{ number_format($item->product->price, 0) }} ₽</p>
                        </div>
                        <form method="POST" action="{{ route('cart.update', $item->id) }}" class="qty-form">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="qty-input">
                            <button type="submit" class="qty-btn">↻</button>
                        </form>
                        <p class="cart-item-total">{{ number_format($item->product->price * $item->quantity, 0) }} ₽</p>
                        <form method="POST" action="{{ route('cart.destroy', $item->id) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="remove-btn">✕</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="cart-summary">
                <p class="cart-total">Итого: <span>{{ number_format($total, 0) }} ₽</span></p>
                <a href="#" class="btn-checkout">Оформить заказ</a>
            </div>
        @else
            <p class="empty-cart">Корзина пуста</p>
            <a href="{{ route('merch') }}" class="btn-back">Перейти к покупкам</a>
        @endif
    </div>
@endsection
