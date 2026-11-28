document.addEventListener('DOMContentLoaded', function () {

    // ===== НАСТРОЙКИ: пути к работам =====
    const fanartWorks = [
        { src: 'images/portfolio/fanart-1.jpg', alt: 'Фан-арт 1' },
        { src: 'images/portfolio/fanart-2.jpg', alt: 'Фан-арт 2' },
        { src: 'images/portfolio/fanart-3.jpg', alt: 'Фан-арт 3' },
        { src: 'images/portfolio/fanart-4.jpg', alt: 'Фан-арт 4' },
        { src: 'images/portfolio/fanart-5.jpg', alt: 'Фан-арт 5' },
        { src: 'images/portfolio/fanart-6.jpg', alt: 'Фан-арт 6' },
        { src: 'images/portfolio/fanart-7.jpg', alt: 'Фан-арт 7' },
        { src: 'images/portfolio/fanart-8.jpg', alt: 'Фан-арт 8' },
        { src: 'images/portfolio/fanart-9.jpg', alt: 'Фан-арт 9' },
        { src: 'images/portfolio/fanart-10.jpg', alt: 'Фан-арт 10' },
        { src: 'images/portfolio/fanart-11.jpg', alt: 'Фан-арт 11' },
        { src: 'images/portfolio/fanart-12.jpg', alt: 'Фан-арт 12' },
        { src: 'images/portfolio/fanart-13.jpg', alt: 'Фан-арт 13' },
        { src: 'images/portfolio/fanart-14.jpg', alt: 'Фан-арт 14' },
        { src: 'images/portfolio/fanart-15.jpg', alt: 'Фан-арт 15' },
        { src: 'images/portfolio/fanart-16.jpg', alt: 'Фан-арт 16' },
        { src: 'images/portfolio/fanart-17.jpg', alt: 'Фан-арт 17' },
    ];

    const originalWorks = [
        { src: 'images/portfolio/art-1.jpg', alt: 'Ориг. работа 1' },
        { src: 'images/portfolio/art-2.jpg', alt: 'Ориг. работа 2' },
        { src: 'images/portfolio/art-3.jpg', alt: 'Ориг. работа 3' },
        { src: 'images/portfolio/art-4.jpg', alt: 'Ориг. работа 4' },
        { src: 'images/portfolio/art-5.jpg', alt: 'Ориг. работа 5' },
        { src: 'images/portfolio/art-6.jpg', alt: 'Ориг. работа 6' },
        { src: 'images/portfolio/art-7.jpg', alt: 'Ориг. работа 7' },
        { src: 'images/portfolio/art-8.jpg', alt: 'Ориг. работа 8' },
    ];

    const WORKS_PER_PAGE = 12; // 3 ряда по 4 = 12 работ на странице

    // ===== СОСТОЯНИЕ =====
    let currentTab = 'fanart';
    let currentPage = 1;

    // ===== ЭЛЕМЕНТЫ =====
    const grid = document.getElementById('portfolioGrid');
    const pagination = document.getElementById('portfolioPagination');
    const tabs = document.querySelectorAll('.portfolio-tab');

    // ===== ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ =====
    function getWorks() {
        return currentTab === 'fanart' ? fanartWorks : originalWorks;
    }

    function getBaseUrl() {
        // Laravel отдаёт корень сайта, чтобы строить пути к asset()
        return document.querySelector('meta[name="base-url"]')?.content || '/';
    }

    // ===== РЕНДЕР СЕТКИ =====
    function renderGrid() {
        const works = getWorks();
        const start = (currentPage - 1) * WORKS_PER_PAGE;
        const pageWorks = works.slice(start, start + WORKS_PER_PAGE);

        grid.innerHTML = pageWorks.map((work, i) => `
            <a href="#" class="portfolio-card-page" data-index="${start + i}">
                <img src="${getBaseUrl()}${work.src}" alt="${work.alt}">
            </a>
        `).join('');
    }

    // ===== РЕНДЕР ПАГИНАЦИИ =====
    function renderPagination() {
        const works = getWorks();
        const totalPages = Math.ceil(works.length / WORKS_PER_PAGE);

        if (totalPages <= 1) {
            pagination.innerHTML = '';
            return;
        }

        let html = '';
        for (let i = 1; i <= totalPages; i++) {
            html += `<button class="portfolio-page-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }
        pagination.innerHTML = html;
    }

    // ===== ПЕРЕКЛЮЧЕНИЕ ТАБОВ =====
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            currentPage = 1; // сброс на первую страницу при смене таба
            renderGrid();
            renderPagination();
        });
    });

    // ===== КЛИК ПО ПАГИНАЦИИ (делегирование) =====
    pagination.addEventListener('click', function (e) {
        const btn = e.target.closest('.portfolio-page-btn');
        if (!btn) return;
        currentPage = parseInt(btn.dataset.page);
        renderGrid();
        renderPagination();
        // плавно прокрутить к началу сетки
        grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    // ===== ЛАЙТБОКС (делегирование, т.к. карточки динамические) =====
    const lightbox = document.getElementById('portfolioLightbox');
    const lightboxImg = document.getElementById('portfolioLightboxImg');
    const prevBtn = document.querySelector('.portfolio-lightbox-prev');
    const nextBtn = document.querySelector('.portfolio-lightbox-next');
    let currentLightboxIndex = 0;

    grid.addEventListener('click', function (e) {
        const card = e.target.closest('.portfolio-card-page');
        if (!card) return;
        e.preventDefault();
        currentLightboxIndex = parseInt(card.dataset.index);
        openLightbox(currentLightboxIndex);
    });

    function openLightbox(index) {
        const work = getWorks()[index];
        lightboxImg.src = getBaseUrl() + work.src;
        lightboxImg.alt = work.alt;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }

    function showPrev() {
        const works = getWorks();
        currentLightboxIndex = (currentLightboxIndex - 1 + works.length) % works.length;
        openLightbox(currentLightboxIndex);
    }

    function showNext() {
        const works = getWorks();
        currentLightboxIndex = (currentLightboxIndex + 1) % works.length;
        openLightbox(currentLightboxIndex);
    }

    prevBtn.addEventListener('click', showPrev);
    nextBtn.addEventListener('click', showNext);

    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('active')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') showPrev();
        if (e.key === 'ArrowRight') showNext();
    });

    // ===== СТАРТОВЫЙ РЕНДЕР =====
    renderGrid();
    renderPagination();
});
