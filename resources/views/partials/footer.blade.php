<div class="footer-inner">

    {{-- ЛЕВАЯ КОЛОНКА: логотип + соцсети --}}
    <div class="footer-left">
        <a href="{{ route('home') }}" class="footer-logo">
            <img src="{{ asset('images/icons/yong-logo.svg') }}" alt="Yong.lixx">
        </a>
        <div class="footer-left-social">
        <p class="footer-tagline">Я в соцсетях</p>

        <a href="#" class="footer-socials" aria-label="Соцсети">
            <img src="{{ asset('images/icons/socials.svg') }}" alt="Соцсети">
        </a>
        </div>
    </div>

    {{-- ПРАВАЯ КОЛОНКА: ссылки + платёжки + копирайт --}}
    <div class="footer-right">

        <div class="footer-links">
            <a href="{{ asset('downloads/character-design-tips.pdf') }}"
               class="footer-link"
               download="character-design-tips.pdf">
                Character Design Tips PDF
            </a>
            <a href="{{ asset('downloads/krita-brush-presets-v2.1.zip') }}"
               class="footer-link"
               download="krita-brush-presets-v2.1.zip">
                Brush Pack for Krita
            </a>
        </div>

        <div class="footer-payments">
            <img src="{{ asset('images/icons/payments.svg') }}" alt="Способы оплаты">
        </div>

        <p class="footer-copy">© 2024 Lee Felix. All rights reserved.</p>
    </div>

</div>
