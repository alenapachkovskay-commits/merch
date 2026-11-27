@extends('layouts.app')

@section('title', 'Портфолио — Yong.lixx')

@section('content')
    <section class="portfolio-page">

        {{-- Заголовок страницы --}}
        <h1 class="portfolio-page-title">Мои работы</h1>

        {{-- Вводный текст --}}
        <div class="portfolio-intro">
            <p>Добро пожаловать на мою творческую площадку!</p>
            <p>Эта коллекция — прямое отражение моей страсти к динамичным персонажам и атмосферным мирам, рожденным под
                влиянием аниме, игр и поп-культуры. Здесь вы найдете смесь профессиональных проектов, личных
                экспериментов и фан-арта, которые говорят о моей любви к выразительному сторителлингу.</p>
            <p>Каждая работа — это история. Исследуйте галереи ниже, чтобы увидеть, как идеи обретают форму — от
                первоначального эскиза до финального изображения.</p>
        </div>

        {{-- Табы: Фан-арты / Ориг. работы --}}
        <div class="portfolio-tabs">
            <button class="portfolio-tab active" data-tab="fanart">Фан-арты</button>
            <button class="portfolio-tab" data-tab="original">Ориг. работы</button>
        </div>

        {{-- Сетка работ (рендерится через JS) --}}
        <div class="portfolio-grid-page" id="portfolioGrid"></div>

        {{-- Пагинация (рендерится через JS) --}}
        <div class="portfolio-pagination" id="portfolioPagination"></div>

    </section>

    {{-- ЛАЙТБОКС ПОРТФОЛИО (со стрелками) --}}
    <div class="portfolio-lightbox" id="portfolioLightbox">
        <button class="portfolio-lightbox-arrow portfolio-lightbox-prev">&#9664;</button>
        <button class="portfolio-lightbox-arrow portfolio-lightbox-next">&#9654;</button>
        <img src="" alt="" class="portfolio-lightbox-img" id="portfolioLightboxImg">
    </div>

    <script src="{{ asset('js/portfolio-page.js') }}"></script>
@endsection
