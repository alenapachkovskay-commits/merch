@extends('layouts.app')

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <h1 class="auth-title">Регистрация</h1>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">ФИО</label>
                    <input type="text" id="name" name="name" class="form-input"
                           value="{{ old('name') }}"
                           maxlength="150"
                           pattern="[а-яА-ЯёЁ\s\-]+"
                           title="Только русские буквы, пробелы и дефис"
                           required autofocus>
                    @error('name')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email') }}" required>
                    @error('email')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="tel" id="phone" name="phone" class="form-input"
                           value="{{ old('phone') }}"
                           pattern="[0-9+\s\-\(\)]{10,20}"
                           placeholder="+7 (___) ___-__-__">
                    @error('phone')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-input"
                           minlength="6" maxlength="20"
                           title="От 6 до 20 символов, буквы и цифры"
                           required>
                    @error('password')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Подтвердите пароль</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input" minlength="6" maxlength="20" required>
                </div>

                <button type="submit" class="btn-submit">Зарегистрироваться</button>

                <div class="auth-links">
                    <a href="{{ route('login') }}" class="auth-link">Уже есть аккаунт? Войти</a>
                </div>
            </form>
        </div>
    </div>
@endsection
