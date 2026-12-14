// Đường dẫn gốc được khai báo ở thẻ <base> trong index.html.
export const baseUrl = new URL(document.baseURI);
let csrfToken = '';

export function appUrl(path = '') {
    return new URL(path.replace(/^\//, ''), baseUrl).href;
}

export function setSession(token) {
    csrfToken = token;
}

/** Gọi PHP và kiểm tra HTTP + JSON tại một nơi dùng chung. */
export async function request(path, options = {}) {
    const response = await fetch(appUrl(path), {
        ...options,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-CSRF-Token': csrfToken,
            ...options.headers
        }
    });

    let result;
    try {
        result = await response.json();
    } catch {
        throw new Error('Máy chủ chưa trả về dữ liệu hợp lệ. Vui lòng thử lại.');
    }

    if (!response.ok || !result.ok) {
        const error = new Error(result.message || 'Không thể hoàn tất yêu cầu.');
        error.status = response.status;
        error.fields = result.errors || {};
        throw error;
    }
    return result;
}

export function post(path, data) {
    const body = data instanceof FormData ? data : new URLSearchParams(data);
    return request(path, { method: 'POST', body });
}

/** Chỉ nạp các file HTML tĩnh của frontend. */
export async function loadHtml(name) {
    const response = await fetch(appUrl('ui/' + name + '.html'), { cache: 'no-store' });
    if (!response.ok) {
        throw new Error('Không tải được giao diện. Vui lòng tải lại trang.');
    }
    return response.text();
}
