// Accessible Hero Carousel on Home Page (max 3 slides, pause on hover/focus, keyboard arrows)
document.addEventListener('DOMContentLoaded', function() {
    const hero = document.querySelector('[data-hero-carousel]');
    if (!hero) return;

    const slides = Array.from(hero.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(hero.querySelectorAll('[data-hero-dot]'));
    const prevBtn = hero.querySelector('[data-hero-prev]');
    const nextBtn = hero.querySelector('[data-hero-next]');

    if (slides.length <= 1) return;

    let current = 0;
    let timer = null;
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function goTo(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, idx) => {
            const active = idx === current;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
        });
        dots.forEach((dot, idx) => {
            const active = idx === current;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
        });
    }

    function startAutoplay() {
        if (prefersReducedMotion) return;
        stopAutoplay();
        timer = setInterval(() => goTo(current + 1), 5500);
    }

    function stopAutoplay() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            goTo(current - 1);
            startAutoplay();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            goTo(current + 1);
            startAutoplay();
        });
    }

    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
            goTo(idx);
            startAutoplay();
        });
    });

    hero.addEventListener('mouseenter', stopAutoplay);
    hero.addEventListener('mouseleave', startAutoplay);
    hero.addEventListener('focusin', stopAutoplay);
    hero.addEventListener('focusout', startAutoplay);

    hero.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            goTo(current - 1);
        } else if (e.key === 'ArrowRight') {
            goTo(current + 1);
        }
    });

    startAutoplay();
});
