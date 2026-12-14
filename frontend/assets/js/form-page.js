import { appUrl, post, request } from './api.js';
import { icon, mountIcons } from './icons.js';
import { openImageModal } from './common.js';
import { resources } from './resources.js';
import {
    byId,
    query,
    bindText,
    bindLinks,
    fillForm,
    fillOptions,
    plateDisplay,
    vehicleLabel,
    cloneTemplate,
    revealTemplates,
    imageUrl,
    toggle,
    showError,
    cash,
    toast,
    reportError
} from './dom.js';

export function initResourceForm(page, data) {
    const resource = page.resource;
    const meta = resources[resource];
    const root = byId('pageContent');
    const form = byId('resourceForm');

    bindText(root, {
        title: page.title,
        singular: meta.singular,
        listTitle: meta.title.toLocaleLowerCase('vi'),
        saveLabel: page.id ? 'Lưu thay đổi' : 'Thêm mới'
    });
    bindLinks(root, {
        back: 'admin/' + resource,
        detail: 'admin/ho-so/' + page.id
    });
    toggle(byId('view-detail'), Boolean(page.id && resource === 'violations'));
    fillForm(form, { ...data.values, resource, id: page.id || '' });
    initImagePreview(form);

    // Nút Lưu và phím Enter cùng gọi hàm này; khóa nút để tránh gửi hai lần.
    async function submitResource() {
        if (!form.reportValidity()) return;
        const button = query('#save-record');
        if (!button || button.disabled) return;
        clearFieldErrors(form);
        showError('formError');
        button.disabled = true;
        try {
            const response = await post('api/save', new FormData(form));
            location.assign(appUrl(response.redirect));
        } catch (error) {
            if (error.status === 401) reportError(error);
            else {
                showError('formError', error.message);
                showFieldErrors(form, error.fields || {});
                form.querySelector('.is-invalid')?.focus();
            }
            button.disabled = false;
        }
    }

    const saveButton = query('#save-record');
    if (saveButton) {
        saveButton.addEventListener('click', function (event) {
            event.preventDefault();
            submitResource();
        });
    }

    // Submit dùng chung để Enter và requestSubmit() tiếp tục lưu đúng một lần.
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        submitResource();
    });
}

export function requiredMark() {
    const span = document.createElement('span');
    span.className = 'text-danger';
    span.textContent = ' *';
    return span;
}

function clearFieldErrors(form) {
    form.querySelectorAll('.field-error').forEach((element) => element.remove());
    form.querySelectorAll('.is-invalid').forEach((input) => {
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');
        input.removeAttribute('aria-describedby');
    });
}

function showFieldErrors(form, errors) {
    Object.entries(errors).forEach(([name, message]) => {
        const field = form.querySelector('[id="' + name + '"]');
        if (!field) return;
        const error = document.createElement('div');
        error.className = 'field-error';
        error.id = name + 'Error';
        error.textContent = message;
        field.classList.add('is-invalid');
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', error.id);
        field.insertAdjacentElement('afterend', error);
    });
}

export function initFineReference() {
    const select = byId('violation_type_id');
    let sequence = 0;
    select.addEventListener('change', async () => {
        const current = ++sequence;
        if (!select.value) return;
        try {
            const result = await request('api/fine?id=' + encodeURIComponent(select.value));
            if (current !== sequence) return;
            byId('fine_amount').value = result.fine;
            byId('fineHint').textContent =
                'Mức tham khảo: ' + cash(result.fine) + '. Có thể chỉnh trước khi lưu.';
        } catch (error) {
            reportError(error);
        }
    });
}

function initImagePreview(form) {
    form.querySelectorAll('[data-preview]').forEach((input) => {
        let objectUrls = [];
        input.addEventListener('change', () => {
            objectUrls.forEach(URL.revokeObjectURL);
            objectUrls = [];
            const preview = byId(input.dataset.preview);
            preview.replaceChildren();
            Array.from(input.files).forEach((file) => {
                if (
                    !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) ||
                    file.size > 5 * 1024 * 1024
                ) {
                    toast('Chọn ảnh JPG, PNG, WebP tối đa 5 MB.', true);
                    return;
                }
                const image = document.createElement('img');
                image.alt = 'Xem trước ' + file.name;
                image.src = URL.createObjectURL(file);
                objectUrls.push(image.src);
                preview.append(image);
            });
        });
        window.addEventListener('pagehide', () => objectUrls.forEach(URL.revokeObjectURL));
    });
}
