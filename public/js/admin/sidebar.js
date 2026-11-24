// Konstanta untuk keys sessionStorage
const SIDEBAR_STATE_KEY = 'musperin_sidebar_collapsed';
const MOBILE_BREAKPOINT = 768;

// Fungsi untuk menyimpan state sidebar
function saveSidebarState(isCollapsed) {
    sessionStorage.setItem(SIDEBAR_STATE_KEY, isCollapsed.toString());
}

// Fungsi untuk mengambil state sidebar yang tersimpan
function getSavedSidebarState() {
    const saved = sessionStorage.getItem(SIDEBAR_STATE_KEY);
    return saved === 'true';
}

// Fungsi untuk apply state sidebar (desktop only)
function applySidebarState(isCollapsed) {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');
    
    if (!sidebar || !toggleIcon) return;
    
    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        toggleIcon.className = 'fas fa-angle-right';
    } else {
        sidebar.classList.remove('collapsed');
        toggleIcon.className = 'fas fa-angle-left';
    }
}

// Fungsi toggle sidebar (desktop expand/collapse)
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');

    if (!sidebar || !toggleIcon) return;

    sidebar.classList.toggle('collapsed');
    
    const isCollapsed = sidebar.classList.contains('collapsed');
    
    if (isCollapsed) {
        toggleIcon.className = 'fas fa-angle-right';
    } else {
        toggleIcon.className = 'fas fa-angle-left';
    }
    
    saveSidebarState(isCollapsed);
}

// ===== MOBILE HAMBURGER FUNCTIONS =====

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

function toggleMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    if (sidebar.classList.contains('mobile-open')) {
        closeMobileSidebar();
    } else {
        openMobileSidebar();
    }
}

function openMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = getOrCreateOverlay();
    
    if (!sidebar) return;
    
    sidebar.classList.add('mobile-open');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden'; // prevent background scroll
}

function closeMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = getOrCreateOverlay();
    
    if (!sidebar) return;
    
    sidebar.classList.remove('mobile-open');
    overlay.classList.remove('active');
    document.body.style.overflow = ''; // restore scroll
}

function isMobile() {
    return window.innerWidth <= MOBILE_BREAKPOINT;
}

// Expose toggle functions globally for inline onclick handlers when bundled as an ES module
window.toggleSidebar = toggleSidebar;
window.toggleMobileSidebar = toggleMobileSidebar;

// ===== EVENT LISTENERS =====

// Handle resize
window.addEventListener('resize', () => {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');
    
    if (!sidebar || !toggleIcon) return;
    
    if (isMobile()) {
        // Mobile: close sidebar overlay if it was open
        closeMobileSidebar();
    } else {
        // Desktop: restore saved state
        sidebar.classList.remove('mobile-open');
        const overlay = document.querySelector('.sidebar-overlay');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
        
        const savedState = getSavedSidebarState();
        applySidebarState(savedState);
    }
});

// Inisialisasi awal
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');
    
    if (!sidebar || !toggleIcon) return;
    
    // Create overlay element
    getOrCreateOverlay();
    
    if (isMobile()) {
        // Mobile: sidebar starts hidden (no .mobile-open class)
        sidebar.classList.remove('mobile-open');
    } else {
        // Desktop: gunakan saved state atau default terbuka
        const savedState = getSavedSidebarState();
        applySidebarState(savedState);
    }
});

// Load event untuk memastikan consistency
window.addEventListener('load', () => {
    const sidebar = document.getElementById('sidebar');
    const toggleIcon = document.getElementById('toggle-icon');
    
    if (!sidebar || !toggleIcon) return;
    
    if (isMobile()) {
        sidebar.classList.remove('mobile-open');
    } else {
        const isCollapsed = sidebar.classList.contains('collapsed');
        if (isCollapsed) {
            toggleIcon.className = 'fas fa-angle-right';
        } else {
            toggleIcon.className = 'fas fa-angle-left';
        }
    }
});

// Handle click pada menu sidebar untuk navigasi
document.addEventListener('DOMContentLoaded', function() {
    const sidebarMenus = document.querySelectorAll('.sidebar-menu a');
    
    sidebarMenus.forEach(menu => {
        menu.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                // On mobile, close sidebar when a menu item is clicked
                if (isMobile()) {
                    closeMobileSidebar();
                }
                const isCollapsed = sidebar.classList.contains('collapsed');
                saveSidebarState(isCollapsed);
            }
        });
    });
});