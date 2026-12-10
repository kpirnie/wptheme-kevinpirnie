// Restore the deferred theme stylesheet without inline event handlers.
document.querySelectorAll('link[data-kpt-deferred]').forEach((stylesheet) => {
    const applyStyles = () => {
        stylesheet.media = 'all';
        stylesheet.removeAttribute('data-kpt-deferred');
    };

    if (stylesheet.sheet) {
        applyStyles();
    } else {
        stylesheet.addEventListener('load', applyStyles, { once: true });
    }
});

{
    // get the menu and its mobile control
    const navigation = document.querySelector('#primary-navigation');
    const menuToggle = document.querySelector('.menu-toggle');

    if (navigation && menuToggle) {
        const desktop = window.matchMedia('(min-width: 64rem)');

        // keep the navigation visible at desktop widths
        const resizeMenu = () => {
            menuToggle.hidden = desktop.matches;
            navigation.hidden = !desktop.matches && menuToggle.getAttribute('aria-expanded') === 'false';

            if (navigation.hidden && navigation.contains(document.activeElement)) {
                menuToggle.focus();
            }
        };

        menuToggle.addEventListener('click', () => {
            const opening = navigation.hidden;
            const toggleTop = menuToggle.getBoundingClientRect().top;
            menuToggle.setAttribute('aria-expanded', String(opening));
            resizeMenu();

            // keep the toggle in view when the open header returns to the page flow
            if (opening && !desktop.matches) {
                window.scrollBy(0, Math.min(0, menuToggle.getBoundingClientRect().top - toggleTop));
            }
        });

        desktop.addEventListener('change', resizeMenu);
        resizeMenu();

        // turn parent items into submenu buttons and leave child links alone
        const submenus = navigation.querySelectorAll('li > .sub-menu, li > .children');
        submenus.forEach((submenu, index) => {
            const item = submenu.parentElement;
            const parentLink = item.querySelector(':scope > a');
            const button = document.createElement('button');

            submenu.id ||= 'kpt-submenu-' + (index + 1);
            submenu.classList.add('kpt-submenu');
            submenu.hidden = true;
            button.type = 'button';
            button.className = 'submenu-toggle';
            button.setAttribute('aria-controls', submenu.id);
            button.setAttribute('aria-expanded', 'false');

            if (parentLink) {
                button.classList.add(...parentLink.classList);
                button.append(...parentLink.childNodes);
                if (parentLink.title) {
                    button.title = parentLink.title;
                }
                parentLink.replaceWith(button);
            } else {
                button.textContent = navigation.dataset.submenuLabel;
                submenu.before(button);
            }

            const toggleSubmenu = (open) => {
                button.setAttribute('aria-expanded', String(open));
                submenu.hidden = !open;
            };

            button.addEventListener('click', () => toggleSubmenu(submenu.hidden));

            // close the branch once focus leaves it or Escape is pressed
            item.addEventListener('focusout', (event) => {
                if (event.relatedTarget && !item.contains(event.relatedTarget)) {
                    toggleSubmenu(false);
                }
            });
            item.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !submenu.hidden) {
                    event.stopPropagation();
                    toggleSubmenu(false);
                    button.focus();
                }
            });
        });

        // close the mobile panel before following a same-page link
        navigation.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');

            if (!desktop.matches && link?.hash && link.origin === location.origin && link.pathname === location.pathname && link.search === location.search) {
                menuToggle.setAttribute('aria-expanded', 'false');
                resizeMenu();
            }
        });

        navigation.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !desktop.matches && !event.defaultPrevented) {
                menuToggle.setAttribute('aria-expanded', 'false');
                resizeMenu();
            }
        });
    }
}

document.querySelectorAll('.portfolio-project-hero').forEach((hero) => {
    const link = hero.querySelector('.portfolio-project-screenshot-link');
    const dialog = hero.querySelector('.portfolio-project-screenshot-dialog');

    if (typeof dialog?.showModal !== 'function') {
        return;
    }

    const image = dialog.querySelector('img');
    link.setAttribute('aria-haspopup', 'dialog');
    link.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();
        if (!image.hasAttribute('src')) {
            image.src = link.href;
        }
        dialog.showModal();
    });
});

document.querySelectorAll('[data-sidebar-disclosure]').forEach((section) => {
    const desktop = window.matchMedia('(min-width: 64rem)');
    const heading = section.querySelector('h2');
    const list = section.querySelector('.article-index-list');
    const title = heading.firstChild;
    const toggle = document.createElement('button');
    let expanded = false;

    toggle.type = 'button';
    toggle.className = 'sidebar-disclosure-toggle';
    toggle.setAttribute('aria-controls', list.id);

    const updateDisclosure = () => {
        if (desktop.matches) {
            heading.append(title);
            toggle.remove();
            list.hidden = false;
            return;
        }

        if (toggle.parentElement !== heading) {
            toggle.append(title);
            heading.append(toggle);
        }
        toggle.setAttribute('aria-expanded', String(expanded));
        list.hidden = !expanded;
    };

    toggle.addEventListener('click', () => {
        expanded = !expanded;
        updateDisclosure();
    });
    desktop.addEventListener('change', updateDisclosure);
    updateDisclosure();
});

{
    const header = document.querySelector('#site-top');
    const topButton = document.querySelector('#scroll-to-top');
    const sidebars = document.querySelectorAll('.article-sidebar');

    if (header) {
        // update the scroll-to-top control independently of the sticky header
        const updateScrollControls = () => {
            const offset = window.scrollY;

            if (topButton) {
                topButton.hidden = offset <= 300;
            }
        };

        // measure the header and natural sidebar heights for their sticky offsets
        const updateStickySizes = () => {
            const stickyHeight = getComputedStyle(header).position === 'sticky' ? header.offsetHeight : 0;
            document.documentElement.style.setProperty('--kp-header-height', stickyHeight + 'px');
            sidebars.forEach((sidebar) => {
                sidebar.style.setProperty('--kp-sidebar-height', sidebar.offsetHeight + 'px');
            });
        };

        window.addEventListener('scroll', updateScrollControls, { passive: true });
        window.addEventListener('pageshow', updateScrollControls);
        if (typeof ResizeObserver === 'function') {
            const observer = new ResizeObserver(updateStickySizes);
            observer.observe(header);
            sidebars.forEach((sidebar) => observer.observe(sidebar));
        }
        updateScrollControls();
        updateStickySizes();

        topButton?.addEventListener('click', () => {
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            header.focus({ preventScroll: true });
            window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
        });
    }
}
