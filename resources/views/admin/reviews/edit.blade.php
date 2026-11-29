@extends('layouts.admin')
@section('content')
    <h1>Модерация отзыва #{{ $review->id }}</h1>
    <div style="background:white;padding:20px;border-radius:8px;max-width:600px;">
        <p><b>Товар:</b> {{ $review->product->name ?? '—' }}</p>
        <p><b>Автор:</b> {{ $review->name }} ({{ $review->email }})</p>
        <p><b>Рейтинг:</b> {{ $review->rating }}★</p>
        <p><b>Текст:</b> {{ $review->text }}</p>
        @if($review->image_url)
            <img src="{{ asset('storage/' . $review->image_url) }}" style="max-width:200px;margin-top:10px;">
        @endif
    </div>

    <form action="{{ route('admin.reviews.update', $review) }}" method="POST" class="admin-form" style="margin-top:20px;">
        @csrf @method('PATCH')
        <label>Статус
            <select name="moderation_status" required>
                <option value="pending" {{ $review->moderation_status === 'pending' ? 'selected' : '' }}>Ожидает</option>
                <option value="approved" {{ $review->moderation_status === 'approved' ? 'selected' : '' }}>Одобрен</option>
                <option value="rejected" {{ $review->moderation_status === 'rejected' ? 'selected' : '' }}>Отклонён</option>
            </select>
        </label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.reviews.index') }}">Отмена</a>
    </form>
@endsection
