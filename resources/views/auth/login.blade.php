@extends('layouts.app')

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <h1 class="auth-title">Вход</h1>

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required autofocus>
                    @error('email')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                    @error('password')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember">
                        <span>Запомнить меня</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">Войти</button>

                <div class="auth-links">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="auth-link">Забыли пароль?</a>
                    @endif
                    <a href="{{ route('register') }}" class="auth-link">Нет аккаунта? Зарегистрироваться</a>
                </div>
            </form>
        </div>
    </div>
@endsection
