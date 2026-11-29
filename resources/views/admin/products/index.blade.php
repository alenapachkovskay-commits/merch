@extends('layouts.admin')

@section('content')
    <div class="admin-header">
        <h1>Товары</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-add">+ Добавить товар</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table class="admin-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Фото</th>
            <th>Название</th>
            <th>Категория</th>
            <th>Цена</th>
            <th>Склад</th>
            <th>Активен</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>
                    @if($p->image_url)
                        @if(str_starts_with($p->image_url, 'products/'))
                            <img src="{{ asset('storage/' . $p->image_url) }}" width="50">
                        @else
                            <img src="{{ asset('images/merch/' . $p->image_url) }}" width="50">
                        @endif
                    @endif
                </td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category->name ?? '—' }}</td>
                <td>{{ number_format($p->price, 0) }} ₽</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->is_active ? '✓' : '✗' }}</td>
                <td class="actions">
                    <a href="{{ route('admin.products.edit', $p) }}">Ред.</a>
                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Удалить?')">Удал.</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div style="margin-top:20px">{{ $products->links() }}</div>
@endsection
