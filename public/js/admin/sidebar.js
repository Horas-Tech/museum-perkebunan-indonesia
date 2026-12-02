// Musperin Admin Sidebar & Global UI Controls
const SIDEBAR_STATE_KEY = 'musperin_sidebar_collapsed';
const MOBILE_BREAKPOINT = 992;
let previousBodyOverflow = '';

function saveSidebarState(isCollapsed) {
    try {
        localStorage.setItem(SIDEBAR_STATE_KEY, isCollapsed ? 'true' : 'false');
    } catch (e) {
        try {
            sessionStorage.setItem(SIDEBAR_STATE_KEY, isCollapsed ? 'true' : 'false');
        } catch (_) {
            // Storage unavailable
        }
    }
}

function getSavedSidebarState() {
    try {
        return localStorage.getItem(SIDEBAR_STATE_KEY) === 'true';
    } catch (e) {
        try {
            return sessionStorage.getItem(SIDEBAR_STATE_KEY) === 'true';
        } catch (_) {
            return false;
        }
    }
}

function isMobile() {
    return window.innerWidth <= MOBILE_BREAKPOINT;
}

function applySidebarState(isCollapsed) {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');
    const desktopBtn = document.getElementById('sidebar-toggle-btn');

    if (!sidebar) return;

    sidebar.classList.toggle('collapsed', Boolean(isCollapsed));

    if (toggleIcon) {
        toggleIcon.className = isCollapsed ? 'fas fa-indent' : 'fas fa-bars-staggered';
    }
    if (desktopBtn) {
        desktopBtn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
    }
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar || isMobile()) return;

    const nextCollapsed = !sidebar.classList.contains('collapsed');
    applySidebarState(nextCollapsed);
    saveSidebarState(nextCollapsed);
}

function getOrCreateOverlay() {
    let overlay = document.querySelector('.sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.addEventListener('click', () => closeMobileSidebar());
        document.body.appendChild(overlay);
    }
    return overlay;
}

function openMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar || !isMobile()) return;

    const overlay = getOrCreateOverlay();
    const mobileBtn = document.getElementById('hamburger-btn');

    sidebar.inert = false;
    sidebar.classList.add('mobile-open');
    overlay.classList.add('active');
    previousBodyOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';

    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'true');
    (sidebar.querySelector('.sidebar-menu a.active') ?? sidebar.querySelector('.sidebar-menu a'))?.focus();
}

function closeMobileSidebar(restoreFocus = true) {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    const overlay = document.querySelector('.sidebar-overlay');
    const mobileBtn = document.getElementById('hamburger-btn');
    const wasOpen = sidebar.classList.contains('mobile-open');
    const hadFocus = sidebar.contains(document.activeElement);

    sidebar.classList.remove('mobile-open');
    sidebar.inert = isMobile();
    if (overlay) overlay.classList.remove('active');
    if (wasOpen) document.body.style.overflow = previousBodyOverflow;

    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
    if (restoreFocus && isMobile() && (wasOpen || hadFocus)) mobileBtn?.focus();
}

function toggleMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar || !isMobile()) return;

    if (sidebar.classList.contains('mobile-open')) {
        closeMobileSidebar();
    } else {
        openMobileSidebar();
    }
}

// Expose globally for inline onclick handlers
window.toggleSidebar = toggleSidebar;
window.toggleMobileSidebar = toggleMobileSidebar;

function syncMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    if (isMobile()) {
        if (!sidebar.classList.contains('mobile-open')) closeMobileSidebar();
    } else {
        closeMobileSidebar(false);
        applySidebarState(getSavedSidebarState());
    }
}

window.addEventListener('resize', syncMobileSidebar);

// Prevent duplicate records when "Simpan" is clicked twice during a slow upload.
// Registered on document (bubble phase) so it runs after form-level handlers
// and skips submissions they cancelled (confirm() dialogs, JS validation).
const SUBMIT_BUTTONS = 'button:not([type]), button[type="submit"], input[type="submit"]';

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;
    if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') return;

    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = 'true';

    // Disable only after the browser has captured the form data, so the
    // clicked button's name/value is still submitted.
    setTimeout(() => {
        form.querySelectorAll(SUBMIT_BUTTONS).forEach((button) => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        });
    }, 0);
});

// Restore buttons when the page comes back from the back/forward cache.
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;

    document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
        delete form.dataset.submitting;
        form.querySelectorAll(SUBMIT_BUTTONS).forEach((button) => {
            button.disabled = false;
            button.removeAttribute('aria-busy');
        });
    });
});

document.addEventListener('keydown', (event) => {
    const sidebar = document.getElementById('sidebar');
    if (!isMobile() || !sidebar?.classList.contains('mobile-open')) return;

    if (event.key === 'Escape') {
        event.preventDefault();
        closeMobileSidebar();
    }

    if (event.key === 'Tab') {
        const focusable = sidebar.querySelectorAll('a[href], button:not([disabled])');
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const focused = document.activeElement;
        if (!sidebar.contains(focused) || focused === (event.shiftKey ? first : last)) {
            event.preventDefault();
            (event.shiftKey ? last : first)?.focus();
        }
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');

    if (sidebar) {
        getOrCreateOverlay();

        syncMobileSidebar();

        sidebar.querySelectorAll('.sidebar-menu a').forEach((link) => {
            link.addEventListener('click', () => {
                if (isMobile()) {
                    closeMobileSidebar();
                } else {
                    saveSidebarState(sidebar.classList.contains('collapsed'));
                }
            });
        });
    }

    // Dismissible & auto-hiding flash alerts
    document.querySelectorAll('.adm-alert').forEach((alertEl) => {
        const closeBtn = alertEl.querySelector('.adm-alert-close');
        const dismiss = () => {
            alertEl.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
            alertEl.style.opacity = '0';
            alertEl.style.transform = 'translateY(-6px)';
            setTimeout(() => alertEl.remove(), 260);
        };

        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }

        const delay = parseInt(alertEl.getAttribute('data-autohide') || '0', 10);
        if (delay > 0) {
            setTimeout(dismiss, delay);
        }
    });
});
