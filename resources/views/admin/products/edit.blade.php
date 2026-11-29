@extends('layouts.admin')

@section('content')
    <h1>Редактировать: {{ $product->name }}</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf @method('PATCH')
        @include('admin.products.form', ['product' => $product])
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.products.index') }}">Отмена</a>
    </form>
@endsection
