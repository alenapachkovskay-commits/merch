@extends('layouts.admin')
@section('content')
    <h1>Новый файл</h1>
    <form action="{{ route('admin.downloads.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        <label>Название<input type="text" name="title" required></label>
        <label>Файл<input type="file" name="file" required></label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.downloads.index') }}">Отмена</a>
    </form>
@endsection
