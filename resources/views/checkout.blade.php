@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
    <div class="checkout-page">
        <div class="checkout-header">
            <a href="{{ route('cart.index') }}" class="back-link">← Назад в корзину</a>
            <h1 class="page-title">Оформление заказа</h1>
        </div>

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $e)
                    <p>{{ $e }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="checkout-layout">
            @csrf

            <div class="checkout-main">
                <p class="checkout-user-info">
                    Вы авторизировались как <b>{{ auth()->user()->name }}</b> ({{ auth()->user()->email }})
                </p>

                <!-- Доставка -->
                <div class="checkout-section">
                    <h2 class="section-title">Доставка</h2>
                    @foreach($deliveryMethods as $dm)
                        <label class="radio-card">
                            <input type="radio" name="delivery_method_id" value="{{ $dm->id }}"
                                   data-price="{{ $dm->price_min ?? 0 }}"
                                   data-type="{{ $dm->type ?? 'cdek' }}"
                                {{ old('delivery_method_id', $dm->id) == $dm->id ? 'checked' : '' }}>
                            <div class="radio-card-body">
                                <p class="radio-card-title">{{ $dm->name }}
                                    <span class="radio-card-price">
                                    {{ ($dm->price_min ?? 0) > 0 ? number_format($dm->price_min, 0) . ' ₽' : '+0 ₽' }}
                                </span>
                                </p>
                                @if($dm->description)
                                    <p class="radio-card-desc">{{ $dm->description }}</p>
                                @endif
                            </div>
                        </label>
                    @endforeach

                    <div class="form-group" id="addressBlock">
                        <label for="delivery_address">Адрес доставки (город, улица, дом)*</label>
                        <input type="text" id="delivery_address" name="delivery_address"
                               value="{{ old('delivery_address') }}" maxlength="500">
                        @error('delivery_address')
                        <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Комментарий -->
                <div class="checkout-section">
                    <h2 class="section-title">Комментарий к заказу</h2>
                    <div class="form-group">
                        <textarea name="comment" rows="4" maxlength="1000" class="form-textarea">{{ old('comment') }}</textarea>
                    </div>
                </div>

                <!-- Получатель -->
                <div class="checkout-section">
                    <h2 class="section-title">Получатель</h2>

                    <div class="form-group">
                        <label for="recipient_name">ФИО (полностью)*</label>
                        <input type="text" id="recipient_name" name="recipient_name"
                               value="{{ old('recipient_name', auth()->user()->name) }}"
                               maxlength="150"
                               pattern="[а-яА-ЯёЁ\s\-]+"
                               title="Только русские буквы, пробелы и дефис"
                               required>
                        @error('recipient_name')
                        <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="recipient_email">Email*</label>
                        <input type="email" id="recipient_email" name="recipient_email"
                               value="{{ old('recipient_email', auth()->user()->email) }}"
                               required>
                        @error('recipient_email')
                        <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="recipient_phone">Телефон*</label>
                        <input type="tel" id="recipient_phone" name="recipient_phone"
                               value="{{ old('recipient_phone', auth()->user()->phone) }}"
                               pattern="[0-9+\s\-\(\)]{10,20}"
                               placeholder="+79123456789" required>
                        @error('recipient_phone')
                        <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Оплата -->
                <div class="checkout-section">
                    <h2 class="section-title">Способ оплаты</h2>
                    @foreach($paymentMethods as $pm)
                        <label class="radio-card">
                            <input type="radio" name="payment_method_id" value="{{ $pm->id }}"
                                {{ old('payment_method_id', $pm->id) == $pm->id ? 'checked' : '' }}>
                            <div class="radio-card-body">
                                <p class="radio-card-title">{{ $pm->name }}</p>
                                @if($pm->description)
                                    <p class="radio-card-desc">{{ $pm->description }}</p>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>

                <!-- Согласие -->
                <div class="checkout-section consent-block">
                    <label class="checkbox-label">
                        <input type="checkbox" name="consent_given" value="1"
                               {{ old('consent_given') ? 'checked' : '' }} required>
                        <span>Согласие на обработку персональных данных*</span>
                    </label>
                    @error('consent_given')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Сайдбар -->
            <div class="checkout-sidebar">
                <div class="checkout-items">
                    @foreach($items as $item)
                        <div class="checkout-item">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                            <p class="checkout-item-name">{{ $item->product->name }}</p>
                            <p class="checkout-item-qty">{{ $item->quantity }} шт</p>
                            <p class="checkout-item-price">
                                {{ number_format($item->product->price * $item->quantity, 0) }} ₽
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="checkout-summary">
                    <p class="summary-row">
                        <span>Сумма по товарам</span>
                        <span>{{ number_format($subtotal, 0) }} ₽</span>
                    </p>
                    @if($discount > 0)
                        <p class="summary-row discount-row">
                            <span>Скидка по купону {{ $promocode->code }}</span>
                            <span>−{{ number_format($discount, 0) }} ₽</span>
                        </p>
                    @endif
                    <p class="summary-row">
                        <span>Стоимость доставки</span>
                        <span id="shippingCost">0 ₽</span>
                    </p>
                    <p class="summary-row total-row">
                        <span>Итого:</span>
                        <span id="checkoutTotal">{{ number_format($subtotal - $discount, 0) }} ₽</span>
                    </p>
                    <button type="submit" class="btn-confirm-order">Подтвердить заказ</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        const deliveryRadios = document.querySelectorAll('input[name="delivery_method_id"]');
        const addressBlock = document.getElementById('addressBlock');
        const shippingCostEl = document.getElementById('shippingCost');
        const totalEl = document.getElementById('checkoutTotal');
        const subtotal = {{ $subtotal }};
        const discount = {{ $discount }};

        function recalc() {
            const checked = document.querySelector('input[name="delivery_method_id"]:checked');
            if (!checked) return;

            const price = parseInt(checked.dataset.price || 0);
            const type = checked.dataset.type;

            shippingCostEl.textContent = price.toLocaleString('ru-RU') + ' ₽';
            totalEl.textContent = (subtotal - discount + price).toLocaleString('ru-RU') + ' ₽';

            addressBlock.style.display = type === 'pickup' ? 'none' : 'block';
            document.getElementById('delivery_address').required = (type !== 'pickup');
        }

        deliveryRadios.forEach(r => r.addEventListener('change', recalc));
        recalc();
    </script>
@endpush
