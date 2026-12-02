document.addEventListener('DOMContentLoaded', function() {
    const activityList = document.querySelector('[data-filter-list]');
    const modal = document.getElementById('readMoreModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalBadges = document.getElementById('modalBadges');
    const modalMeta = document.getElementById('modalMeta');
    const modalText = document.getElementById('modalText');
    const modalFeaturesWrap = document.getElementById('modalFeaturesWrap');
    const modalFeatures = document.getElementById('modalFeatures');
    const modalWaLink = document.getElementById('modalWaLink');
    const closeBtn = modal ? modal.querySelector('.close') : null;
    const dismissBtn = modal ? modal.querySelector('.activity-modal__dismiss') : null;

    let lastFocusedTrigger = null;

    // Open / Close Accessible Detail Modal (DOM-safe, no innerHTML)
    function createMetaItem(iconClass, text) {
        const li = document.createElement('li');
        const icon = document.createElement('i');
        icon.className = iconClass;
        icon.setAttribute('aria-hidden', 'true');
        const span = document.createElement('span');
        span.textContent = text;
        li.appendChild(icon);
        li.appendChild(span);
        return li;
    }

    function openDetailModal(trigger) {
        if (!modal || !modalTitle || !modalText) return;
        lastFocusedTrigger = trigger;

        const title = trigger.getAttribute('data-title') || '';
        const typeLabel = trigger.getAttribute('data-type') || '';
        const statusLabel = trigger.getAttribute('data-status') || '';
        const dateLabel = trigger.getAttribute('data-date') || '';
        const timeLabel = trigger.getAttribute('data-time') || '';
        const locationLabel = trigger.getAttribute('data-location') || '';
        const priceLabel = trigger.getAttribute('data-price') || '';
        const description = trigger.getAttribute('data-description') || '';
        const waUrl = trigger.getAttribute('data-wa-url') || '#';

        let features = [];
        try {
            const parsed = JSON.parse(trigger.getAttribute('data-features') || '[]');
            if (Array.isArray(parsed)) features = parsed;
        } catch (err) {
            features = [];
        }

        modalTitle.textContent = title;
        modalText.textContent = description;

        if (modalBadges) {
            modalBadges.textContent = '';
            if (typeLabel) {
                const typeBadge = document.createElement('span');
                typeBadge.className = 'm-badge ' + (typeLabel === 'Acara Khusus' ? 'm-badge--accent-soft' : 'm-badge--primary-soft');
                typeBadge.textContent = typeLabel;
                modalBadges.appendChild(typeBadge);
            }
            if (statusLabel) {
                const statusBadge = document.createElement('span');
                const cls = statusLabel === 'Berlangsung'
                    ? 'm-badge--primary'
                    : (statusLabel === 'Akan Datang' ? 'm-badge--accent' : 'm-badge--muted');
                statusBadge.className = 'm-badge ' + cls;
                statusBadge.textContent = statusLabel;
                modalBadges.appendChild(statusBadge);
            }
        }

        if (modalMeta) {
            modalMeta.textContent = '';
            if (dateLabel) modalMeta.appendChild(createMetaItem('far fa-calendar-alt', dateLabel));
            if (timeLabel) modalMeta.appendChild(createMetaItem('far fa-clock', timeLabel));
            if (locationLabel) modalMeta.appendChild(createMetaItem('fas fa-map-marker-alt', locationLabel));
            if (priceLabel) modalMeta.appendChild(createMetaItem('fas fa-ticket-alt', priceLabel));
        }

        if (modalFeatures && modalFeaturesWrap) {
            modalFeatures.textContent = '';
            if (features.length > 0) {
                modalFeaturesWrap.hidden = false;
                features.forEach(item => {
                    const li = document.createElement('li');
                    const icon = document.createElement('i');
                    icon.className = 'fas fa-check-circle';
                    icon.setAttribute('aria-hidden', 'true');
                    const text = document.createElement('span');
                    text.textContent = item;
                    li.appendChild(icon);
                    li.appendChild(text);
                    modalFeatures.appendChild(li);
                });
            } else {
                modalFeaturesWrap.hidden = true;
            }
        }

        if (modalWaLink) {
            modalWaLink.href = waUrl;
        }

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        if (closeBtn) closeBtn.focus();
    }

    function closeDetailModal() {
        if (!modal || modal.hidden) return;
        modal.hidden = true;
        document.body.style.overflow = '';
        if (lastFocusedTrigger) {
            lastFocusedTrigger.focus();
            lastFocusedTrigger = null;
        }
    }

    activityList?.addEventListener('click', function(e) {
        const detailBtn = e.target.closest('.activity-detail-btn');
        if (detailBtn) {
            e.preventDefault();
            openDetailModal(detailBtn);
        }
    });

    if (closeBtn) closeBtn.addEventListener('click', closeDetailModal);
    if (dismissBtn) dismissBtn.addEventListener('click', closeDetailModal);

    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeDetailModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && !modal.hidden) {
            closeDetailModal();
        }
    });
});
