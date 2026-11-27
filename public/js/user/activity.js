document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('activitySearchForm');
    const searchInput = document.getElementById('searchInput');
    const typeInput = document.getElementById('activityTypeInput');
    const tabLinks = document.querySelectorAll('.activities-tabs .tab-button');
    const resultsWrapper = document.getElementById('activitiesResultsWrapper');
    const resultsContainer = document.getElementById('activitiesResults');
    const notification = document.getElementById('copyNotification');
    const modal = document.getElementById('readMoreModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalText = document.getElementById('modalText');
    const closeBtn = modal ? modal.querySelector('.close') : null;

    const basePath = searchForm
        ? new URL(searchForm.getAttribute('action') || window.location.pathname, window.location.origin).pathname
        : window.location.pathname;

    let activeController = null;
    let searchDebounceTimer = null;
    let lastLoadedKey = window.location.pathname + window.location.search;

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

    // ===== RESPONSIVE CARD HEIGHT ADJUSTMENT =====
    function adjustCardHeights() {
        if (!resultsContainer) return;
        const cards = resultsContainer.querySelectorAll('.activity-card:not(.hidden)');

        cards.forEach(card => {
            card.style.height = 'auto';
        });

        if (window.innerWidth > 768) {
            const rows = [];
            let currentRow = [];
            let currentRowTop = null;

            cards.forEach(card => {
                const rect = card.getBoundingClientRect();

                if (currentRowTop === null || Math.abs(rect.top - currentRowTop) < 10) {
                    currentRow.push(card);
                    currentRowTop = rect.top;
                } else {
                    if (currentRow.length > 0) {
                        rows.push(currentRow);
                    }
                    currentRow = [card];
                    currentRowTop = rect.top;
                }
            });

            if (currentRow.length > 0) {
                rows.push(currentRow);
            }

            rows.forEach(row => {
                let maxHeight = 0;
                row.forEach(card => {
                    const height = card.offsetHeight;
                    if (height > maxHeight) {
                        maxHeight = height;
                    }
                });

                row.forEach(card => {
                    card.style.height = maxHeight + 'px';
                });
            });
        }
    }

    // ===== AJAX FETCH FOR FILTER, SEARCH & PAGINATION =====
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

            setTimeout(adjustCardHeights, 50);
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

    // Intercept search form submission & debounced typing so both use identical server filtering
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

            // Keep tab hrefs synced immediately with latest typed search text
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

    // ===== DELEGATED INTERACTIONS INSIDE #activitiesResults =====
    function showCopyNotification() {
        if (notification) {
            notification.classList.add('show');
            notification.style.opacity = '1';

            setTimeout(() => {
                notification.classList.remove('show');
                notification.style.opacity = '0';
            }, 3000);
        }
    }

    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.top = '0';
        textArea.style.left = '0';
        textArea.style.position = 'fixed';
        textArea.style.opacity = '0';

        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
            if (document.execCommand('copy')) {
                showCopyNotification();
            }
        } catch (err) {
            console.error('Fallback: Could not copy text: ', err);
        }

        document.body.removeChild(textArea);
    }

    if (resultsContainer) {
        resultsContainer.addEventListener('click', function(e) {
            // 1. Pagination links inside #activitiesResults
            const pageLink = e.target.closest('.pagination-container a[href]');
            if (pageLink) {
                if (isModifiedClick(e)) return;
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                loadActivities(pageLink.href, { historyMode: 'push', syncSearchInput: true });
                return;
            }

            // 2. Contact phone copy button
            const contactBtn = e.target.closest('.contact-number');
            if (contactBtn) {
                const phoneNumber = (contactBtn.getAttribute('data-phone') || contactBtn.textContent || '').trim();
                if (!phoneNumber) return;

                e.preventDefault();
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(phoneNumber)
                        .then(showCopyNotification)
                        .catch(() => fallbackCopyTextToClipboard(phoneNumber));
                } else {
                    fallbackCopyTextToClipboard(phoneNumber);
                }
                return;
            }

            // 3. Read More modal trigger
            const readMoreBtn = e.target.closest('.read-more-text');
            if (readMoreBtn && modal && modalTitle && modalText) {
                e.preventDefault();
                e.stopPropagation();

                const card = readMoreBtn.closest('.activity-card');
                if (!card) return;
                const titleEl = card.querySelector('h3');
                const excerptEl = card.querySelector('.excerpt-text');

                modalTitle.textContent = titleEl ? titleEl.textContent : '';
                modalText.textContent = excerptEl ? excerptEl.textContent : '';
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        });

        resultsContainer.addEventListener('mousedown', function(e) {
            const contactBtn = e.target.closest('.contact-number');
            if (contactBtn) {
                contactBtn.style.outline = 'none';
            }
        });

        resultsContainer.addEventListener('focusout', function(e) {
            const contactBtn = e.target.closest('.contact-number');
            if (contactBtn) {
                contactBtn.style.outline = '';
            }
        });
    }

    // ===== MODAL CLOSE HANDLERS =====
    if (closeBtn && modal) {
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
    }

    window.addEventListener('click', function(event) {
        if (modal && event.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && modal && modal.style.display === 'block') {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        if (event.key === 'Tab' && document.activeElement && document.activeElement.classList.contains('contact-number')) {
            document.activeElement.style.outline = '2px solid #2d8659';
        }

        if (event.key === 'Enter' && document.activeElement && document.activeElement.classList.contains('contact-number')) {
            event.preventDefault();
            document.activeElement.click();
        }
    });

    // ===== SMOOTH SCROLLING FOR ANCHORS =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });

    // ===== RESIZE DEBOUNCING =====
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func(...args), wait);
        };
    }

    setTimeout(adjustCardHeights, 100);
    window.addEventListener('resize', debounce(adjustCardHeights, 250));
});
