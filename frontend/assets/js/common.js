import { appUrl, post } from './api.js';
import { byId, query, toast, reportError, initNavigation } from './dom.js';

// Lưu form đang chờ người dùng xác nhận xóa.
let pendingDelete = null;

export function openImageModal(src) {
    byId('modalImage').src = src;
    bootstrap.Modal.getOrCreateInstance(byId('imageModal')).show();
}

export function openDeleteModal(form) {
    pendingDelete = form;
    byId('deleteMessage').textContent =
        'Bạn muốn xóa ' + form.dataset.label + '? Thao tác này không thể hoàn tác.';
    bootstrap.Modal.getOrCreateInstance(byId('confirmDeleteModal')).show();
}

/** Các nút cố định: tìm theo ID, kiểm tra tồn tại, rồi gắn click trực tiếp. */
export function initCommon() {
    initNavigation();
    const printRecordButton = query('#print-record');
    if (printRecordButton) {
        printRecordButton.addEventListener('click', function () {
            window.print();
        });
    }

    const printReportButton = query('#print-report');
    if (printReportButton) {
        printReportButton.addEventListener('click', function () {
            window.print();
        });
    }

    const passwordButton = query('#toggle-password');
    if (passwordButton) {
        passwordButton.addEventListener('click', function () {
            const input = query('#password');
            input.type = input.type === 'password' ? 'text' : 'password';
            passwordButton.setAttribute(
                'aria-label',
                input.type === 'password' ? 'Hiện mật khẩu' : 'Ẩn mật khẩu'
            );
        });
    }

    const closeImageButton = query('#close-image');
    if (closeImageButton) {
        closeImageButton.addEventListener('click', function () {
            bootstrap.Modal.getOrCreateInstance(byId('imageModal')).hide();
        });
    }

    const cancelDeleteButton = query('#cancel-delete');
    if (cancelDeleteButton) {
        cancelDeleteButton.addEventListener('click', function () {
            bootstrap.Modal.getOrCreateInstance(byId('confirmDeleteModal')).hide();
        });
    }

    const confirmDeleteButton = query('#confirm-delete');
    if (confirmDeleteButton) {
        confirmDeleteButton.addEventListener('click', async function () {
            if (!pendingDelete || confirmDeleteButton.disabled) return;
            confirmDeleteButton.disabled = true;
            try {
                const result = await post('api/delete', new FormData(pendingDelete));
                bootstrap.Modal.getOrCreateInstance(byId('confirmDeleteModal')).hide();
                toast(result.message);
                if (byId('listFilters')) document.dispatchEvent(new Event('resource-deleted'));
                else location.reload();
            } catch (error) {
                reportError(error);
            } finally {
                confirmDeleteButton.disabled = false;
            }
        });
    }

    const sidebar = query('#sidebar');
    const menuButton = query('#toggle-menu');
    if (menuButton) {
        menuButton.addEventListener('click', function () {
            sidebar.classList.toggle('is-open');
        });
    }
    // Bấm ngoài menu trên điện thoại vẫn thu gọn menu như trước.
    document.addEventListener('click', function (event) {
        if (
            innerWidth < 992 &&
            sidebar &&
            !sidebar.contains(event.target) &&
            !menuButton?.contains(event.target)
        ) {
            sidebar.classList.remove('is-open');
        }
    });

    const logoutButton = query('#logout');
    const logoutForm = query('#logoutForm');
    async function submitLogout() {
        if (!logoutButton || logoutButton.disabled) return;
        logoutButton.disabled = true;
        try {
            const result = await post('api/logout', {});
            location.assign(appUrl(result.redirect));
        } catch (error) {
            reportError(error);
            logoutButton.disabled = false;
        }
    }
    if (logoutButton) {
        logoutButton.addEventListener('click', function (event) {
            event.preventDefault();
            submitLogout();
        });
    }
    if (logoutForm) {
        logoutForm.addEventListener('submit', function (event) {
            event.preventDefault();
            submitLogout();
        });
    }

    initFanpage();
}

/** Giữ nguyên fanpage và cách co khung theo chiều rộng footer. */
function initFanpage() {
    const container = byId('footerFanpageContainer');
    const iframe = byId('footerFanpage');
    if (!container || !iframe) return;
    let previousWidth = 0;
    let timer;

    function resize() {
        const width = Math.min(500, Math.max(180, Math.floor(container.clientWidth)));
        if (width === previousWidth) return;
        previousWidth = width;
        const url = new URL(iframe.dataset.src);
        url.searchParams.set('width', width);
        iframe.src = url.href;
    }

    resize();
    window.addEventListener('resize', () => {
        clearTimeout(timer);
        timer = setTimeout(resize, 200);
    });
}
