@extends('layouts.admin')
@section('content')
    <h1>Редактировать: {{ $download->title }}</h1>
    <form action="{{ route('admin.downloads.update', $download) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf @method('PATCH')
        <label>Название<input type="text" name="title" value="{{ $download->title }}" required></label>
        <label>Новый файл (необязательно)<input type="file" name="file"></label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.downloads.index') }}">Отмена</a>
    </form>
@endsection
