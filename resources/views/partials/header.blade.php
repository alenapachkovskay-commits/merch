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
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="admin-link">Админ</a>
            @endif
            <a href="{{ route('favorites.index') }}">Избранное</a>
            <a href="{{ route('cart.index') }}">Корзина</a>

            <a href="{{ route('dashboard') }}" class="profile-icon">
                @if(auth()->user()->avatar)
                    <img class="header-avatar" src="{{ asset('images/avatars/' . auth()->user()->avatar) }}" alt="Профиль">
                @else
                    <img src="{{ asset('images/icons/profile.svg') }}" alt="Профиль">
                @endif
            </a>
        @else
            <a href="{{ route('login') }}" class="profile-icon">
                <img src="{{ asset('images/icons/profile.svg') }}" alt="Войти">
            </a>
        @endauth
    </nav>
</div>
