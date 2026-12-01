@extends('layouts.app')

@section('title', 'Новый пароль')

@section('content')
    <div class="auth-page">
        <div class="auth-container">
            <h1 class="auth-title">Новый пароль</h1>

            <form method="POST" action="{{ route('password.store') }}" class="auth-form">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email', $request->email) }}" required>
                    @error('email')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Новый пароль</label>
                    <input type="password" id="password" name="password" class="form-input"
                           minlength="6" maxlength="20" required>
                    @error('password')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Подтвердите пароль</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input" minlength="6" maxlength="20" required>
                </div>

                <button type="submit" class="btn-submit">Сохранить пароль</button>
            </form>
        </div>
    </div>
@endsection
