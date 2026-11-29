@extends('layouts.admin')
@section('content')
    <div class="admin-header">
        <h1>Категории</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn-add">+ Добавить</a>
    </div>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Название</th><th>Slug</th><th>Товаров</th><th>Действия</th></tr></thead>
        <tbody>
        @foreach($categories as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->slug }}</td>
                <td>{{ $c->products->count() }}</td>
                <td class="actions">
                    <a href="{{ route('admin.categories.edit', $c) }}">Ред.</a>
                    <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Удалить?')">Удал.</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
