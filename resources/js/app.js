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

    // 3. Sugestão automática de cor ao trocar a Categoria na criação de hábito
    const categorySelect = document.querySelector('[data-habit-category-select]');
    const colorRadios = document.querySelectorAll('[data-habit-color-radio]');

    if (categorySelect && colorRadios.length > 0) {
        let colorManuallyChosen = false;

        colorRadios.forEach((radio) => {
            radio.addEventListener('change', () => {
                colorManuallyChosen = true;
            });
        });

        categorySelect.addEventListener('change', () => {
            if (colorManuallyChosen) {
                return;
            }

            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            const defaultColor = selectedOption?.getAttribute('data-default-color');

            if (!defaultColor) {
                return;
            }

            colorRadios.forEach((radio) => {
                radio.checked = radio.value === defaultColor;
            });
        });
    }

    // 4. Modal nativo <dialog> de confirmação de exclusão de hábito
    const deleteDialog = document.getElementById('confirm-delete-dialog');
    const deleteForm = document.getElementById('confirm-delete-form');
    const deleteHabitName = document.getElementById('confirm-delete-habit-name');
    const deleteTriggers = document.querySelectorAll('[data-delete-habit]');

    if (deleteDialog && deleteForm && deleteHabitName && deleteTriggers.length > 0) {
        const cancelBtn = deleteDialog.querySelector('[data-dialog-cancel]');
        let lastTrigger = null;

        deleteTriggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const habitName = trigger.getAttribute('data-habit-name') || '';
                const deleteUrl = trigger.getAttribute('data-delete-url') || '';

                lastTrigger = trigger;
                deleteHabitName.textContent = `"${habitName}"`;
                deleteForm.setAttribute('action', deleteUrl);

                if (typeof deleteDialog.showModal === 'function') {
                    deleteDialog.showModal();
                    if (cancelBtn) {
                        cancelBtn.focus();
                    }
                }
            });
        });

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                deleteDialog.close();
            });
        }

        // Fecha ao clicar fora do card (no backdrop do <dialog>)
        deleteDialog.addEventListener('click', (event) => {
            if (event.target === deleteDialog) {
                deleteDialog.close();
            }
        });

        deleteDialog.addEventListener('close', () => {
            if (lastTrigger) {
                lastTrigger.focus();
            }
        });
    }
});
