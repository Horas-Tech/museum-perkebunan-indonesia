// Off-canvas mobile navigation drawer (< 992px) with Escape & backdrop support
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('mobileMenuBtn');
    const closeBtn = document.getElementById('mobileMenuClose');
    const nav = document.getElementById('siteNav');
    const backdrop = document.getElementById('siteNavBackdrop');

    if (!openBtn || !nav) return;

    function openMenu() {
        nav.classList.add('is-open');
        openBtn.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';

        if (backdrop) {
            backdrop.hidden = false;
        }

        requestAnimationFrame(() => {
            if (!nav.classList.contains('is-open')) return;
            if (backdrop) backdrop.classList.add('is-visible');
            if (closeBtn) closeBtn.focus();
        });
    }

    function closeMenu(returnFocus) {
        if (!nav.classList.contains('is-open')) return;
        nav.classList.remove('is-open');
        openBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';

        if (backdrop) {
            backdrop.classList.remove('is-visible');
            setTimeout(() => {
                if (!nav.classList.contains('is-open')) {
                    backdrop.hidden = true;
                }
            }, 250);
        }

        if (returnFocus) {
            openBtn.focus();
        }
    }

    openBtn.addEventListener('click', function() {
        if (nav.classList.contains('is-open')) {
            closeMenu(false);
        } else {
            openMenu();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            closeMenu(true);
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function() {
            closeMenu(true);
        });
    }

    nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function() {
            closeMenu(false);
        });
    });

    document.addEventListener('keydown', function(e) {
        if (!nav.classList.contains('is-open')) return;

        if (e.key === 'Escape') {
            e.preventDefault();
            closeMenu(true);
            return;
        }

        if (e.key !== 'Tab') return;

        const focusable = nav.querySelectorAll('a[href], button:not([disabled])');
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const active = document.activeElement;

        if (e.shiftKey) {
            if (active === first || !nav.contains(active)) {
                e.preventDefault();
                last.focus();
            }
        } else if (active === last || !nav.contains(active)) {
            e.preventDefault();
            first.focus();
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth > 992 && nav.classList.contains('is-open')) {
            closeMenu(false);
        }
    });
});
