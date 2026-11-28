@extends('layouts.app')

@section('content')
    <div class="favorites-page">
        <div class="favorites-top">
            <h1 class="favorites-title">Избранное</h1>
            <a href="{{ route('dashboard') }}" class="back-link">Вернуться в профиль →</a>
        </div>

        @include('partials.cart-tabs', ['active' => 'favorites'])

        @if($products->count())
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <a href="{{ route('product.show', $product->id) }}" class="product-link">
                            <div class="product-image-wrap">
                                <img src="{{ asset('images/' . $product->image_url) }}" alt="{{ $product->name }}">
                                <div class="product-overlay">
                                    <p class="product-name">{{ $product->name }}</p>
                                    <p class="product-price">{{ number_format($product->price, 0) }} ₽</p>
                                </div>
                                <button class="favorite-btn active" data-product="{{ $product->id }}">
                                    <svg class="heart-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    <svg class="heart-filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                </button>
                            </div>
                            <div class="product-info">
                                <p class="product-desc">{{ $product->name }}</p>
                                <p class="product-price-bottom">{{ number_format($product->price, 0) }} ₽</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="empty-cart">В избранном пока пусто</p>
            <a href="{{ route('merch') }}" class="btn-back">Перейти к покупкам</a>
        @endif
    </div>
@endsection
