document.addEventListener('DOMContentLoaded', () => {
    const list = document.querySelector('.my-courses-list');
    const grid = list?.querySelector('.dashboard-course-grid');
    if (!grid) return;

    const cards = [...grid.querySelectorAll('.dashboard-course-card')];
    if (!cards.length) return;

    // Show two complete rows at the current responsive column count.
    const updateHeight = () => {
        const styles = getComputedStyle(grid);
        const columns = Math.max(1, styles.gridTemplateColumns.trim().split(/\s+/).length);
        const visibleCards = cards.slice(0, columns * 2);
        const bottom = Math.max(...visibleCards.map(card => card.offsetTop + card.offsetHeight));
        const height = `${Math.ceil(bottom + parseFloat(styles.paddingBottom))}px`;
        if (list.style.getPropertyValue('--my-courses-list-height') !== height) {
            list.style.setProperty('--my-courses-list-height', height);
        }
    };

    updateHeight();
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(updateHeight);
        observer.observe(grid);
        cards.slice(0, 6).forEach(card => observer.observe(card));
    } else {
        window.addEventListener('resize', updateHeight);
    }
    document.fonts?.ready.then(updateHeight);
});
