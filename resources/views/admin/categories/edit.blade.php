@extends('layouts.admin')
@section('content')
    <h1>Редактировать: {{ $category->name }}</h1>
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="admin-form">
        @csrf @method('PATCH')
        <label>Название<input type="text" name="name" value="{{ $category->name }}" required></label>
        <label>Slug<input type="text" name="slug" value="{{ $category->slug }}" required></label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.categories.index') }}">Отмена</a>
    </form>
@endsection
