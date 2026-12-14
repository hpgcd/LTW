import { request } from '../../assets/js/api.js';
import { byId, query, fillOptions, showError } from '../../assets/js/dom.js';
import { renderRecords } from '../../assets/js/table-renderer.js';

export function initLookup(data) {
    const form = byId('lookupForm');
    const target = byId('lookupResults');
    fillOptions(byId('lookupType'), data.types, (type) => type.name);
    let controller;

    async function search(page = 1) {
        if (!form.reportValidity()) return;
        controller?.abort();
        const current = new AbortController();
        controller = current;

        const params = new URLSearchParams(new FormData(form));
        params.set('page', page);
        const button = byId('search-violation');
        showError('lookupError');
        target.classList.add('is-loading');
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');

        try {
            const response = await request('api/lookup?' + params, { signal: current.signal });
            renderRecords(target, response.result, false, 'Kết quả tra cứu', search);
            target.dataset.loaded = '1';
        } catch (error) {
            if (error.name !== 'AbortError') showError('lookupError', error.message);
        } finally {
            if (!current.signal.aborted) {
                target.classList.remove('is-loading');
                button.disabled = false;
                button.removeAttribute('aria-busy');
            }
        }
    }

    const searchButton = query('#search-violation');
    if (searchButton) {
        searchButton.addEventListener('click', function (event) {
            event.preventDefault();
            search();
        });
    }

    // Giữ submit để Enter và requestSubmit() tiếp tục dùng cùng chức năng.
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        search();
    });

    form.addEventListener('change', function () {
        if (target.dataset.loaded === '1') search();
    });

    const advancedButton = query('#toggle-filters');
    if (advancedButton) {
        advancedButton.addEventListener('click', function () {
            const filters = query('#advancedFilters');
            bootstrap.Collapse.getOrCreateInstance(filters, { toggle: false }).toggle();
        });
        query('#advancedFilters').addEventListener('shown.bs.collapse', function () {
            advancedButton.setAttribute('aria-expanded', 'true');
        });
        query('#advancedFilters').addEventListener('hidden.bs.collapse', function () {
            advancedButton.setAttribute('aria-expanded', 'false');
        });
    }
}
