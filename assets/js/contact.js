// get a fresh reCAPTCHA token for the form being submitted
document.querySelectorAll('form[data-recaptcha-key]').forEach((form) => {
    const button = form.querySelector('button[type="submit"]');
    const error = form.querySelector('.kpt-contact-error');
    const token = form.elements.namedItem('g-recaptcha-response');
    let verified = false;
    let pending = false;

    form.addEventListener('submit', async (event) => {
        if (verified) {
            return;
        }

        event.preventDefault();
        if (pending) {
            return;
        }

        pending = true;
        button.disabled = true;
        error.hidden = true;

        try {
            if (!window.grecaptcha) {
                throw new Error('reCAPTCHA not loaded');
            }

            await new Promise((resolve) => window.grecaptcha.ready(resolve));
            token.value = await window.grecaptcha.execute(form.dataset.recaptchaKey, { action: 'contact_form' });
            verified = Boolean(token.value);
        } catch {
            error.hidden = false;
        } finally {
            pending = false;
            button.disabled = false;
        }

        if (verified) {
            form.requestSubmit(button);
            verified = false;
        } else {
            error.hidden = false;
        }
    });
});
