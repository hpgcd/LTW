import { appUrl } from './api.js';
import { icon } from './icons.js';
import { openImageModal, openDeleteModal } from './common.js';
import { resources } from './resources.js';
import {
    query,
    bindText,
    bindLinks,
    cloneTemplate,
    rowValues,
    statusBadge,
    imageUrl,
    suffixIds
} from './dom.js';

/** Mỗi nút phân trang được gắn click ngay khi tạo ra. */
export function renderPagination(target, result, idPrefix, onPageChange = null) {
    target.replaceChildren();
    if (!result.total) return;

    const fragment = cloneTemplate('pagination');
    bindText(fragment, {
        from: (result.page - 1) * result.limit + 1,
        to: Math.min(result.page * result.limit, result.total),
        total: result.total
    });
    const buttons = fragment.querySelector('ul');

    function addButton(label, page, disabled = false, idSuffix = String(page)) {
        const item = cloneTemplate('page-button');
        const li = item.querySelector('li');
        const pageButton = query('#page-button', item);
        if (pageButton) {
            pageButton.id = idPrefix + '-' + idSuffix;
            pageButton.textContent = label;
            pageButton.dataset.page = page;
            pageButton.disabled = disabled;
            if (onPageChange) {
                pageButton.addEventListener('click', function () {
                    if (!pageButton.disabled) onPageChange(page);
                });
            }
            if (page === result.page) pageButton.setAttribute('aria-current', 'page');
        }
        li.classList.toggle('disabled', disabled);
        li.classList.toggle('active', page === result.page);
        buttons.append(item);
    }

    addButton('Trước', result.page - 1, result.page <= 1, 'previous');
    for (let page = Math.max(1, result.page - 2); page <= Math.min(result.pages, result.page + 2); page++) {
        addButton(page, page);
    }
    addButton('Sau', result.page + 1, result.page >= result.pages, 'next');
    target.replaceWith(fragment);
}

export function renderRecords(
    target,
    result,
    admin = false,
    heading = 'Kết quả tra cứu',
    onPageChange = null
) {
    if (!result.rows.length) {
        target.replaceChildren(cloneTemplate('recordsEmpty'));
        return;
    }

    const fragment = cloneTemplate('recordsTable');
    bindText(fragment, { total: result.total });
    fragment.querySelector('.results-heading h3').firstChild.textContent = heading + ' ';
    const tbody = fragment.querySelector('tbody');
    result.rows.forEach((row) => {
        const item = cloneTemplate('recordRow');
        bindText(item, rowValues(row));
        bindLinks(item, { detail: (admin ? 'admin/' : '') + 'ho-so/' + row.id });
        item.querySelector('[data-status]').append(statusBadge(row.status));
        suffixIds(item, (admin ? 'recent' : 'lookup') + '-' + row.id);
        tbody.append(item);
    });
    renderPagination(
        fragment.querySelector('[data-pagination]'),
        result,
        admin ? 'recent-page' : 'lookup-page',
        onPageChange
    );
    target.replaceChildren(fragment);
}

function rowActions(resource, row) {
    const fragment = cloneTemplate('rowActions');
    bindLinks(fragment, { edit: 'admin/' + resource + '/' + row.id + '/edit' });

    const detailLink = query('#view-row', fragment);
    if (detailLink && resource === 'violations') {
        detailLink.dataset.href = appUrl('admin/ho-so/' + row.id);
        detailLink.setAttribute('aria-label', 'Xem hồ sơ ' + row.id);
    } else if (detailLink) {
        detailLink.remove();
    }

    const editLink = query('#edit-row', fragment);
    if (editLink) editLink.setAttribute('aria-label', 'Sửa bản ghi ' + row.id);

    const form = query('#rowDeleteForm', fragment);
    form.elements.resource.value = resource;
    form.elements.id.value = row.id;
    form.dataset.label = resources[resource].singular + ' #' + row.id;

    const deleteButton = query('#delete-row', fragment);
    if (deleteButton) {
        deleteButton.setAttribute('aria-label', 'Xóa bản ghi ' + row.id);
        deleteButton.addEventListener('click', function (event) {
            event.preventDefault();
            openDeleteModal(form);
        });
    }
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        openDeleteModal(form);
    });

    suffixIds(fragment, resource + '-' + row.id);
    return fragment;
}

export function renderList(target, result, resource, onPageChange = null) {
    const meta = resources[resource];
    const fragment = cloneTemplate('listTable');
    bindText(fragment, { title: meta.title.toLocaleLowerCase('vi'), total: result.total });

    if (!result.rows.length) {
        const empty = cloneTemplate('listEmpty');
        empty.querySelector('[data-list-icon]').replaceWith(icon(meta.icon, 32));
        bindLinks(empty, { create: 'admin/' + resource + '/create' });
        fragment.querySelector('[data-list-body]').replaceWith(empty);
        target.replaceChildren(fragment);
        return;
    }

    const header = fragment.querySelector('thead tr');
    [...meta.columns, 'Thao tác'].forEach((label, index, columns) => {
        const th = document.createElement('th');
        th.textContent = label;
        if (index === columns.length - 1) th.className = 'text-end';
        header.append(th);
    });

    const tbody = fragment.querySelector('tbody');
    result.rows.forEach((row) => {
        const item = cloneTemplate(meta.rowTemplate);
        const values = rowValues(row);
        values.description = String(row.description || '').slice(0, 100);
        if (String(row.description || '').length > 100) values.description += '…';
        bindText(item, values);
        bindLinks(item, { detail: 'admin/ho-so/' + row.violation_id });

        const status = item.querySelector('[data-status]');
        if (status) status.append(statusBadge(row.status));
        const account = item.querySelector('[data-account-status]');
        if (account) {
            const active = Number(row.is_active) === 1;
            account.append(
                statusBadge(active ? 'processed' : 'pending', active ? 'Đang hoạt động' : 'Đã khóa')
            );
        }

        const imageButton = query('#preview-image', item);
        if (imageButton) {
            imageButton.dataset.image = imageUrl(row.file_path);
            imageButton.querySelector('img').src = imageButton.dataset.image;
            imageButton.querySelector('img').alt = 'Bằng chứng hồ sơ ' + row.violation_id;
            imageButton.addEventListener('click', function () {
                openImageModal(imageButton.dataset.image);
            });
        }

        suffixIds(item, row.id);
        item.querySelector('[data-row-actions]').append(rowActions(resource, row));
        tbody.append(item);
    });
    renderPagination(
        fragment.querySelector('[data-pagination]'),
        result,
        'list-page-' + resource,
        onPageChange
    );
    target.replaceChildren(fragment);
}
