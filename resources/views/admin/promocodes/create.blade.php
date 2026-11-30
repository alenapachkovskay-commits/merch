@extends('layouts.admin')
@section('content')
    <h1>Новый промокод</h1>
    <form action="{{ route('admin.promocodes.store') }}" method="POST" class="admin-form">
        @csrf
        <label>Код<input type="text" name="code" value="{{ old('code') }}" required style="text-transform:uppercase;"></label>
        <label>Тип скидки
            <select name="discount_type" required>
                <option value="percent">Процент (%)</option>
                <option value="fixed">Фиксированная сумма (₽)</option>
            </select>
        </label>
        <label>Значение скидки<input type="number" name="discount_value" step="0.01" value="{{ old('discount_value') }}" required></label>
        <label>Лимит использований (необязательно)<input type="number" name="usage_limit" min="1" value="{{ old('usage_limit') }}"></label>
        <label>Действует до (необязательно)<input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"></label>
        <label style="flex-direction:row;align-items:center;gap:10px;">
            <input type="checkbox" name="is_active" value="1" checked> Активен
        </label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.promocodes.index') }}">Отмена</a>
    </form>
@endsection
