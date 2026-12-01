<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yong.lixx')</title>
    <!-- Подключаем ТВОЙ CSS вместо Vite -->
    <link rel="stylesheet" href="{{ asset('css/merch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">


</head>
<body>
<header class="site-header">
        @include('partials.header')
</header>

<!-- Hero-секция (только для главной) -->
@hasSection('hero')
    @yield('hero')
@endif

<main class="site-main">
    <div class="container">
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</main>

<footer class="site-footer">
        @include('partials.footer')
</footer>
<script src="{{ asset('js/lightbox.js') }}"></script>
@stack('scripts')
</body>
</html>
