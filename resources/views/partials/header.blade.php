<div class="header-inner">
    <div class="header-left">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/icons/yong-logo.svg') }}" alt="Yong.lixx" class="logo">
        </a>
        <span class="tagline">Designed with passion</span>
    </div>

    <nav class="header-nav">
        <a href="{{ route('about') }}">Обо мне</a>
        <a href="{{ route('portfolio') }}">Портфолио</a>
        <a href="{{ route('merch') }}">Мерч</a>

        @auth
            {{-- Если пользователь залогинен --}}
            <a href="{{ route('dashboard') }}" class="profile-icon">
                <img src="{{ asset('images/icons/profile.svg') }}" alt="Профиль">
            </a>
        @else
            {{-- Если гость --}}
            <a href="{{ route('login') }}" class="profile-icon">
                <img src="{{ asset('images/icons/profile.svg') }}" alt="Войти">
            </a>
        @endauth
    </nav>
</div>
