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

    // 4. Auto-envio delegado para checkboxes de hábitos (Hoje e Calendário)
    document.addEventListener('change', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLInputElement) || !target.hasAttribute('data-auto-submit')) {
            return;
        }

        const form = target.form;
        if (!form || form.getAttribute('data-submitting') === 'true') {
            return;
        }

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    });

    // 5. Modal nativo <dialog> de confirmação de exclusão de hábito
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

    // 6. Modal nativo <dialog> de exclusão de conta (LGPD Art. 18)
    const accountDialog = document.getElementById('confirm-delete-account-dialog');
    const accountOpenBtn = document.querySelector('[data-open-delete-account]');

    if (accountDialog && accountOpenBtn) {
        const accountCancelBtn = accountDialog.querySelector('[data-account-dialog-cancel]');

        accountOpenBtn.addEventListener('click', () => {
            if (typeof accountDialog.showModal === 'function') {
                accountDialog.showModal();
            }
        });

        if (accountCancelBtn) {
            accountCancelBtn.addEventListener('click', () => {
                accountDialog.close();
                accountOpenBtn.focus();
            });
        }

        accountDialog.addEventListener('click', (event) => {
            if (event.target === accountDialog) {
                accountDialog.close();
                accountOpenBtn.focus();
            }
        });

        if (accountDialog.hasAttribute('data-open-on-load') && typeof accountDialog.showModal === 'function') {
            accountDialog.showModal();
        }
    }

    // 7. Proteção global contra clique duplo (double-submit) em formulários não-GET
    const SPINNER_SVG = '<svg class="size-4 animate-spin inline-block mr-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.219-8.56" /></svg>';

    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) {
            return;
        }

        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET') {
            return;
        }

        if (form.getAttribute('data-submitting') === 'true') {
            event.preventDefault();
            return;
        }

        form.setAttribute('data-submitting', 'true');
        form.setAttribute('aria-busy', 'true');

        const checkboxes = form.querySelectorAll('input[type="checkbox"][data-auto-submit]');
        checkboxes.forEach((cb) => {
            cb.classList.add('pointer-events-none', 'opacity-70');
        });

        const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
        setTimeout(() => {
            buttons.forEach((btn) => {
                if (btn.disabled) {
                    return;
                }
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
                if (btn.tagName === 'BUTTON') {
                    if (!btn.hasAttribute('data-original-html')) {
                        btn.setAttribute('data-original-html', btn.innerHTML);
                    }
                    const loadingText = btn.getAttribute('data-loading-text') || 'Aguarde...';
                    btn.innerHTML = `${SPINNER_SVG}<span>${loadingText}</span>`;
                }
            });
        }, 0);
    });

    // Restaura botões se o usuário voltar pelo cache de histórico (bfcache)
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        document.querySelectorAll('form[data-submitting]').forEach((form) => {
            form.removeAttribute('data-submitting');
            form.removeAttribute('aria-busy');
            form.querySelectorAll('input[type="checkbox"][data-auto-submit]').forEach((cb) => {
                cb.classList.remove('pointer-events-none', 'opacity-70');
            });
            form.querySelectorAll('button[disabled], input[type="submit"][disabled]').forEach((btn) => {
                btn.disabled = false;
                btn.removeAttribute('aria-busy');
                if (btn.hasAttribute('data-original-html')) {
                    btn.innerHTML = btn.getAttribute('data-original-html');
                    btn.removeAttribute('data-original-html');
                }
            });
        });
    });
});
