@extends('layouts.app')

@section('title', 'Мерч — Yong.lixx')


@section('content')
    <div class="merch-page">
        <div class="merch-header">
            <h1 class="merch-title">Мерч</h1>
            <div class="merch-controls">
                <button class="sort-btn">Сортировка ↓</button>
            </div>
        </div>

        <div class="filter-bar">
            <a href="{{ route('merch') }}" class="filter-btn {{ !request()->category ? 'active' : '' }}">Все</a>
            @foreach($categories as $cat)
                <a href="{{ route('merch', ['category' => $cat->id]) }}"
                   class="filter-btn {{ request()->category == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <div class="products-grid">
            @forelse($products as $product)
                <div class="product-card">
                    <a href="{{ route('product.show', $product->id) }}" class="product-link">
                        <div class="product-image-wrap">
                            <img src="{{ asset('images/' . $product->image_url) }}" alt="{{ $product->name }}">
                            <div class="product-overlay">
                                <p class="product-name">{{ $product->name }}</p>
                                <p class="product-price">{{ number_format($product->price, 0) }} ₽</p>
                            </div>
                            <button class="favorite-btn" data-product="{{ $product->id }}">
                                <!-- SVG пустое сердечко -->
                                <svg class="heart-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                                <!-- SVG залитое сердечко -->
                                <svg class="heart-filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-desc">{{ $product->description }}</p>
                            <p class="product-price-bottom">{{ number_format($product->price, 0) }} ₽</p>
                        </div>
                    </a>
                </div>
            @empty
                <p>Товары не найдены</p>
            @endforelse
        </div>
    </div>
@endsection
