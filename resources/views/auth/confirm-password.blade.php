@extends('layouts.app')

@section('title', 'Подтверждение пароля')

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <h1 class="auth-title">Подтвердите пароль</h1>

            <p class="auth-subtitle">
                Это защищённая область. Пожалуйста, подтвердите свой пароль, чтобы продолжить.
            </p>

            <form method="POST" action="{{ route('password.confirm') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" id="password" name="password" class="form-input" required autofocus>
                    @error('password')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">Подтвердить</button>
            </form>
        </div>
    </div>
@endsection
