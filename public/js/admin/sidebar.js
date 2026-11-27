// Musperin Admin Sidebar & Global UI Controls
const SIDEBAR_STATE_KEY = 'musperin_sidebar_collapsed';
const MOBILE_BREAKPOINT = 992;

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
        overlay.addEventListener('click', closeMobileSidebar);
        document.body.appendChild(overlay);
    }
    return overlay;
}

function openMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = getOrCreateOverlay();
    const mobileBtn = document.getElementById('hamburger-btn');

    if (!sidebar) return;

    sidebar.classList.add('mobile-open');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'true');
}

function closeMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const mobileBtn = document.getElementById('hamburger-btn');

    if (sidebar) sidebar.classList.remove('mobile-open');
    if (overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';

    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
}

function toggleMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    if (sidebar.classList.contains('mobile-open')) {
        closeMobileSidebar();
    } else {
        openMobileSidebar();
    }
}

// Expose globally for inline onclick handlers
window.toggleSidebar = toggleSidebar;
window.toggleMobileSidebar = toggleMobileSidebar;

window.addEventListener('resize', () => {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    if (isMobile()) {
        closeMobileSidebar();
    } else {
        sidebar.classList.remove('mobile-open');
        const overlay = document.querySelector('.sidebar-overlay');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
        applySidebarState(getSavedSidebarState());
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isMobile()) {
        closeMobileSidebar();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');

    if (sidebar) {
        getOrCreateOverlay();

        if (isMobile()) {
            sidebar.classList.remove('mobile-open');
        } else {
            applySidebarState(getSavedSidebarState());
        }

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
