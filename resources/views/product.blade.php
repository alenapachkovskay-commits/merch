@extends('layouts.app')

@section('content')
    <div class="product-page">
        <h1 class="product-page-title">Карточка товара</h1>
        <a href="{{ route('merch') }}" class="back-btn">← Назад к мерчу</a>
        <div class="product-top">
            <div class="product-photo">
                <img src="{{ asset('images/merch/' . $product->image_url) }}" alt="{{ $product->name }}">
            </div>

            <div class="product-side">
                <h2 class="product-title">{{ $product->name }}</h2>
                <p class="product-price-big">{{ number_format($product->price, 0) }} ₽</p>

                <div class="product-actions">
                    @if($cartItem)
                        <div class="cart-counter">
                            <button class="counter-btn" onclick="changeQty({{ $cartItem->id }}, -1)">−</button>
                            <span id="qty-{{ $cartItem->id }}">{{ $cartItem->quantity }}</span>
                            <button class="counter-btn" onclick="changeQty({{ $cartItem->id }}, 1)">+</button>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.store') }}" id="addToCartForm">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn-cart">В корзину</button>
                        </form>
                    @endif

                    <button class="btn-fav {{ $isFavorite ? 'active' : '' }}" data-product="{{ $product->id }}">
                        ♥
                    </button>
                </div>

                <h3 class="section-title">Описание</h3>
                <p class="product-desc-full">{{ $product->description }}</p>
            </div>
        </div>

        <div class="reviews-block">
            <h3 class="section-title">Отзывы({{ $product->reviews->count() }})</h3>

            @forelse($product->reviews as $rev)
                <div class="review-item">
                    <p class="review-author">{{ $rev->name }} <span class="stars">★ {{ $rev->rating }}</span></p>
                    <p class="review-text">{{ $rev->text }}</p>
                    @if($rev->image_url)
                        <img src="{{ asset('storage/' . $rev->image_url) }}" class="review-photo" alt="фото">
                    @endif
                    <p class="review-date">{{ $rev->created_at->format('d.m.Y H:i') }}</p>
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
                <input type="text" name="name" class="form-input" required>

                <p class="form-label">Email*</p>
                <input type="email" name="email" class="form-input" required>

                <p class="form-label">Отзыв*</p>
                <textarea name="text" class="form-textarea" required></textarea>

                <p class="form-label">Прикрепить фото</p>
                <input type="file" name="image" accept="image/*" required>

                <button type="submit" class="btn-submit-review">Оставить отзыв</button>
                <p class="moderation-note">Перед публикацией отзывы проходят модерацию</p>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // раскрытие формы
        document.getElementById('toggleReviewForm').addEventListener('click', function() {
            const f = document.getElementById('reviewForm');
            f.style.display = f.style.display === 'none' ? 'block' : 'none';
        });

        // звёзды рейтинга
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('ratingInput');
        stars.forEach(s => s.addEventListener('click', () => {
            const v = s.dataset.value;
            ratingInput.value = v;
            stars.forEach(st => st.classList.toggle('filled', st.dataset.value <= v));
        }));
        // Счётчик корзины
        function changeQty(itemId, delta) {
            fetch('{{ url("cart") }}/' + itemId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity: delta > 0 ? parseInt(document.getElementById('qty-' + itemId).innerText) + 1 : parseInt(document.getElementById('qty-' + itemId).innerText) - 1 })
            }).then(() => location.reload());
        }

        // Избранное
        document.querySelectorAll('.btn-fav').forEach(btn => {
            btn.addEventListener('click', function() {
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

        // Форма "В корзину" → после добавления перезагружаем страницу
        const form = document.getElementById('addToCartForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ product_id: {{ $product->id }} })
                }).then(() => location.reload());
            });
        }
    </script>
@endpush
