// handle contact form submissions and reCAPTCHA verification
document.querySelectorAll('.kpt-contact form').forEach((form) => {
    const button = form.querySelector('button[type="submit"]');
    const error = form.querySelector('.kpt-contact-error');
    const token = form.elements.namedItem('g-recaptcha-response');
    const originalText = button.textContent;
    let pending = false;

    form.addEventListener('submit', async (event) => {
        // prevent duplicate submissions
        if (pending) {
            event.preventDefault();
            return;
        }

        pending = true;
        button.disabled = true;
        button.textContent = 'Please hold while we send this message...';
        form.setAttribute('aria-busy', 'true');

        // allow normal submission when reCAPTCHA is not configured
        if (!form.dataset.recaptchaKey) {
            return;
        }

        event.preventDefault();
        error.hidden = true;

        try {
            if (!window.grecaptcha) {
                throw new Error('reCAPTCHA not loaded');
            }

            // get a fresh verification token
            await new Promise((resolve) => window.grecaptcha.ready(resolve));
            token.value = await window.grecaptcha.execute(form.dataset.recaptchaKey, { action: 'contact_form' });

            if (!token.value) {
                throw new Error('reCAPTCHA verification failed');
            }

            // submit without re-enabling the button
            HTMLFormElement.prototype.submit.call(form);
        } catch {
            token.value = '';
            pending = false;
            button.disabled = false;
            button.textContent = originalText;
            form.removeAttribute('aria-busy');
            error.hidden = false;
        }
    });

    // restore the form when returning through browser history
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            pending = false;
            button.disabled = false;
            button.textContent = originalText;
            form.removeAttribute('aria-busy');

            if (token) {
                token.value = '';
            }
        }
    });
});