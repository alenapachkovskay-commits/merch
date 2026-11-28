@extends('layouts.app')

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <h1 class="auth-title">Регистрация</h1>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">ФИО</label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" required autofocus>
                    @error('name')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required>
                    @error('email')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="tel" id="phone" name="phone" class="form-input" value="{{ old('phone') }}" placeholder="+7 (___) ___-__-__">
                    @error('phone')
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

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Подтвердите пароль</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>
                </div>

                <button type="submit" class="btn-submit">Зарегистрироваться</button>

                <div class="auth-links">
                    <a href="{{ route('login') }}" class="auth-link">Уже есть аккаунт? Войти</a>
                </div>
            </form>
        </div>
    </div>
@endsection
