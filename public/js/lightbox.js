document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.portfolio-card');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    // Убрали поиск .lightbox-close, так как его больше нет
    const prevBtn = document.querySelector('.lightbox-prev');
    const nextBtn = document.querySelector('.lightbox-next');

    let currentIndex = 0;
    const images = [];

    // Собираем все картинки в массив
    cards.forEach((card, index) => {
        const img = card.querySelector('img');
        images.push(img.src);

        card.addEventListener('click', function (e) {
            e.preventDefault();
            currentIndex = index;
            openLightbox(currentIndex);
        });
    });

    function openLightbox(index) {
        lightboxImg.src = images[index];
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden'; // блокируем скролл страницы
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = ''; // возвращаем скролл
    }

    function showPrev() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        lightboxImg.src = images[currentIndex];
    }

    function showNext() {
        currentIndex = (currentIndex + 1) % images.length;
        lightboxImg.src = images[currentIndex];
    }

    // Закрытие по клику на фон (тёмную область вокруг картинки)
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // Навигация стрелками
    prevBtn.addEventListener('click', showPrev);
    nextBtn.addEventListener('click', showNext);

    // Управление клавиатурой (Escape и стрелки)
    document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('active')) return;

        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') showPrev();
        if (e.key === 'ArrowRight') showNext();
    });
});
// === ЛОГИКА МОДАЛЬНОГО ОКНА КОНТАКТОВ ===
const contactModal = document.getElementById('contactModal');
const openBtn = document.getElementById('openContactModal');
const closeBtn = document.getElementById('closeContactModal');
const contactForm = document.getElementById('contactForm');

// Открытие модалки
if (openBtn) {
    openBtn.addEventListener('click', () => {
        contactModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
}

// Закрытие модалки
function closeContactModal() {
    contactModal.classList.remove('active');
    document.body.style.overflow = '';
}

if (closeBtn) {
    closeBtn.addEventListener('click', closeContactModal);
}

// Закрытие по клику на фон
if (contactModal) {
    contactModal.addEventListener('click', (e) => {
        if (e.target === contactModal) {
            closeContactModal();
        }
    });
}

// ИМИТАЦИЯ ОТПРАВКИ ФОРМЫ
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Останавливаем стандартную отправку

        const btn = this.querySelector('.submit-btn');
        const originalText = btn.innerText;

        // Меняем текст кнопки на "Отправка..."
        btn.innerText = 'Отправка...';
        btn.disabled = true;

        // Имитируем задержку сети (1.5 секунды)
        setTimeout(() => {
            alert('Спасибо! Ваше сообщение успешно отправлено. Я свяжусь с вами в ближайшее время.');

            // Очищаем форму
            this.reset();

            // Возвращаем кнопку в исходное состояние
            btn.innerText = originalText;
            btn.disabled = false;

            // Закрываем модалку
            closeContactModal();
        }, 1500);
    });
}
