{
    // open the print view in a dialog when the browser supports it
    const resumeLink = document.querySelector('[data-resume-preview]');
    const resumeDialog = document.querySelector('.kpt-resume-dialog');

    if (resumeLink && resumeDialog && typeof resumeDialog.showModal === 'function') {
        const frame = resumeDialog.querySelector('iframe');
        const printButton = resumeDialog.querySelector('[data-resume-print]');

        resumeLink.addEventListener('click', (event) => {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();

            if (!frame.hasAttribute('src')) {
                frame.src = resumeLink.href;
            }

            resumeDialog.showModal();
        });

        // enable printing once the standalone document is available
        frame.addEventListener('load', () => {
            printButton.disabled = !frame.contentDocument?.body?.classList.contains('kpt-resume-print');
        });

        printButton.addEventListener('click', () => {
            frame.contentWindow.focus();
            frame.contentWindow.print();
        });

        resumeDialog.addEventListener('close', () => {
            resumeLink.focus();
        });
    }
}
