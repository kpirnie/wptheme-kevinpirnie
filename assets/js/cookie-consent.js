// keep the consent cookie name and expiry used by existing visitors
(function () {
    const cookieName = 'kp_cookie_consent';
    const notice = document.getElementById('kp-cookie-notice');
    const policy = document.getElementById('kp-cookie-modal');
    const policyLink = document.getElementById('kp-cookie-learn-more');
    const secure = window.location.protocol === 'https:' ? ';Secure' : '';

    // clear cookies available to this page, including parent-domain cookies
    function clearCookies() {
        const parts = window.location.hostname.split('.');
        const domains = [''];

        for (let i = 0; i < parts.length - 1; i++) {
            domains.push(';domain=' + parts.slice(i).join('.'));
        }

        document.cookie.split(';').forEach((pair) => {
            const name = pair.split('=')[0].trim();
            if (name && name !== cookieName) {
                domains.forEach((domain) => {
                    document.cookie = name + '=;Max-Age=0;path=/;SameSite=Lax' + secure + domain;
                });
            }
        });
    }

    function applyConsent(accepted) {
        const state = accepted ? 'granted' : 'denied';
        const days = accepted ? 365 : 182;
        document.cookie = cookieName + '=' + (accepted ? 'accepted' : 'declined') + ';Max-Age=' + (days * 86400) + ';path=/;SameSite=Lax' + secure;

        window.gtag?.('consent', 'update', {
            ad_storage: state,
            ad_user_data: state,
            ad_personalization: state,
            analytics_storage: state,
        });

        if (!accepted) {
            clearCookies();
            window.addEventListener('load', clearCookies, { once: true });

            // let the server clear cookies that JavaScript cannot reach
            fetch(window.location.href, { method: 'HEAD', credentials: 'same-origin', cache: 'no-store' }).catch(() => {});
        }

        if (typeof notice.close === 'function') {
            notice.close();
        } else {
            notice.removeAttribute('open');
        }
    }

    const choice = document.cookie.match(/(?:^|;\s*)kp_cookie_consent=(accepted|declined)(?:;|$)/)?.[1];
    if (choice === 'declined') {
        clearCookies();
        window.addEventListener('load', clearCookies, { once: true });
    }

    if (!notice || choice) {
        return;
    }

    document.getElementById('kp-cookie-accept').addEventListener('click', () => applyConsent(true));
    document.getElementById('kp-cookie-decline').addEventListener('click', () => applyConsent(false));

    if (typeof notice.showModal === 'function') {
        notice.addEventListener('cancel', (event) => event.preventDefault());
        notice.showModal();
    } else {
        notice.setAttribute('open', '');
    }

    // leave the ordinary policy link usable when the dialog is unavailable
    if (policyLink && policy && typeof policy.showModal === 'function') {
        policyLink.addEventListener('click', (event) => {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();
            policy.showModal();
        });

        policy.addEventListener('close', () => policyLink.focus());
    }
})();
