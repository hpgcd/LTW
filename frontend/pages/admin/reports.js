import {
    byId,
    query,
    bindText,
    bindLinks,
    fillOptions,
    fillForm,
    cloneTemplate,
    rowValues,
    cash,
    number,
    statusBadge,
    toggle
} from '../../assets/js/dom.js';

export function initReports(page, data) {
    const root = byId('pageContent');
    const filters = location.search;
    bindLinks(root, {
        csv: 'admin/bao-cao/csv' + filters
    });
    bindText(root, { generated_at: data.generated_at });
    fillOptions(byId('filterType'), data.types, (type) => type.name);
    fillForm(byId('reportFilters'), Object.fromEntries(new URLSearchParams(filters)));
    root.querySelectorAll('[data-summary]').forEach((element) => {
        const key = element.dataset.summary;
        const value = data.statistics.summary[key];
        element.textContent = key === 'fine' ? cash(value) : number(value);
    });
    toggle(byId('reportEmpty'), !data.result.rows.length);
    toggle(byId('reportTable'), data.result.rows.length > 0);
    toggle(byId('printReportAction'), page.print);
    const filterButton = query('#apply-filters');
    if (filterButton) {
        filterButton.addEventListener('click', function (event) {
            event.preventDefault();
            // Giữ cách lọc báo cáo bằng GET và điều hướng của trình duyệt.
            query('#reportFilters').requestSubmit();
        });
    }
    const tbody = root.querySelector('tbody');
    data.result.rows.forEach((row) => {
        const item = cloneTemplate('reportRow');
        bindText(item, { ...rowValues(row), id: '#' + row.id });
        item.querySelector('[data-status]').append(statusBadge(row.status));
        tbody.append(item);
    });
}
