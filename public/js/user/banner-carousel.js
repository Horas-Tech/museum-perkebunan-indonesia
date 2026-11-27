document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('[data-banner-carousel]');
    if (!carousel) return;

    const slides = Array.from(carousel.querySelectorAll('[data-banner-slide]'));
    if (slides.length <= 1) return;

    const dots = Array.from(carousel.querySelectorAll('[data-banner-dot]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;
    let timer = null;
    let hovered = false;
    let focused = false;
    let touchStart = null;

    function stopAutoplay() {
        clearInterval(timer);
        timer = null;
    }

    function startAutoplay() {
        stopAutoplay();
        if (!reducedMotion && !hovered && !focused && !touchStart) {
            timer = setInterval(() => goTo(current + 1), 5000);
        }
    }

    function goTo(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, idx) => { slide.hidden = idx !== current; });
        dots.forEach((dot, idx) => dot.setAttribute('aria-current', idx === current ? 'true' : 'false'));
    }

    function navigate(index) {
        goTo(index);
        startAutoplay();
    }

    carousel.querySelector('[data-banner-prev]').addEventListener('click', () => navigate(current - 1));
    carousel.querySelector('[data-banner-next]').addEventListener('click', () => navigate(current + 1));
    dots.forEach((dot, idx) => dot.addEventListener('click', () => navigate(idx)));

    carousel.addEventListener('mouseenter', () => { hovered = true; stopAutoplay(); });
    carousel.addEventListener('mouseleave', () => { hovered = false; startAutoplay(); });
    carousel.addEventListener('focusin', () => { focused = true; stopAutoplay(); });
    carousel.addEventListener('focusout', (event) => {
        if (carousel.contains(event.relatedTarget)) return;
        focused = false;
        startAutoplay();
    });
    carousel.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            navigate(current + (event.key === 'ArrowLeft' ? -1 : 1));
        }
    });

    carousel.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'touch') return;
        touchStart = { x: event.clientX, y: event.clientY };
        stopAutoplay();
    });
    carousel.addEventListener('pointerup', (event) => {
        if (!touchStart || event.pointerType !== 'touch') return;
        const dx = event.clientX - touchStart.x;
        const dy = event.clientY - touchStart.y;
        touchStart = null;
        if (Math.abs(dx) >= 45 && Math.abs(dx) > Math.abs(dy)) {
            goTo(current + (dx < 0 ? 1 : -1));
        }
        startAutoplay();
    });
    carousel.addEventListener('pointercancel', () => { touchStart = null; startAutoplay(); });

    startAutoplay();
});
