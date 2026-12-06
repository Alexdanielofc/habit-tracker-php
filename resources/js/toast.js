document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('toast');
    if (!toast) {
        return;
    }

    const dismissToast = () => {
        toast.classList.add('opacity-0', 'translate-y-1');
        setTimeout(() => toast.remove(), 200);
    };

    const closeBtn = toast.querySelector('[data-toast-close]');
    if (closeBtn) {
        closeBtn.addEventListener('click', dismissToast);
    }

    setTimeout(dismissToast, 3500);
});
