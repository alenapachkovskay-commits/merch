@extends('layouts.admin')
@section('content')
    <h1>Новая категория</h1>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="admin-form">
        @csrf
        <label>Название<input type="text" name="name" value="{{ old('name') }}" required></label>
        <label>Slug (латиница)<input type="text" name="slug" value="{{ old('slug') }}" required></label>
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.categories.index') }}">Отмена</a>
    </form>
@endsection
