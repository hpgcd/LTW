import { appUrl, post } from '../../assets/js/api.js';
import { byId, query, showError } from '../../assets/js/dom.js';

export function initLogin() {
    const form = byId('loginForm');
    byId('username').focus();

    async function submitLogin() {
        if (!form.reportValidity()) return;
        const button = query('#login');
        if (!button || button.disabled) return;
        button.disabled = true;
        showError('loginError');
        try {
            const result = await post('api/login', new FormData(form));
            location.assign(appUrl(result.redirect));
        } catch (error) {
            showError('loginError', error.message);
            button.disabled = false;
        }
    }

    const loginButton = query('#login');
    if (loginButton) {
        loginButton.addEventListener('click', function (event) {
            event.preventDefault();
            submitLogin();
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        submitLogin();
    });
}
