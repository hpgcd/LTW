import { appUrl } from './api.js';
import { mountIcons } from './icons.js';

export const byId = (id) => document.getElementById(id);
export const query = (selector, root = document) => root.querySelector(selector);
export const number = (value) => new Intl.NumberFormat('vi-VN').format(Number(value) || 0);
export const cash = (value) => number(value) + ' đ';

export function plateDisplay(value = '') {
    return value.replace(/^(\d{2}[A-Z]{1,2}\d?)(\d{3})(\d{2})$/, '$1-$2.$3');
}

export function vehicleLabel(value) {
    return { car: 'Ô tô', motorcycle: 'Xe máy', other: 'Khác' }[value] || value;
}

export function dateTime(value) {
    if (!value) return '—';
    // DATETIME trong CSDL là giờ địa phương, không tự chuyển múi giờ.
    const [date, time = '00:00'] = value.replace('T', ' ').split(' ');
    const [year, month, day] = date.split('-');
    return `${day}/${month}/${year} · ${time.slice(0, 5)}`;
}

export function imageUrl(path) {
    const filename = String(path).replace(/\\/g, '/').split('/').pop();
    return appUrl('uploads/' + encodeURIComponent(filename));
}

/** Gán bằng textContent để nội dung từ CSDL không trở thành mã HTML. */
export function bindText(root, values) {
    root.querySelectorAll('[data-text]').forEach((element) => {
        const key = element.dataset.text;
        if (Object.hasOwn(values, key)) element.textContent = values[key] ?? '';
    });
}

export function bindLinks(root, links) {
    root.querySelectorAll('[data-link]').forEach((element) => {
        const key = element.dataset.link;
        if (Object.hasOwn(links, key)) element.dataset.href = appUrl(links[key]);
    });
}

/** Gắn chuyển trang cho button; URL có thể được điền sau bằng bindLinks. */
export function initNavigation(root = document) {
    root.querySelectorAll('button.nav-button').forEach((button) => {
        if (button.dataset.navigationReady) return;
        button.dataset.navigationReady = 'true';
        button.addEventListener('click', function (event) {
            if (event.defaultPrevented || !button.dataset.href) return;
            const url = appUrl(button.dataset.href);
            if (button.dataset.target === '_blank' || event.ctrlKey || event.metaKey || event.shiftKey) {
                window.open(url, '_blank', 'noopener');
            } else {
                location.assign(url);
            }
        });
        button.addEventListener('auxclick', function (event) {
            if (event.button === 1 && button.dataset.href) {
                event.preventDefault();
                window.open(appUrl(button.dataset.href), '_blank', 'noopener');
            }
        });
    });
}

export function cloneTemplate(id) {
    const template = byId(id);
    if (!template) throw new Error('Thiếu mẫu giao diện: ' + id);
    const fragment = template.content.cloneNode(true);
    mountIcons(fragment);
    initNavigation(fragment);
    return fragment;
}

/** Các dòng lặp dùng ID kèm mã bản ghi để không trùng ID trong cùng trang. */
export function suffixIds(root, suffix) {
    root.querySelectorAll('[id]').forEach((element) => {
        element.setAttribute('id', element.getAttribute('id') + '-' + suffix);
    });
}

export function toggle(element, visible) {
    element.classList.toggle('d-none', !visible);
}

export function showError(id, message = '') {
    const element = byId(id);
    if (!element) return;
    element.textContent = message;
    toggle(element, Boolean(message));
}

export function toast(message, error = false) {
    const host = byId('toastHost');
    if (!host) return;
    const element = document.createElement('div');
    element.className = 'app-toast' + (error ? ' error' : '');
    element.textContent = message;
    host.append(element);
    setTimeout(() => element.remove(), 5000);
}

export function reportError(error) {
    if (error.status === 401) {
        location.assign(appUrl('admin/login'));
        return;
    }
    toast(error.message, true);
}

export function statusBadge(status, label) {
    const badge = document.createElement('span');
    badge.className = 'status-pill ' + (status === 'processed' ? 'done' : 'pending');
    badge.append(document.createElement('span'));
    badge.append(label || (status === 'processed' ? 'Đã xử lý' : 'Chưa xử lý'));
    return badge;
}

export function fillOptions(select, rows, getLabel) {
    rows.forEach((row) => select.add(new Option(getLabel(row), row.id)));
}

export function fillForm(form, values) {
    Array.from(form.elements).forEach((field) => {
        if (!Object.hasOwn(values, field.name) || field.type === 'file') return;
        if (field.type === 'checkbox') {
            field.checked = Number(values[field.name]) === 1;
        } else {
            field.value = values[field.name] ?? '';
        }
    });
}

/** Bật nội dung có điều kiện trong thẻ <template>. */
export function revealTemplates(root, selector, visible) {
    root.querySelectorAll(selector).forEach((template) => {
        if (visible) template.replaceWith(template.content.cloneNode(true));
        else template.remove();
    });
}

export function rowValues(row) {
    return {
        ...row,
        recordNumber: '#' + String(row.id).padStart(4, '0'),
        plate: plateDisplay(row.license_plate),
        vehicle: vehicleLabel(row.vehicle_type),
        occurred_at: dateTime(row.occurred_at),
        uploaded_at: dateTime(row.uploaded_at),
        fine: cash(row.fine_amount),
        referenceFine: cash(row.reference_fine),
        brand: row.brand || '—',
        color: row.color || '—'
    };
}
