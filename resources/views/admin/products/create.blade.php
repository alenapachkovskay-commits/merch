@extends('layouts.admin')

@section('content')
    <h1>Новый товар</h1>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @include('admin.products.form')
        <button type="submit">Сохранить</button>
        <a href="{{ route('admin.products.index') }}">Отмена</a>
    </form>
@endsection
