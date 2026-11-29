@extends('layouts.admin')
@section('content')
    <h1>Отзывы</h1>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Фото</th>
            <th>Товар</th>
            <th>Автор</th>
            <th>Рейтинг</th>
            <th>Статус</th>
            <th>Дата</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($reviews as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>
                    @if($r->image_url)
                        <img src="{{ asset('storage/' . $r->image_url) }}" width="50" style="border-radius:4px;">
                    @else
                        —
                    @endif
                </td>
                <td>{{ $r->product->name ?? '—' }}</td>
                <td>{{ $r->name }}</td>
                <td>{{ $r->rating }}★</td>
                <td>
                <span style="padding:4px 8px;border-radius:4px;background:{{ $r->moderation_status === 'approved' ? '#d4edda' : ($r->moderation_status === 'rejected' ? '#f8d7da' : '#fff3cd') }}">
                    {{ $r->moderation_status }}
                </span>
                </td>
                <td>{{ $r->created_at->format('d.m.Y') }}</td>
                <td class="actions">
                    <a href="{{ route('admin.reviews.edit', $r) }}">Модерировать</a>
                    <form action="{{ route('admin.reviews.destroy', $r) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Удалить?')">Удал.</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $reviews->links() }}
@endsection
