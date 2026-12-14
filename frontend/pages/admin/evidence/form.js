import { initResourceForm, initFineReference, requiredMark } from '../../../assets/js/form-page.js';
import { byId, query, fillOptions, plateDisplay, vehicleLabel, revealTemplates, imageUrl } from '../../../assets/js/dom.js';
import { openImageModal } from '../../../assets/js/common.js';

// Chuẩn bị các ô nhập của trang, sau đó gắn nút Lưu và submit.
export function initPage(page, data) {
    fillOptions(byId('violation_id'), data.records, (record) => {
        return '#' + record.id + ' · ' + plateDisplay(record.license_plate) + ' · ' + record.name;
    });
    revealTemplates(byId('pageContent'), '#currentEvidence', Boolean(page.id));
    const imageButton = query('#current-image');
    if (imageButton) {
        imageButton.dataset.image = imageUrl(data.values.file_path);
        imageButton.querySelector('img').src = imageButton.dataset.image;
        imageButton.addEventListener('click', function () {
            openImageModal(imageButton.dataset.image);
        });
    }
    byId('images').required = !page.id;
    byId('evidenceImageLabel').textContent = page.id ? 'Thay ảnh mới' : 'Chọn ảnh bằng chứng';
    if (!page.id) byId('evidenceImageLabel').append(requiredMark());
    byId('evidenceImageHint').textContent = page.id ? 'Để trống để giữ ảnh cũ.' : '';
    initResourceForm(page, data);
}
