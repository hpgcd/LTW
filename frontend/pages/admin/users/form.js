import { initResourceForm, initFineReference, requiredMark } from '../../../assets/js/form-page.js';
import { byId, query, fillOptions, plateDisplay, vehicleLabel, revealTemplates, imageUrl } from '../../../assets/js/dom.js';
import { openImageModal } from '../../../assets/js/common.js';

// Chuẩn bị các ô nhập của trang, sau đó gắn nút Lưu và submit.
export function initPage(page, data) {
    byId('password').required = !page.id;
    if (page.id) byId('passwordLabel').textContent = 'Mật khẩu mới';
    byId('passwordHint').textContent = page.id ? 'Để trống để giữ mật khẩu hiện tại.' : 'Từ 8 đến 72 byte.';
    initResourceForm(page, data);
}
