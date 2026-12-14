import { appUrl, request } from './api.js';
import { resources } from './resources.js';
import { byId, query, bindText, bindLinks, fillOptions, fillForm, toggle, showError } from './dom.js';
import { renderList } from './table-renderer.js';

export function initListing(page, data) {
    const resource = page.resource;
    const meta = resources[resource];
    const form = byId('listFilters');
    const target = byId('listResults');
    const isViolation = resource === 'violations';
    form.elements.resource.value = resource;
    bindLinks(byId('pageContent'), { create: 'admin/' + resource + '/create' });
    if (isViolation) {
        fillOptions(byId('filterType'), data.types, (type) => type.name);
    } else {
        form.elements.q.placeholder = 'Tìm kiếm ' + meta.title.toLocaleLowerCase('vi') + '…';
    }
    fillForm(form, Object.fromEntries(new URLSearchParams(location.search)));
    renderList(target, data.result, resource, load);
    let controller;
    let searchTimer;

    async function load(pageNumber = 1) {
        if (!form.reportValidity()) return;
        controller?.abort();
        const current = new AbortController();
        controller = current;
        const params = new URLSearchParams(new FormData(form));
        params.set('page', pageNumber);
        showError('listError');
        target.classList.add('is-loading');

        try {
            const response = await request('api/list?' + params, { signal: current.signal });
            renderList(target, response.result, resource, load);
            params.delete('resource');
            history.replaceState({}, '', location.pathname + '?' + params);
        } catch (error) {
            if (error.status === 401) location.reload();
            else if (error.name !== 'AbortError') showError('listError', error.message);
        } finally {
            if (!current.signal.aborted) target.classList.remove('is-loading');
        }
    }

    const filterButton = query('#apply-filters');
    if (filterButton) {
        filterButton.addEventListener('click', function (event) {
            event.preventDefault();
            clearTimeout(searchTimer);
            load();
        });
    }

    const searchButton = query('#search-record');
    if (searchButton) {
        searchButton.addEventListener('click', function (event) {
            event.preventDefault();
            clearTimeout(searchTimer);
            load();
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(searchTimer);
        load();
    });
    form.addEventListener('change', function () {
        load();
    });
    form.addEventListener('input', function (event) {
        if (event.target.type !== 'search') return;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => load(), 350);
    });

    const resetButtonId = isViolation ? 'reset-violation-filters' : 'reset-filters';
    const resetButton = query('#' + resetButtonId);
    if (resetButton) {
        resetButton.addEventListener('click', function () {
            clearTimeout(searchTimer);
            form.reset();
            load();
        });
    }

    document.addEventListener('resource-deleted', function () {
        const pageNumber = Number(new URLSearchParams(location.search).get('page')) || 1;
        load(pageNumber);
    });
}
