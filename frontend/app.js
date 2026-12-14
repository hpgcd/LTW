/**
 * Điểm bắt đầu của frontend.
 * 1. Lấy dữ liệu JSON từ PHP.
 * 2. Ghép layout và nội dung HTML.
 * 3. Khởi tạo JavaScript của đúng trang đang mở.
 */
import { baseUrl, appUrl, request, setSession, loadHtml } from './assets/js/api.js';
import { mountIcons } from './assets/js/icons.js';
import { byId, query, bindText } from './assets/js/dom.js';
import { initCommon } from './assets/js/common.js';
import { initLookup } from './pages/public/lookup.js';
import { initLogin } from './pages/public/login.js';
import { initDashboard } from './pages/admin/dashboard.js';
import { initDetail } from './pages/public/detail.js';
import { initReports } from './pages/admin/reports.js';

async function start() {
    const path = decodeURIComponent(location.pathname.slice(baseUrl.pathname.length)).replace(
        /^\/+|\/+$/g,
        ''
    );
    const params = new URLSearchParams(location.search);
    params.set('path', path);
    const context = await request('api/page?' + params);
    const { page, data } = context;
    setSession(context.csrf);

    if (page.name === 'login' && context.logged_in) {
        location.replace(appUrl('admin'));
        return;
    }

    // Các tệp HTML là tĩnh; dữ liệu động sẽ được gán bằng JavaScript.
    let pageFile = 'pages/public/' + page.name;
    if (page.admin) {
        pageFile = 'pages/admin/' + page.name;
        if (page.name === 'listing') pageFile = 'pages/admin/' + page.resource + '/list';
        if (page.name === 'form') pageFile = 'pages/admin/' + page.resource + '/form';
        if (page.name === 'detail') pageFile = 'pages/admin/violations/detail';
    }
    const names = [
        page.admin ? 'layouts/admin' : 'layouts/public',
        pageFile,
        'components/image-modal',
        'components/tables',
        'components/evidence',
        'components/report-row',
        ...['violations', 'vehicles', 'types', 'evidence', 'users'].map((resource) => 'pages/admin/' + resource + '/row')
    ];
    const [layout, content, ...partials] = await Promise.all(names.map(loadHtml));
    const app = byId('app');
    app.innerHTML = layout;
    byId('pageContent').innerHTML = content;
    const templates = document.createElement('div');
    templates.hidden = true;
    templates.id = 'sharedTemplates';
    templates.innerHTML = partials.slice(1).join('\n');
    app.append(templates);
    app.insertAdjacentHTML('beforeend', partials[0]);

    const filterSlots = Array.from(app.querySelectorAll('[data-partial="filters"]'));
    if (filterSlots.length) {
        const filters = await loadHtml('components/filters');
        filterSlots.forEach((slot) => {
            slot.outerHTML = filters;
        });
    }
    document.body.className = page.admin ? 'admin-body' : 'public-body';
    document.title = page.title + (page.admin ? ' · Quản trị giao thông' : ' · Tra Cứu Giao Thông');
    app.querySelectorAll('[data-year]').forEach((element) => {
        element.textContent = context.year;
    });
    app.querySelectorAll('[data-nav]').forEach((element) => {
        element.classList.toggle('active', element.dataset.nav === page.active);
    });
    if (page.admin) {
        bindText(byId('sidebar').parentElement, {
            title: page.title,
            today: context.today,
            fullName: context.user.full_name,
            initial: Array.from(context.user.full_name)[0]
        });
    }

    switch (page.name) {
        case 'lookup':
            initLookup(data);
            break;
        case 'login':
            initLogin();
            break;
        case 'dashboard':
            initDashboard(data);
            break;
        case 'listing':
        case 'form': {
            const filename = page.name === 'listing' ? 'list' : 'form';
            const module = await import('./pages/admin/' + page.resource + '/' + filename + '.js');
            module.initPage(page, data);
            break;
        }
        case 'detail':
            if (page.admin) {
                const module = await import('./pages/admin/violations/detail.js');
                module.initDetail(page, data);
            } else {
                initDetail(page, data);
            }
            break;
        case 'reports':
            initReports(page, data);
            break;
    }

    mountIcons(app);
    if (context.notice) showNotice(context.notice);
    initCommon();
    app.setAttribute('aria-busy', 'false');
    app.dataset.ready = 'true';
}

function showNotice(notice) {
    const alert = document.createElement('div');
    const type = ['success', 'danger', 'warning'].includes(notice.type) ? notice.type : 'success';
    alert.className = 'alert alert-' + type + ' alert-dismissible fade show';
    alert.setAttribute('role', 'alert');
    alert.append(document.createTextNode(notice.message));
    const close = document.createElement('button');
    close.id = 'close-notice';
    close.type = 'button';
    close.className = 'btn-close';
    close.addEventListener('click', function () {
        bootstrap.Alert.getOrCreateInstance(alert).close();
    });
    close.setAttribute('aria-label', 'Đóng');
    alert.append(close);
    byId('pageContent').prepend(alert);
}

async function showPageError(error) {
    if (error.status === 401) {
        location.replace(appUrl('admin/login'));
        return;
    }
    document.body.className = 'public-body';
    document.title = 'Thông báo · Tra Cứu Giao Thông';
    const app = byId('app');
    try {
        const [layout, content] = await Promise.all([loadHtml('layouts/public'), loadHtml('pages/public/error')]);
        app.innerHTML = layout;
        byId('pageContent').innerHTML = content;
        bindText(byId('pageContent'), { message: error.message });
        app.querySelectorAll('[data-year]').forEach((element) => {
            element.textContent = new Date().getFullYear();
        });
        const retryButton = query('#retry-page');
        if (retryButton) {
            retryButton.addEventListener('click', function () {
                location.reload();
            });
        }
        mountIcons(app);
        initCommon();
    } catch {
        app.className = 'container py-5';
        app.textContent = error.message;
    }
    app.setAttribute('aria-busy', 'false');
}

start().catch(showPageError);
