@extends('layouts.app')

@section('title', 'Восстановление пароля')

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <h1 class="auth-title">Забыли пароль?</h1>

            <p class="auth-subtitle">
                Укажите email, привязанный к аккаунту — мы отправим ссылку для сброса пароля.
            </p>

            @if(session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email') }}" required autofocus>
                    @error('email')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">Отправить ссылку</button>

                <div class="auth-links">
                    <a href="{{ route('login') }}" class="auth-link">← Вернуться ко входу</a>
                </div>
            </form>
        </div>
    </div>
@endsection
