document.addEventListener('DOMContentLoaded', () => {
    const list = document.querySelector('.notification-inbox-list');
    if (!list) return;

    const items = [...list.querySelectorAll('.notification-list-item')].slice(0, 3);
    if (!items.length) return;

    // Fit three complete notifications, including wrapped text and mobile actions.
    const updateHeight = () => {
        const first = items[0].getBoundingClientRect();
        const last = items[items.length - 1].getBoundingClientRect();
        const height = Math.ceil(last.bottom - first.top);
        if (height > 0) list.style.setProperty('--notification-inbox-height', `${height}px`);
    };

    updateHeight();
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(updateHeight);
        items.forEach(item => observer.observe(item));
    } else {
        window.addEventListener('resize', updateHeight);
    }
    document.fonts?.ready.then(updateHeight);
});
