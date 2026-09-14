document.addEventListener('DOMContentLoaded', () => {
    const audience = document.getElementById('notification-audience');
    if (!audience) return;
    const sections = document.querySelectorAll('[data-audience]');
    const updateAudience = () => sections.forEach(section => {
        const active = section.dataset.audience === audience.value;
        section.hidden = !active;
        section.querySelectorAll('input, select').forEach(input => { input.disabled = !active; });
    });
    audience.addEventListener('change', updateAudience);
    updateAudience();
    const rows = [...document.querySelectorAll('[data-learner-label]')];
    const search = document.getElementById('notification-search');
    search.addEventListener('input', () => {
        const term = search.value.trim().toLowerCase();
        rows.forEach(row => { row.hidden = !row.dataset.learnerLabel.includes(term); });
        document.getElementById('notification-no-matches').hidden = rows.some(row => !row.hidden);
    });
    const updateCount = () => {
        const count = rows.filter(row => row.querySelector('input').checked).length;
        document.getElementById('notification-selection-count').textContent = `${count} learner${count === 1 ? '' : 's'} selected`;
    };
    rows.forEach(row => row.querySelector('input').addEventListener('change', updateCount));
    updateCount();
});
