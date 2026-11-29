@extends('layouts.app')

@section('title', 'Мерч — Yong.lixx')


@section('content')
    <div class="merch-page">
        <div class="merch-header">
            <h1 class="merch-title">Мерч</h1>
            <div class="merch-controls">
                <select onchange="window.location.href='{{ route('merch') }}?category={{ request()->category }}&sort=' + this.value" class="sort-select">
                    <option value="newest" {{ request()->sort == 'newest' ? 'selected' : '' }}>Сначала новые</option>
                    <option value="price_asc" {{ request()->sort == 'price_asc' ? 'selected' : '' }}>Сначала дешёвые</option>
                    <option value="price_desc" {{ request()->sort == 'price_desc' ? 'selected' : '' }}>Сначала дорогие</option>
                </select>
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
                            <img src="{{ asset('images/merch/' . $product->image_url) }}" alt="{{ $product->name }}">
                            <div class="product-overlay">
                                <p class="product-name">{{ $product->name }}</p>
                                <p class="product-price">{{ number_format($product->price, 0) }} ₽</p>
                            </div>
                            <button class="favorite-btn {{ in_array($product->id, $favoriteIds) ? 'active' : '' }}"
                                    data-product="{{ $product->id }}">
                                <svg class="heart-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                                <svg class="heart-filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="product-info">
                            <p class="product-name-bottom">{{ $product->name }}</p>
                            <p class="product-price-bottom">{{ number_format($product->price, 0) }} ₽</p>
                        </div>
                    </a>
                </div>
            @empty
                <p>Товары не найдены</p>
            @endforelse
        </div>
        @if($products->hasPages())
            <div class="portfolio-pagination">
                {{-- Кнопка "Назад" --}}
                @if($products->onFirstPage())
                    <button class="portfolio-page-btn" disabled>‹</button>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="portfolio-page-btn">‹</a>
                @endif

                {{-- Номера страниц --}}
                @foreach(range(1, $products->lastPage()) as $i)
                    @if($i == $products->currentPage())
                        <button class="portfolio-page-btn active">{{ $i }}</button>
                    @else
                        <a href="{{ $products->url($i) }}" class="portfolio-page-btn">{{ $i }}</a>
                    @endif
                @endforeach

                {{-- Кнопка "Вперёд" --}}
                @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="portfolio-page-btn">›</a>
                @else
                    <button class="portfolio-page-btn" disabled>›</button>
                @endif
            </div>
        @endif
    </div>
@endsection
@push('scripts')
    <script>
        document.querySelectorAll('.favorite-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                fetch('{{ route("favorites.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ product_id: this.dataset.product })
                })
                    .then(r => r.json())
                    .then(data => this.classList.toggle('active', data.status === 'added'));
            });
        });
    </script>
@endpush
