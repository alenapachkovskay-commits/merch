@extends('layouts.admin')

@section('content')
    <h1>Панель управления</h1>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Товары</h3>
            <p class="stat-number">{{ $productsCount }}</p>
            <a href="{{ route('admin.products.index') }}">Управление →</a>
        </div>
        <div class="stat-card">
            <h3>Категории</h3>
            <p class="stat-number">{{ $categoriesCount }}</p>
            <a href="{{ route('admin.categories.index') }}">Управление →</a>
        </div>
        <div class="stat-card">
            <h3>Отзывы на модерации</h3>
            <p class="stat-number">{{ $pendingReviews }}</p>
            <a href="{{ route('admin.reviews.index') }}">Проверить →</a>
        </div>
        <div class="stat-card">
            <h3>Заказы</h3>
            <p class="stat-number">{{ $ordersCount }}</p>
            <a href="{{ route('admin.orders.index') }}">Смотреть →</a>
        </div>
    </div>

    @if($pendingReviews > 0)
        <div class="alert-warning" style="background:#fff3cd;color:#856404;padding:15px;border-radius:8px;margin-top:20px;">
            ⚠️ У вас {{ $pendingReviews }} отзывов, ожидающих модерации
        </div>
    @endif
@endsection
