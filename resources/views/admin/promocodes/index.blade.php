@extends('layouts.admin')
@section('content')
    <div class="admin-header">
        <h1>Промокоды</h1>
        <a href="{{ route('admin.promocodes.create') }}" class="btn-add">+ Добавить</a>
    </div>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <table class="admin-table">
        <thead><tr><th>Код</th><th>Тип</th><th>Значение</th><th>Использовано</th><th>Лимит</th><th>До</th><th>Активен</th><th>Действия</th></tr></thead>
        <tbody>
        @foreach($promocodes as $p)
            <tr>
                <td><b>{{ $p->code }}</b></td>
                <td>{{ $p->discount_type === 'percent' ? '%' : '₽' }}</td>
                <td>{{ $p->discount_value }}</td>
                <td>{{ $p->used_count ?? 0 }}</td>
                <td>{{ $p->usage_limit ?? '∞' }}</td>
                <td>{{ $p->expires_at ? $p->expires_at->format('d.m.Y') : '∞' }}</td>
                <td>{{ $p->is_active ? '✓' : '✗' }}</td>
                <td class="actions">
                    <a href="{{ route('admin.promocodes.edit', $p) }}">Ред.</a>
                    <form action="{{ route('admin.promocodes.destroy', $p) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Удалить?')">Удал.</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
