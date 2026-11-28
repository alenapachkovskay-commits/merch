<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yong.lixx')</title>
    <!-- Подключаем ТВОЙ CSS вместо Vite -->
    <link rel="stylesheet" href="{{ asset('css/merch.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
