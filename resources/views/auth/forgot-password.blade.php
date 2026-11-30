@extends('layouts.app')

@section('title', 'Забыли пароль')

@section('content')
    <div class="auth-page">
        <div class="auth-card">
            <h1 class="page-title">Восстановление пароля</h1>
            <p class="auth-subtitle">Введите email, указанный при регистрации. Мы отправим ссылку для сброса пароля.</p>

            @if(session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                <p class="form-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-submit">Отправить ссылку</button>
            </form>

            <div class="auth-links">
                <a href="{{ route('login') }}">← Вернуться ко входу</a>
            </div>
        </div>
    </div>
@endsection
