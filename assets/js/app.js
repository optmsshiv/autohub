(() => {
    'use strict';

    const form = document.querySelector('#login-form');
    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const values = new FormData(form);
            const error = document.querySelector('#login-error');
            error.textContent = '';
            try {
                await window.api.post('auth', {
                    email: values.get('email'),
                    password: values.get('password')
                });
                window.location.assign('dashboard.php');
            } catch (reason) {
                error.textContent = reason.message;
            }
        });
    }

    document.querySelector('[data-logout]')?.addEventListener('click', async () => {
        try {
            await window.api.post('auth', { action: 'logout' });
            window.location.assign('login.php');
        } catch (reason) {
            showToast(reason.message);
        }
    });

    window.showToast = (message) => {
        const toast = document.querySelector('#toast');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('visible');
        window.setTimeout(() => toast.classList.remove('visible'), 3000);
    };

    window.formatMoney = (value, currency = 'USD') => new Intl.NumberFormat(undefined, {
        style: 'currency',
        currency
    }).format(Number(value));

    window.confirmAction = (message) => window.confirm(message);
})();
