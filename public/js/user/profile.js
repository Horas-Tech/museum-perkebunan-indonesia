// Profil Kami — Sticky Sub-Nav Scroll-Spy, Lokasi Tabs & Achievement Image Fallbacks
document.addEventListener('DOMContentLoaded', function() {
    // 1. Sticky Sub-Navigation Smooth Scroll & Scroll-Spy
    const subnavLinks = Array.from(document.querySelectorAll('.profile-subnav__link'));
    const sections = subnavLinks
        .map(link => {
            const id = link.getAttribute('href');
            return id && id.startsWith('#') ? document.querySelector(id) : null;
        })
        .filter(Boolean);

    function setActiveLink(sectionId) {
        subnavLinks.forEach(link => {
            const isActive = link.getAttribute('href') === '#' + sectionId;
            link.classList.toggle('active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'true');
                if (window.innerWidth <= 768 && link.scrollIntoView) {
                    link.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                }
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    subnavLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (!href || !href.startsWith('#')) return;
            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();
            setActiveLink(target.id);
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', href);
            }
        });
    });

    if (sections.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            entries => {
                const visible = entries
                    .filter(entry => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                if (visible.length > 0) {
                    setActiveLink(visible[0].target.id);
                }
            },
            {
                rootMargin: '-140px 0px -55% 0px',
                threshold: 0.05
            }
        );

        sections.forEach(section => observer.observe(section));
    }

    // 2. Lokasi Tabs (Musperin 1 / Musperin 2)
    const tabBtns = Array.from(document.querySelectorAll('.lokasi-tabs .tab-btn'));
    const tabPanels = Array.from(document.querySelectorAll('.lokasi-panel'));

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-tab');
            tabBtns.forEach(other => {
                const selected = other === this;
                other.classList.toggle('active', selected);
                other.setAttribute('aria-selected', selected ? 'true' : 'false');
            });

            tabPanels.forEach(panel => {
                const active = panel.id === targetId;
                panel.classList.toggle('active', active);
                panel.hidden = !active;
            });
        });
    });

    // 3. Achievement Image Fallback to Trophy Emblem when External URL Fails
    document.querySelectorAll('img[data-fallback-icon]').forEach(img => {
        const activateFallback = () => {
            const wrapper = img.closest('.prestasi-card__thumb');
            if (wrapper) {
                wrapper.classList.add('is-fallback');
            }
        };

        img.addEventListener('error', activateFallback);
        if (img.complete && img.naturalWidth === 0) {
            activateFallback();
        }
    });
});
