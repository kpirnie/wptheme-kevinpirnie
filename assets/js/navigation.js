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
            menuToggle.setAttribute('aria-expanded', String(navigation.hidden));
            resizeMenu();
        });

        desktop.addEventListener('change', resizeMenu);
        resizeMenu();

        // give each submenu its own control while keeping parent links clickable
        const submenus = navigation.querySelectorAll('li > .sub-menu, li > .children');
        submenus.forEach((submenu, index) => {
            const button = document.createElement('button');

            submenu.id ||= 'kpt-submenu-' + (index + 1);
            submenu.classList.add('kpt-submenu');
            submenu.hidden = true;
            button.type = 'button';
            button.className = 'submenu-toggle';
            button.setAttribute('aria-controls', submenu.id);
            button.setAttribute('aria-expanded', 'false');
            const parentLabel = submenu.previousElementSibling?.textContent.trim();
            button.setAttribute('aria-label', [navigation.dataset.submenuLabel, parentLabel].filter(Boolean).join(': '));
            submenu.before(button);

            const toggleSubmenu = (open) => {
                button.setAttribute('aria-expanded', String(open));
                submenu.hidden = !open;
            };

            button.addEventListener('click', () => toggleSubmenu(submenu.hidden));

            // close the branch once focus leaves it or Escape is pressed
            const item = submenu.parentElement;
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

        navigation.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !desktop.matches && !event.defaultPrevented) {
                menuToggle.setAttribute('aria-expanded', 'false');
                resizeMenu();
            }
        });
    }
}

{
    // show the button once the visitor has scrolled past the top
    const topButton = document.querySelector('#scroll-to-top');
    const header = document.querySelector('#site-top');

    if (topButton && header) {
        const updateButton = () => {
            topButton.hidden = window.scrollY <= 300;
        };

        window.addEventListener('scroll', updateButton, { passive: true });
        window.addEventListener('pageshow', updateButton);
        updateButton();

        topButton.addEventListener('click', () => {
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            header.focus({ preventScroll: true });
            window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
        });
    }
}
