@extends('layouts.app')

@section('title', 'Слишком много запросов')

@section('content')
    <div class="error-page">
        <h1>429</h1>
        <p>Слишком много запросов. Пожалуйста, подождите немного и попробуйте снова.</p>
        <a href="{{ route('home') }}" class="btn-back">На главную</a>
    </div>
@endsection
