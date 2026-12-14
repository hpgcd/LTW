import { appUrl } from '../../../assets/js/api.js';
import { query } from '../../../assets/js/dom.js';
import { initListing } from '../../../assets/js/list-page.js';

// Dữ liệu bảng, tìm kiếm và phân trang dùng chung; nút Thêm nằm ngay tại trang này.
export function initPage(page, data) {
    initListing(page, data);

    const addButton = query('#add-violation');
    if (addButton) {
        addButton.addEventListener('click', function (event) {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            location.assign(appUrl('admin/violations/create'));
        });
    }
}
