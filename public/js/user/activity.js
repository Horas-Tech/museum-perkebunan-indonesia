// Activities Page — AJAX Progressive Filter, Search, Pagination & Accessible Detail Modal
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('activitySearchForm');
    const searchInput = document.getElementById('searchInput');
    const typeInput = document.getElementById('activityTypeInput');
    const tabLinks = document.querySelectorAll('.activities-tabs .tab-button');
    const resultsWrapper = document.getElementById('activitiesResultsWrapper');
    const resultsContainer = document.getElementById('activitiesResults');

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

    const basePath = searchForm
        ? new URL(searchForm.getAttribute('action') || window.location.pathname, window.location.origin).pathname
        : window.location.pathname;

    let activeController = null;
    let searchDebounceTimer = null;
    let lastLoadedKey = window.location.pathname + window.location.search;
    let lastFocusedTrigger = null;

    function normalizeType(rawType) {
        return rawType === 'permanent' || rawType === 'special' ? rawType : 'all';
    }

    function isModifiedClick(event) {
        return event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0;
    }

    function buildActivityUrl(pathname, type, search) {
        const url = new URL(pathname || basePath, window.location.origin);
        url.search = '';
        url.searchParams.set('type', normalizeType(type));
        if (search) {
            url.searchParams.set('search', search);
        }
        return url.toString();
    }

    function syncControlsFromUrl(urlString, options) {
        const updateSearchInput = !options || options.updateSearchInput !== false;
        const parsed = new URL(urlString, window.location.origin);
        const activeType = normalizeType(parsed.searchParams.get('type'));
        const urlSearch = parsed.searchParams.get('search') || '';

        if (typeInput) {
            typeInput.value = activeType;
        }
        if (updateSearchInput && searchInput) {
            searchInput.value = urlSearch;
        }

        const effectiveSearch = updateSearchInput
            ? urlSearch
            : (searchInput ? searchInput.value.trim() : urlSearch);

        tabLinks.forEach(link => {
            const linkType = normalizeType(link.getAttribute('data-type'));
            const isActive = linkType === activeType;
            link.classList.toggle('active', isActive);
            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
            link.setAttribute('href', buildActivityUrl(parsed.pathname, linkType, effectiveSearch));
        });
    }

    async function loadActivities(targetUrl, options) {
        const historyMode = (options && options.historyMode) || 'push';
        const syncSearchInput = !options || options.syncSearchInput !== false;

        if (!resultsContainer || !window.fetch || !window.DOMParser) {
            window.location.href = targetUrl;
            return;
        }

        if (activeController) {
            activeController.abort();
        }
        const controller = new AbortController();
        activeController = controller;

        syncControlsFromUrl(targetUrl, { updateSearchInput: syncSearchInput });

        if (resultsWrapper) {
            resultsWrapper.classList.add('is-loading');
        }
        resultsContainer.setAttribute('aria-busy', 'true');

        const prevScrollX = window.scrollX;
        const prevScrollY = window.scrollY;

        try {
            const response = await fetch(targetUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html, application/xhtml+xml'
                },
                credentials: 'same-origin',
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextResults = doc.getElementById('activitiesResults');

            if (!nextResults) {
                throw new Error('Missing #activitiesResults container');
            }

            resultsContainer.replaceChildren(...Array.from(nextResults.childNodes));

            const finalUrl = response.url || targetUrl;
            const finalParsed = new URL(finalUrl, window.location.origin);
            const nextKey = finalParsed.pathname + finalParsed.search;

            if (historyMode === 'push') {
                if (window.location.pathname + window.location.search !== nextKey) {
                    window.history.pushState({ activityFilterUrl: finalUrl }, '', finalUrl);
                }
            } else if (historyMode === 'replace') {
                window.history.replaceState({ activityFilterUrl: finalUrl }, '', finalUrl);
            }

            lastLoadedKey = nextKey;
            syncControlsFromUrl(finalUrl, { updateSearchInput: syncSearchInput });

            const maxScrollY = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
            window.scrollTo(prevScrollX, Math.min(prevScrollY, maxScrollY));
        } catch (err) {
            if (err && err.name === 'AbortError') {
                return;
            }
            console.error('Gagal memuat filter kegiatan via fetch, kembali ke navigasi standar:', err);
            window.location.href = targetUrl;
        } finally {
            if (activeController === controller) {
                activeController = null;
                if (resultsWrapper) {
                    resultsWrapper.classList.remove('is-loading');
                }
                resultsContainer.removeAttribute('aria-busy');
            }
        }
    }

    // Intercept filter tab clicks (progressive enhancement over <a href>)
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (isModifiedClick(e)) return;
            e.preventDefault();
            clearTimeout(searchDebounceTimer);

            const targetType = normalizeType(this.getAttribute('data-type'));
            const currentSearch = searchInput ? searchInput.value.trim() : '';
            const targetUrl = buildActivityUrl(basePath, targetType, currentSearch);

            loadActivities(targetUrl, { historyMode: 'push', syncSearchInput: false });
        });
    });

    // Intercept search form submit & debounced typing
    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            clearTimeout(searchDebounceTimer);

            const currentType = typeInput ? typeInput.value : 'all';
            const targetUrl = buildActivityUrl(basePath, currentType, searchInput.value.trim());

            loadActivities(targetUrl, { historyMode: 'push', syncSearchInput: false });
        });

        searchInput.addEventListener('input', function() {
            const currentType = typeInput ? typeInput.value : 'all';
            const query = this.value.trim();

            tabLinks.forEach(link => {
                const linkType = normalizeType(link.getAttribute('data-type'));
                link.setAttribute('href', buildActivityUrl(basePath, linkType, query));
            });

            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function() {
                const targetUrl = buildActivityUrl(basePath, currentType, searchInput.value.trim());
                loadActivities(targetUrl, { historyMode: 'replace', syncSearchInput: false });
            }, 320);
        });
    }

    // Handle browser Back / Forward navigation
    window.addEventListener('popstate', function() {
        const currentKey = window.location.pathname + window.location.search;
        if (currentKey === lastLoadedKey) {
            return;
        }
        clearTimeout(searchDebounceTimer);
        loadActivities(window.location.href, { historyMode: 'none', syncSearchInput: true });
    });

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

    if (resultsContainer) {
        resultsContainer.addEventListener('click', function(e) {
            const pageLink = e.target.closest('.pagination-container a[href]');
            if (pageLink) {
                if (isModifiedClick(e)) return;
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                loadActivities(pageLink.href, { historyMode: 'push', syncSearchInput: true });
                return;
            }

            const detailBtn = e.target.closest('.activity-detail-btn');
            if (detailBtn) {
                e.preventDefault();
                openDetailModal(detailBtn);
            }
        });
    }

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
