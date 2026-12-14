import { initResourceForm, initFineReference, requiredMark } from '../../../assets/js/form-page.js';
import { byId, query, fillOptions, plateDisplay, vehicleLabel, revealTemplates, imageUrl } from '../../../assets/js/dom.js';
import { openImageModal } from '../../../assets/js/common.js';

// Chuẩn bị các ô nhập của trang, sau đó gắn nút Lưu và submit.
export function initPage(page, data) {

    initResourceForm(page, data);
}
