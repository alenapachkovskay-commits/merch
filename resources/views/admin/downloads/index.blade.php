@extends('layouts.admin')
@section('content')
    <div class="admin-header">
        <h1>Файлы для скачивания</h1>
        <a href="{{ route('admin.downloads.create') }}" class="btn-add">+ Добавить файл</a>
    </div>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Название</th><th>Файл</th><th>Действия</th></tr></thead>
        <tbody>
        @foreach($downloads as $d)
            <tr>
                <td>{{ $d->id }}</td>
                <td>{{ $d->title }}</td>
                <td><a href="{{ asset('storage/' . $d->file_path) }}" target="_blank">Ссылка</a></td>
                <td class="actions">
                    <a href="{{ route('admin.downloads.edit', $d) }}">Ред.</a>
                    <form action="{{ route('admin.downloads.destroy', $d) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Удалить?')">Удал.</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
