@extends('layouts.app')

@section('content')
    <div class="product-page">
        <div class="product-page-header">
            <h1 class="product-page-title">Карточка товара</h1>
            <a href="{{ route('merch') }}" class="back-btn">Назад к мерчу →</a>
        </div>

        <div class="product-top">
            <div class="product-photo">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>

            <div class="product-side">
                <h2 class="product-title">{{ $product->name }}</h2>
                <p class="product-price-big">{{ number_format($product->price, 0) }} ₽</p>

                <div class="product-actions">
                    @if($cartItem)
                        <div class="cart-counter">
                            <button type="button" class="counter-btn" onclick="changeQty({{ $cartItem->id }}, -1)">−</button>
                            <span class="counter-text" id="qty-{{ $cartItem->id }}" data-qty="{{ $cartItem->quantity }}">
                                В корзине {{ $cartItem->quantity }} шт
                            </span>
                            <button type="button" class="counter-btn" onclick="changeQty({{ $cartItem->id }}, 1)">+</button>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.store') }}" id="addToCartForm">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn-cart">В корзину</button>
                        </form>
                    @endif

                    <button class="btn-fav {{ $isFavorite ? 'active' : '' }}" data-product="{{ $product->id }}" type="button">
                        <svg class="heart-outline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <svg class="heart-filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </button>
                </div>

                <h3 class="section-title">Описание</h3>
                <p class="product-desc-full collapsed" id="productDesc">{{ $product->description }}</p>
                <button type="button" class="btn-read-more" id="toggleDesc" style="display:none;">Читать дальше</button>
            </div>
        </div>

        <div class="reviews-block">
            <h3 class="section-title">Отзывы({{ $product->reviews->count() }})</h3>

            @forelse($product->reviews as $rev)
                <div class="review-item">
                    @if($rev->image_url)
                        <img src="{{ asset('storage/' . $rev->image_url) }}" class="review-photo" alt="фото">
                    @endif
                    <div class="review-content">
                        <p class="review-author">{{ $rev->name }} <span class="stars">★ {{ $rev->rating }}</span></p>
                        <p class="review-text">{{ $rev->text }}</p>
                        <p class="review-date">{{ $rev->created_at->format('d.m.Y H:i') }}</p>
                    </div>
                </div>
            @empty
                <p class="no-reviews">Отзывов ещё никто не оставил</p>
            @endforelse

            <button id="toggleReviewForm" class="btn-write-review">Написать отзыв</button>

            <form id="reviewForm" action="{{ route('reviews.store', $product->id) }}" method="POST" enctype="multipart/form-data" style="display:none;">
                @csrf
                <p class="form-label">Рейтинг*</p>
                <div class="star-rating">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star" data-value="{{ $i }}">★</span>
                    @endfor
                    <input type="hidden" name="rating" id="ratingInput" value="5">
                </div>

                <p class="form-label">Имя*</p>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" maxlength="150" required>
                @error('name')
                <p class="form-error">{{ $message }}</p>
                @enderror
                <p class="form-label">Email*</p>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                @error('email')
                <p class="form-error">{{ $message }}</p>
                @enderror
                <p class="form-label">Отзыв*</p>
                <textarea name="text" class="form-textarea" maxlength="2000" required></textarea>
                @error('text')
                <p class="form-error">{{ $message }}</p>
                @enderror
                <p class="form-label">Прикрепить фото*</p>
                <input type="file" name="image" accept="image/*" required>

                <button type="submit" class="btn-submit-review">Оставить отзыв</button>
                <p class="moderation-note">Перед публикацией отзывы проходят модерацию</p>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const csrfToken = '{{ csrf_token() }}';

        // ===== Раскрытие формы отзыва =====
        document.getElementById('toggleReviewForm').addEventListener('click', function() {
            const f = document.getElementById('reviewForm');
            f.style.display = f.style.display === 'none' ? 'block' : 'none';
        });

        // ===== Звёзды рейтинга =====
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('ratingInput');
        stars.forEach(st => st.classList.toggle('filled', st.dataset.value <= ratingInput.value));
        stars.forEach(s => s.addEventListener('click', () => {
            const v = s.dataset.value;
            ratingInput.value = v;
            stars.forEach(st => st.classList.toggle('filled', st.dataset.value <= v));
        }));

        // ===== Сворачивание описания =====
        const desc = document.getElementById('productDesc');
        const toggleBtn = document.getElementById('toggleDesc');
        if (desc && toggleBtn) {
            if (desc.scrollHeight > desc.clientHeight) {
                toggleBtn.style.display = 'inline-block';
            }
            toggleBtn.addEventListener('click', function () {
                const isCollapsed = desc.classList.toggle('collapsed');
                this.textContent = isCollapsed ? 'Читать дальше' : 'Свернуть';
            });
        }

        // ===== Избранное =====
        document.querySelectorAll('.btn-fav').forEach(btn => {
            btn.addEventListener('click', function() {
                fetch('{{ route("favorites.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ product_id: this.dataset.product })
                })
                    .then(r => r.json())
                    .then(data => this.classList.toggle('active', data.status === 'added'));
            });
        });

        // ===== HTML-шаблоны =====
        function addToCartFormHTML() {
            return `
            <form method="POST" action="{{ route('cart.store') }}" id="addToCartForm">
                @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn-cart">В корзину</button>
            </form>`;
        }

        function counterHTML(itemId, qty) {
            return `
            <div class="cart-counter">
                <button type="button" class="counter-btn" onclick="changeQty(${itemId}, -1)">−</button>
                <span class="counter-text" id="qty-${itemId}" data-qty="${qty}">В корзине ${qty} шт</span>
                <button type="button" class="counter-btn" onclick="changeQty(${itemId}, 1)">+</button>
            </div>`;
        }

        // ===== Счётчик корзины =====
        function changeQty(itemId, delta) {
            const el = document.getElementById('qty-' + itemId);
            if (!el) return;
            const newQty = parseInt(el.dataset.qty) + delta;

            if (newQty <= 0) {
                fetch('/cart/' + itemId, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                }).then(() => {
                    el.closest('.cart-counter').outerHTML = addToCartFormHTML();
                    bindAddToCart();
                });
                return;
            }

            fetch('/cart/' + itemId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantity: newQty })
            })
                .then(r => r.json())
                .then(() => {
                    el.textContent = 'В корзине ' + newQty + ' шт';
                    el.dataset.qty = newQty;
                });
        }

        // ===== Форма "В корзину" =====
        function bindAddToCart() {
            const form = document.getElementById('addToCartForm');
            if (!form) return;
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: {{ $product->id }} })
                })
                    .then(r => r.json())
                    .then(data => {
                        // data.id — реальный ID из БД, data.quantity — количество
                        form.outerHTML = counterHTML(data.id, data.quantity);
                    });
            });
        }
        bindAddToCart();
    </script>
@endpush
