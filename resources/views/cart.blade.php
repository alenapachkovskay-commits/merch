@extends('layouts.app')

@section('title', 'Корзина — Yong.lixx')

@section('content')
    <div class="cart-page">
        <div class="cart-top">
            <h1 class="page-title">Корзина</h1>
            <a href="{{ route('dashboard') }}" class="back-link">Вернуться в профиль →</a>
        </div>

        @include('partials.cart-tabs', ['active' => 'cart'])

        @if($items->count())
            <div class="cart-layout">
                <!-- Список товаров -->
                <div class="cart-list">
                    @foreach($items as $item)
                        <div class="cart-item" id="cart-item-{{ $item->id }}" data-price="{{ $item->product->price }}">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">

                            <div class="cart-item-info">
                                <p class="cart-item-name">{{ $item->product->name }}</p>
                                <p class="cart-item-unit">{{ number_format($item->product->price, 0) }} ₽/шт</p>
                            </div>

                            <div class="qty-form">
                                <button type="button" class="qty-btn"
                                        onclick="changeCartQty({{ $item->id }}, -1)"
                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>−</button>
                                <span class="qty-value" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                                <button type="button" class="qty-btn"
                                        onclick="changeCartQty({{ $item->id }}, 1)">+</button>
                            </div>

                            <p class="cart-item-total" id="total-{{ $item->id }}">
                                {{ number_format($item->product->price * $item->quantity, 0) }} ₽
                            </p>

                            <button type="button" class="remove-btn" aria-label="Удалить"
                                    onclick="removeCartItem({{ $item->id }})">✕</button>
                        </div>
                    @endforeach
                </div>

                <!-- Сайдбар -->
                <div class="cart-sidebar">
                    <div class="promocode-box">
                        <p class="promocode-label">Введите промокод</p>
                        <div class="promocode-row">
                            <input type="text" id="promocodeInput" name="code"
                                   value="{{ session('cart_promocode_code') ?? '' }}"
                                   class="promocode-input" placeholder="Промокод">
                            <button type="button" class="promocode-btn" onclick="applyPromocode()">✓</button>
                        </div>
                        <p id="promocodeError" class="promocode-error"></p>
                    </div>

                    <div class="cart-summary">
                        <p class="summary-row">
                            <span>Товары (<span id="summaryCount">{{ $items->sum('quantity') }}</span>)</span>
                            <span id="summarySubtotal">{{ number_format($subtotal, 0) }} ₽</span>
                        </p>

                        <p class="summary-row discount-row" id="discountRow" {{ $discountAmount > 0 ? '' : 'style=display:none' }}>
                            <span id="discountLabel">Скидка по промокоду {{ $appliedPromocode }}</span>
                            <span id="summaryDiscount">−{{ number_format($discountAmount, 0) }} ₽</span>
                        </p>

                        <p class="summary-row total-row">
                            <span>Итого:</span>
                            <span id="summaryTotal">{{ number_format($total, 0) }} ₽</span>
                        </p>
                        <a href="{{ route('checkout') }}" class="btn-checkout">Оформить заказ</a>
                    </div>
                </div>
            </div>
        @else
            <p class="empty-cart">Корзина пуста</p>
            <a href="{{ route('merch') }}" class="btn-back">Перейти к покупкам</a>
        @endif
    </div>
@endsection
@push('scripts')
    <script>
        const csrfToken = '{{ csrf_token() }}';

        // Изменение количества
        function changeCartQty(itemId, delta) {
            const qtyEl = document.getElementById('qty-' + itemId);
            if (!qtyEl) return;

            const current = parseInt(qtyEl.textContent);
            const newQty = current + delta;

            if (newQty <= 0) {
                removeCartItem(itemId);
                return;
            }

            const cartItem = document.getElementById('cart-item-' + itemId);
            const unitPrice = parseInt(cartItem.dataset.price);

            document.getElementById('total-' + itemId).textContent =
                (unitPrice * newQty).toLocaleString('ru-RU') + ' ₽';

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
                .then(data => {
                    qtyEl.textContent = newQty;
                    const minusBtn = cartItem.querySelector('.qty-btn:first-child');
                    if (minusBtn) minusBtn.disabled = (newQty <= 1);
                    updateSummary(data);
                })
                .catch(err => {
                    console.error('Ошибка обновления количества:', err);
                    qtyEl.textContent = current;
                });
        }

        // Удаление товара
        function removeCartItem(itemId) {
            fetch('/cart/' + itemId, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
                .then(r => r.json())
                .then(data => {
                    const el = document.getElementById('cart-item-' + itemId);
                    if (el) el.remove();
                    updateSummary(data);

                    if (data.totalCount === 0) {
                        location.reload();
                    }
                });
        }

        // Промокод
        function applyPromocode() {
            const code = document.getElementById('promocodeInput').value;
            const errorEl = document.getElementById('promocodeError');

            fetch('/cart/promocode', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ code: code })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.error) {
                        errorEl.textContent = data.error;
                        errorEl.style.display = 'block';
                    } else {
                        errorEl.style.display = 'none';
                        updateSummary(data, code);
                    }
                });
        }

        function updateSummary(data, promocode = null) {
            document.getElementById('summaryCount').textContent = data.totalCount;
            document.getElementById('summarySubtotal').textContent = data.subtotal + ' ₽';
            document.getElementById('summaryTotal').textContent = data.total + ' ₽';

            const discountNum = parseFloat(String(data.discount).replace(/,/g, ''));
            const discountRow = document.getElementById('discountRow');

            if (discountNum > 0) {
                const code = promocode || document.getElementById('promocodeInput').value;
                document.getElementById('discountLabel').textContent =
                    'Скидка по промокоду ' + code;
                document.getElementById('summaryDiscount').textContent = '−' + data.discount + ' ₽';
                discountRow.style.display = 'flex';
            } else {
                discountRow.style.display = 'none';
            }
        }

    </script>
@endpush
