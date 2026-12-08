(function (labels) {
    if (!labels) {
        return;
    }

    const svgNamespace = 'http://www.w3.org/2000/svg';

    // keep the copy control outside the pre so the copied text is just code
    document.querySelectorAll('pre').forEach((pre) => {
        const wrapper = document.createElement('div');
        const button = document.createElement('button');
        const status = document.createElement('span');
        const icon = document.createElementNS(svgNamespace, 'svg');
        const symbol = document.createElementNS(svgNamespace, 'use');

        wrapper.className = 'kpt-code-block';
        button.className = 'kpt-code-copy';
        button.type = 'button';
        button.title = labels.label;
        button.setAttribute('aria-label', labels.label);
        status.className = 'screen-reader-text';
        status.setAttribute('role', 'status');
        icon.setAttribute('viewBox', '0 0 640 640');
        icon.setAttribute('aria-hidden', 'true');
        icon.setAttribute('focusable', 'false');
        symbol.setAttribute('width', '640');
        symbol.setAttribute('height', '640');
        symbol.setAttribute('href', labels.icon);
        icon.append(symbol);
        button.append(icon);

        pre.before(wrapper);
        wrapper.append(pre, button, status);

        button.addEventListener('click', async () => {
            status.textContent = '';

            try {
                await navigator.clipboard.writeText(pre.textContent);
                button.title = labels.copied;
                status.textContent = labels.copied;
            } catch {
                // let the visitor copy the selection if the clipboard API is unavailable
                const selection = window.getSelection();
                if (selection) {
                    const range = document.createRange();
                    range.selectNodeContents(pre);
                    selection.removeAllRanges();
                    selection.addRange(range);
                    status.textContent = labels.fallback;
                }
            }
        });

        wrapper.addEventListener('pointerleave', () => {
            button.title = labels.label;
        });
    });
})(window.kptCode);
