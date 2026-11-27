@extends('layouts.app')

@section('title', 'Главная — Yong.lixx')

{{-- Полноширинная херо-секция --}}
@section('hero')
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-wrapt">
            <div class="hero-content">
                <h1 class="hero-title">Привет, Я Ли Феликс</h1>
                <p class="hero-subtitle">Концепт-художник & Дизайнер персонажей</p>
                <p class="hero-text">Воплощаю ваши идеи в жизнь через смелые формы и яркие истории.</p>
                <a href="#about" class="hero-btn">
                    <span>Пора творить!</span>
                </a>
            </div>
            <a href="/" class="hero-arrow">
                <img src="{{ asset('images/icons/arrow.svg') }}" alt="стрелка вниз">
            </a>
        </div>
    </section>
@endsection

{{-- Всё, что ниже, автоматически ограничено 1280px внутри .site-main --}}
@section('content')
    {{-- Секция Обо мне --}}
    <section id="about" class="about-section">

        {{-- Основная карточка с биографией --}}
        <div class="about-card">
            <h2 class="about-title">Обо Мне</h2>
            <div class="about-text">
                <p>Привет! Я Ли Феликс. Увлеченный концепт-художник и дизайнер персонажей, специализирующийся на
                    3D-скульптинге и визуальном повествовании. Мое призвание — создавать уникальных, выразительных
                    героев и вдыхать жизнь в фантазийные миры.</p>
                <p>Сейчас я ищу возможности для сотрудничества со студиями или независимыми разработчиками, где я смогу
                    расти как профессионал и внести свой вклад в яркие проекты.</p>
                <p>Мне неважно, в каком стиле работать — стилизацией, полуралистичным или фэнтезийным. Я обожаю
                    творческие вызовы. Давайте вместе превращать идеи в потрясающие визуальные образы!</p>
            </div>
        </div>

        {{-- Три колонки с навыками --}}
        <div class="about-skills-grid">

            {{-- Колонка 1: ПО --}}
            <div class="skill-card">
                <h3 class="skill-title">ПО</h3>
                <ul class="skill-list">
                    <li>Photoshop</li>
                    <li>Illustrator</li>
                    <li>Krita</li>
                    <li>Blender</li>
                </ul>
            </div>

            {{-- Колонка 2: Образование --}}
            <div class="skill-card">
                <h3 class="skill-title">Образование</h3>
                <div class="skill-content">
                    <p>5 лет фундаментального художественного образования в специализированной художественной школе</p>
                    <p class="highlight">Профессиональный диплом по графическому дизайну</p>
                </div>
            </div>

            {{-- Колонка 3: Языки --}}
            <div class="skill-card">
                <h3 class="skill-title">Языки</h3>
                <div class="skill-content">
                    <p>Русский — родной</p>
                    <p>Английский (B2 Intermediate)</p>
                </div>
            </div>

        </div>
    </section>

    {{-- Секция Мои работы --}}
    <section id="portfolio" class="portfolio-section">

        <h2 class="portfolio-title">Мои Работы</h2>

        {{-- ВОТ ЭТОЙ ОБЁРТКИ НЕ ХВАТАЛО --}}
        <div class="portfolio-bottom">

            <div class="portfolio-grid">

                <a href="#" class="portfolio-card" data-index="0">
                    <img src="{{ asset('images/portfolio/work-1.jpg') }}" alt="Работа 1">
                </a>

                <a href="#" class="portfolio-card" data-index="1">
                    <img src="{{ asset('images/portfolio/work-2.jpg') }}" alt="Работа 2">
                </a>

                <a href="#" class="portfolio-card" data-index="2">
                    <img src="{{ asset('images/portfolio/work-3.jpg') }}" alt="Работа 3">
                </a>

                <a href="#" class="portfolio-card" data-index="3">
                    <img src="{{ asset('images/portfolio/work-4.jpg') }}" alt="Работа 4">
                </a>

                <a href="#" class="portfolio-card" data-index="4">
                    <img src="{{ asset('images/portfolio/work-5.jpg') }}" alt="Работа 5">
                </a>

                <a href="#" class="portfolio-card" data-index="5">
                    <img src="{{ asset('images/portfolio/work-6.jpg') }}" alt="Работа 6">
                </a>

                <a href="#" class="portfolio-card" data-index="6">
                    <img src="{{ asset('images/portfolio/work-7.jpg') }}" alt="Работа 7">
                </a>

                <a href="#" class="portfolio-card" data-index="7">
                    <img src="{{ asset('images/portfolio/work-8.jpg') }}" alt="Работа 8">
                </a>

            </div>

            <a href="{{ route('merch') }}" class="portfolio-shop-btn">
                в магазин →
            </a>

        </div>
        {{-- КОНЕЦ ОБЁРТКИ --}}

        {{-- МОДАЛКА (лайтбокс) --}}
        <div class="lightbox" id="lightbox">
            <button class="lightbox-arrow lightbox-prev">&#9664;</button>
            <button class="lightbox-arrow lightbox-next">&#9654;</button>
            <img src="" alt="" class="lightbox-img" id="lightbox-img">
        </div>

    </section>
    {{-- Секция Сотрудничество --}}
    <section id="contact" class="contact-section">
        <div class="contact-container">

            {{-- Левая часть: Текст и кнопка --}}
            <div class="contact-info">
                <h2 class="contact-title">Давайте сотрудничать!</h2>
                <p class="contact-subtitle">Есть крутая идея? Обсудим её!</p>
                <button type="button" class="contact-btn-open" id="openContactModal">
                    Свяжитесь со мной
                </button>
            </div>

            {{-- Правая часть: Фото --}}
            <div class="contact-photo">
                {{-- Замени путь на свое фото --}}
                <img src="{{ asset('images/author-photo.jpg') }}" alt="Ли Феликс">
            </div>

        </div>
    </section>

    {{-- МОДАЛЬНОЕ ОКНО КОНТАКТОВ --}}
    <div class="modal-overlay" id="contactModal">
        <div class="modal-content">
            <button class="modal-close" id="closeContactModal">&times;</button>

            <form id="contactForm" class="contact-form">
                <input type="text" name="name" placeholder="Введите ваше имя" required>
                <input type="email" name="email" placeholder="Введите ваш адрес эл. почты" required>
                <textarea name="message" rows="5" placeholder="Детали проекта" required></textarea>

                <button type="submit" class="submit-btn">Отправить сообщение</button>
            </form>
        </div>
    </div>
@endsection
