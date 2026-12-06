import './toast.js';

document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;

    // 1. Alternador de Tema (Light / Dark Mode) com persistência em localStorage
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');

    const syncThemeIcons = () => {
        const isDark = html.getAttribute('data-theme') === 'dark';

        themeButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            const sunIcon = btn.querySelector('[data-theme-icon-sun]');
            const moonIcon = btn.querySelector('[data-theme-icon-moon]');

            if (sunIcon) {
                sunIcon.classList.toggle('hidden', !isDark);
            }
            if (moonIcon) {
                moonIcon.classList.toggle('hidden', isDark);
            }
        });
    };

    if (themeButtons.length > 0) {
        syncThemeIcons();

        themeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const isDark = html.getAttribute('data-theme') === 'dark';
                const nextTheme = isDark ? 'light' : 'dark';

                if (nextTheme === 'dark') {
                    html.setAttribute('data-theme', 'dark');
                } else {
                    html.removeAttribute('data-theme');
                }

                try {
                    localStorage.setItem('theme', nextTheme);
                } catch (e) {}

                syncThemeIcons();
            });
        });
    }

    // 2. Menu Responsivo Mobile (Hambúrguer + Escape)
    const menuToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {
        const openIcon = menuToggle.querySelector('[data-menu-icon-open]');
        const closeIcon = menuToggle.querySelector('[data-menu-icon-close]');

        const setMenuState = (isOpen) => {
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            mobileMenu.classList.toggle('hidden', !isOpen);

            if (openIcon) {
                openIcon.classList.toggle('hidden', isOpen);
            }
            if (closeIcon) {
                closeIcon.classList.toggle('hidden', !isOpen);
            }
        };

        menuToggle.addEventListener('click', () => {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            setMenuState(!isExpanded);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
                setMenuState(false);
                menuToggle.focus();
            }
        });
    }
});
