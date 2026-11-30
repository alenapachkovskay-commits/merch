<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админка</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<aside class="sidebar">
    <h2>Yong.lixx</h2>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Главная</a>
        <a href="{{ route('admin.products.index') }}">Товары</a>
        <a href="{{ route('admin.categories.index') }}">Категории</a>
        <a href="{{ route('admin.reviews.index') }}">Отзывы</a>
        <a href="{{ route('admin.orders.index') }}">Заказы</a>
        <a href="{{ route('admin.promocodes.index') }}">Промокоды</a>
        <a href="{{ route('home') }}">← На сайт</a>
    </nav>
</aside>
<main class="admin-content">
    @yield('content')
</main>
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }
</script>
</body>
</html>
