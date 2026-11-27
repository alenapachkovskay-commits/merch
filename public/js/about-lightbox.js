document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.about-doc-link');
    const lightbox = document.getElementById('aboutLightbox');
    const lightboxImg = document.getElementById('aboutLightboxImg');

    links.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            lightboxImg.src = this.dataset.src;
            lightboxImg.alt = this.dataset.alt;
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    // Закрытие по клику на фон
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // Закрытие по Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    }
});
