@extends('layouts.admin')
@section('content')
    <h1>Заказ #{{ $order->id }}</h1>

    <div style="background:white;padding:20px;border-radius:8px;margin-bottom:20px;">
        <h3>Информация о заказе</h3>
        <p><b>Дата:</b> {{ $order->created_at->format('d.m.Y H:i') }}</p>
        <p><b>Покупатель:</b> {{ $order->user->name ?? '—' }} ({{ $order->user->email ?? '' }})</p>
        <p><b>Телефон:</b> {{ $order->recipient_phone }}</p>
        <p><b>Адрес:</b> {{ $order->delivery_address ?? 'Самовывоз' }}</p>
        <p><b>Доставка:</b> {{ $order->deliveryMethod->name ?? '—' }}</p>
        <p><b>Оплата:</b> {{ $order->paymentMethod->name ?? '—' }}</p>
        <p><b>Сумма:</b> {{ number_format($order->total, 0) }} ₽</p>
    </div>

    <div style="background:white;padding:20px;border-radius:8px;margin-bottom:20px;">
        <h3>Состав заказа</h3>
        <table class="admin-table">
            <thead><tr><th>Товар</th><th>Кол-во</th><th>Цена</th></tr></thead>
            <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Товар удалён' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price_at_purchase * $item->quantity, 0) }} ₽</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @if($errors->any())
        <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p style="margin:0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="admin-form">
        @csrf @method('PATCH')

        <label>Статус оплаты
            <select name="payment_status" required>
                @foreach(\App\Models\Order::$paymentStatuses as $key => $label)
                    <option value="{{ $key }}" {{ $order->payment_status === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('payment_status')
            <span style="color:#c0392b;font-size:13px;">{{ $message }}</span>
            @enderror
        </label>

        <label>Статус доставки
            <select name="shipping_status" id="shippingStatus" required>
                @foreach(\App\Models\Order::$shippingStatuses as $key => $label)
                    <option value="{{ $key }}" {{ $order->shipping_status === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('shipping_status')
            <span style="color:#c0392b;font-size:13px;">{{ $message }}</span>
            @enderror
            <small style="display:block;color:#666;margin-top:4px;">
                Текущий статус: <b>{{ $order->shipping_status_text }}</b>.
                Доступные переходы:
                @php
                    $allowed = [
                        'new' => ['processing', 'cancelled'],
                        'processing' => ['shipped', 'cancelled'],
                        'shipped' => ['delivered'],
                        'delivered' => [],
                        'cancelled' => [],
                    ];
                    $next = $allowed[$order->shipping_status] ?? [];
                @endphp
                @if(empty($next))
                    <i>финальный статус, изменение невозможно</i>
                @else
                    @foreach($next as $s)
                        <span class="status-badge status-{{ $s }}">{{ \App\Models\Order::$shippingStatuses[$s] }}</span>
                    @endforeach
                @endif
            </small>
        </label>

        <label id="trackingBlock" style="{{ in_array($order->shipping_status, ['shipped', 'delivered']) ? '' : 'display:none;' }}">
            Трек-номер СДЭК
            <input type="text" name="cdek_tracking_number"
                   id="trackingInput"
                   value="{{ $order->cdek_tracking_number }}"
                   placeholder="Например: 1234567890">
            @error('cdek_tracking_number')
            <span style="color:#c0392b;font-size:13px;">{{ $message }}</span>
            @enderror
        </label>

        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.orders.index') }}">Отмена</a>
    </form>

    <script>
        const shippingSelect = document.getElementById('shippingStatus');
        const trackingBlock = document.getElementById('trackingBlock');
        const trackingInput = document.getElementById('trackingInput');
        const isCdek = {{ $order->deliveryMethod && $order->deliveryMethod->type === 'cdek' ? 'true' : 'false' }};

        function updateTrackingVisibility() {
            const val = shippingSelect.value;
            const needsTracking = isCdek && (val === 'shipped' || val === 'delivered');
            trackingBlock.style.display = needsTracking ? 'block' : 'none';
            trackingInput.required = needsTracking;
        }

        shippingSelect.addEventListener('change', updateTrackingVisibility);
        updateTrackingVisibility();
    </script>
@endsection
