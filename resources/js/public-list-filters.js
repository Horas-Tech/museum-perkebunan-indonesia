const list = document.querySelector('[data-filter-list]');

if (list && window.fetch && window.AbortController && window.DOMParser && window.history.pushState) {
    enableFilters(list);
}

function enableFilters(list) {
    const filterLinks = '[data-filter-link], .pagination-container a[href]';
    const defaults = new URLSearchParams(list.dataset.filterDefault);
    let renderedKey = filterKey(location.href);
    let pending = null;
    let debounceTimer;
    let searchRevision = 0;

    function filterKey(url) {
        const { pathname, searchParams } = new URL(url, location.href);
        for (const name of new Set(searchParams.keys())) {
            if (searchParams.getAll(name).length !== 1) continue;
            const value = searchParams.get(name);
            if (value === '' || value === defaults.get(name) || (name === 'page' && value === '1')) {
                searchParams.delete(name);
            }
        }
        searchParams.sort();
        return pathname + '?' + searchParams;
    }

    function setLoading(loading) {
        list.classList.toggle('is-loading', loading);
        list.querySelector('#activitiesResultsWrapper')?.classList.toggle('is-loading', loading);
        const results = list.querySelector('#activitiesResults') || list;
        if (loading) {
            results.setAttribute('aria-busy', 'true');
        } else {
            results.removeAttribute('aria-busy');
        }
    }

    function formUrl(form) {
        const url = new URL(form.action);
        url.search = new URLSearchParams(new FormData(form));
        const search = url.searchParams.get('search')?.trim();
        if (search) {
            url.searchParams.set('search', search);
        } else {
            url.searchParams.delete('search');
        }
        if (pending && form.elements.type) {
            url.searchParams.set('type', pending.url.searchParams.get('type') || 'all');
        }
        return url;
    }

    function updateSearchLinks(search) {
        list.querySelectorAll('[data-filter-with-search]').forEach(link => {
            const url = new URL(link.href);
            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }
            link.href = url;
        });
    }

    async function load(url, historyMode = 'push') {
        clearTimeout(debounceTimer);
        const key = filterKey(url);
        if (key === pending?.key) {
            if (historyMode !== 'replace') pending.historyMode = historyMode;
            return;
        }

        pending?.controller.abort();
        if (key === renderedKey) {
            pending = null;
            setLoading(false);
            return;
        }

        const controller = new AbortController();
        const request = { key, url, controller, historyMode, searchRevision };
        pending = request;
        setLoading(true);
        const timeout = setTimeout(() => controller.abort(), 10_000);

        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);

            const html = await response.text();
            if (pending !== request) return;
            const nextList = new DOMParser().parseFromString(html, 'text/html').querySelector('[data-filter-list]');
            if (!nextList) throw new Error('Respons tidak memuat hasil filter');

            const finalUrl = new URL(response.url || url);
            if (finalUrl.origin !== location.origin || finalUrl.pathname !== url.pathname) {
                throw new Error('Respons filter dialihkan');
            }

            const focused = list.contains(document.activeElement) ? document.activeElement : null;
            const searchInput = list.querySelector('input[name="search"]');
            const selection = searchInput && searchInput === focused
                ? [searchInput.selectionStart, searchInput.selectionEnd, searchInput.selectionDirection]
                : null;
            const draft = searchRevision !== request.searchRevision ? searchInput?.value : null;
            const scrollX = window.scrollX;
            const scrollY = window.scrollY;

            list.replaceChildren(...nextList.childNodes);
            if (draft != null) {
                list.querySelector('input[name="search"]').value = draft;
                updateSearchLinks(draft.trim());
            }

            renderedKey = filterKey(finalUrl);
            if (request.historyMode === 'push' && renderedKey !== filterKey(location.href)) {
                history.pushState(null, '', finalUrl);
            } else if (request.historyMode === 'replace') {
                history.replaceState(null, '', finalUrl);
            }

            if (focused) {
                const focusTarget = (focused.id && document.getElementById(focused.id))
                    || list.querySelector('.pagination-container [aria-current="page"], [data-filter-link][aria-current="page"]')
                    || list.querySelector('input[name="search"]');
                focusTarget?.focus({ preventScroll: true });
                if (selection && focusTarget?.matches('input[type="search"]')) {
                    focusTarget.setSelectionRange(...selection);
                }
            }
            window.scrollTo({ left: scrollX, top: scrollY, behavior: 'instant' });
        } catch (error) {
            if (pending !== request) return;
            console.warn('Gagal memuat hasil filter:', error);
            if (request.historyMode === 'none') {
                location.reload();
            } else {
                location.assign(url);
            }
        } finally {
            clearTimeout(timeout);
            if (pending === request) {
                pending = null;
                setLoading(false);
            }
        }
    }

    list.addEventListener('submit', event => {
        const form = event.target;
        if (form.method !== 'get') return;
        event.preventDefault();
        load(formUrl(form));
    });

    list.addEventListener('change', event => {
        if (event.target.matches('[data-filter-submit]')) {
            load(formUrl(event.target.form));
        }
    });

    list.addEventListener('input', event => {
        if (!event.target.matches('input[name="search"]')) return;
        searchRevision++;
        if (!event.target.matches('[data-filter-live]')) return;

        updateSearchLinks(event.target.value.trim());
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const input = list.querySelector('[data-filter-live]');
            load(formUrl(input.form), 'replace');
        }, 320);
    });

    list.addEventListener('click', event => {
        const link = event.target.closest(filterLinks);
        if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        load(new URL(link.href));
    });

    window.addEventListener('popstate', () => load(new URL(location.href), 'none'));
}
