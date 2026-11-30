@extends('layouts.admin')
@section('content')
    <h1>Редактировать: {{ $promocode->code }}</h1>
    <form action="{{ route('admin.promocodes.update', $promocode) }}" method="POST" class="admin-form">
        @csrf @method('PATCH')
        <label>Код<input type="text" name="code" value="{{ $promocode->code }}" required style="text-transform:uppercase;"></label>
        <label>Тип скидки
            <select name="discount_type" required>
                <option value="percent" {{ $promocode->discount_type === 'percent' ? 'selected' : '' }}>Процент (%)</option>
                <option value="fixed" {{ $promocode->discount_type === 'fixed' ? 'selected' : '' }}>Фиксированная сумма (₽)</option>
            </select>
        </label>
        <label>Значение скидки<input type="number" name="discount_value" step="0.01" value="{{ $promocode->discount_value }}" required></label>
        <label>Лимит использований<input type="number" name="usage_limit" min="1" value="{{ $promocode->usage_limit }}"></label>
        <label>Действует до<input type="datetime-local" name="expires_at" value="{{ $promocode->expires_at ? $promocode->expires_at->format('Y-m-d\TH:i') : '' }}"></label>
        <label style="flex-direction:row;align-items:center;gap:10px;">
            <input type="checkbox" name="is_active" value="1" {{ $promocode->is_active ? 'checked' : '' }}> Активен
        </label>
        <p style="color:#888;">Использовано: {{ $promocode->used_count ?? 0 }} раз</p>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.promocodes.index') }}">Отмена</a>
    </form>
@endsection
