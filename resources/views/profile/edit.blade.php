@extends('layouts.app')

@section('title', 'Редактировать профиль — Yong.lixx')

@section('content')
    <div class="profile-edit-page">
        <div class="profile-edit-header">
            <h1 class="page-title">Редактировать профиль</h1>
            <a href="{{ route('dashboard') }}" class="back-link">← Вернуться в аккаунт</a>
        </div>

        @if(session('status'))
            <div class="edit-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="profile-edit-form">
            @csrf
            @method('PATCH')

            <!-- Фото -->
            <div class="form-group-avatar">
                <div class="avatar-circle-preview">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('images/avatars/' . auth()->user()->avatar) }}" alt="">
                    @endif
                </div>
                <label for="avatar" class="btn-avatar">выбрать новое фото</label>
                <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" hidden>
                @error('avatar')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            <!-- ФИО -->
            <div class="form-group">
                <label for="name">ФИО(полностью)*</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', auth()->user()->name) }}"
                       maxlength="150"
                       pattern="[а-яА-ЯёЁ\s\-]+"
                       title="Только русские буквы, пробелы и дефис"
                       required>
                @error('name')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Телефон (только цифры) -->
            <div class="form-group">
                <label for="phone">Контактный телефон*</label>
                <input type="tel" id="phone" name="phone"
                       value="{{ old('phone', auth()->user()->phone) }}"
                       inputmode="numeric"
                       pattern="[0-9+\s\-\(\)]{10,20}"
                       placeholder="+79123456789" required>
                @error('phone')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Пароль -->
            <div class="form-group">
                <label for="password">Изменить пароль</label>
                <input type="password" id="password" name="password"
                       placeholder="6–20 символов, буквы и цифры"
                       minlength="6" maxlength="20">
                @error('password')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email*</label>
                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                @error('email')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Согласия -->
            <div class="form-group-checkbox">
                <label class="checkbox-label">
                    <input type="checkbox" name="consent_personal" value="1" {{ old('consent_personal', auth()->user()->consent_personal ?? false) ? 'checked' : '' }}>
                    <span>Согласие на обработку персональных данных*</span>
                </label>
                @error('consent_personal')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group-checkbox">
                <label class="checkbox-label">
                    <input type="checkbox" name="consent_notifications" value="1" {{ old('consent_notifications', auth()->user()->consent_notifications ?? false) ? 'checked' : '' }}>
                    <span>Хочу получать уведомления об акциях по почту</span>
                </label>
            </div>

            <button type="submit" class="btn-save">Сохранить изменения</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Только цифры в поле телефона
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });

        // Превью аватара при выборе файла
        document.getElementById('avatar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const preview = document.querySelector('.avatar-circle-preview');
                    preview.innerHTML = '<img src="' + ev.target.result + '" alt="">';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
