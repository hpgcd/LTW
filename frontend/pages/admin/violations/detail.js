import { post } from '../../../assets/js/api.js';
import { mountIcons } from '../../../assets/js/icons.js';
import { openImageModal, openDeleteModal } from '../../../assets/js/common.js';
import {
    byId,
    query,
    bindText,
    bindLinks,
    dateTime,
    plateDisplay,
    vehicleLabel,
    cash,
    statusBadge,
    revealTemplates,
    cloneTemplate,
    suffixIds,
    imageUrl,
    toast,
    reportError
} from '../../../assets/js/dom.js';

export function initDetail(page, data) {
    const root = byId('recordDetail');
    const record = data.record;
    if (!page.admin) root.className = 'container page-section';
    revealTemplates(root, '[data-admin-only]', page.admin);
    revealTemplates(root, '[data-coordinates]', record.latitude !== null);
    revealTemplates(root, '[data-description]', Boolean(record.description));
    mountIcons(root);

    bindText(root, {
        ...record,
        recordNumber: String(record.id).padStart(4, '0'),
        plate: plateDisplay(record.license_plate),
        vehicleDescription: [
            vehicleLabel(record.vehicle_type),
            record.brand || 'Chưa ghi hãng',
            record.color || 'Chưa ghi màu'
        ].join(' · '),
        occurred_at: dateTime(record.occurred_at),
        created_at: dateTime(record.created_at),
        fine: cash(record.fine_amount),
        imageCount: data.images.length,
        backLabel: page.admin ? 'Danh sách hồ sơ' : 'Trang tra cứu'
    });
    bindLinks(root, {
        back: page.admin ? 'admin/violations' : '',
        edit: 'admin/violations/' + record.id + '/edit',
        addImage: 'admin/evidence/create?violation_id=' + record.id
    });
    const description = root.querySelector('[data-text="description"]');
    if (description) description.style.whiteSpace = 'pre-line';
    byId('statusBadge').replaceChildren(statusBadge(record.status));
    renderEvidence(data.images, page.admin, record.id);

    const form = byId('statusForm');
    if (!form) return;
    form.elements.id.value = record.id;
    form.elements.status.value = record.status;
    async function submitStatus() {
        if (!form.reportValidity()) return;
        const button = query('#save-status');
        if (!button || button.disabled) return;
        button.disabled = true;
        try {
            const response = await post('api/status', new FormData(form));
            byId('statusBadge').replaceChildren(statusBadge(response.status));
            toast(response.message);
        } catch (error) {
            reportError(error);
        } finally {
            button.disabled = false;
        }
    }

    const statusButton = query('#save-status');
    if (statusButton) {
        statusButton.addEventListener('click', function (event) {
            event.preventDefault();
            submitStatus();
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        submitStatus();
    });
}

function renderEvidence(images, admin, recordId) {
    const target = byId('evidenceContent');
    if (!images.length) {
        target.replaceWith(cloneTemplate('evidenceEmpty'));
        return;
    }
    const grid = document.createElement('div');
    grid.className = 'evidence-grid';

    images.forEach((image) => {
        const item = cloneTemplate('evidenceItem');
        bindText(item, { uploaded_at: dateTime(image.uploaded_at) });
        bindLinks(item, { edit: 'admin/evidence/' + image.id + '/edit' });
        const button = query('#view-image', item);
        button.dataset.image = imageUrl(image.file_path);
        button.querySelector('img').src = button.dataset.image;
        button.querySelector('img').alt = 'Bằng chứng hồ sơ ' + recordId;
        if (button) {
            button.addEventListener('click', function () {
                openImageModal(button.dataset.image);
            });
        }
        if (admin) {
            const form = item.querySelector('#evidenceDeleteForm');
            form.elements.id.value = image.id;
            form.dataset.label = 'ảnh bằng chứng #' + image.id;
            const deleteButton = query('#delete-image', item);
            if (deleteButton) {
                deleteButton.addEventListener('click', function (event) {
                    event.preventDefault();
                    openDeleteModal(form);
                });
            }
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                openDeleteModal(form);
            });
        } else {
            item.querySelector('[data-image-admin]').remove();
        }
        // Ví dụ: evidenceViewButton-8, evidenceDeleteButton-8.
        suffixIds(item, image.id);
        grid.append(item);
    });
    target.replaceWith(grid);
}
