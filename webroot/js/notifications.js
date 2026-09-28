document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-counter]').forEach(input => {
        const counter = document.getElementById(input.dataset.counter);
        const update = () => { counter.textContent = `${Array.from(input.value).length.toLocaleString()} / ${input.maxLength.toLocaleString()} characters`; };
        input.addEventListener('input', update);
        update();
    });
    document.querySelectorAll('[data-notification-send]').forEach(form => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (button) { button.disabled = true; button.textContent = 'Sending…'; }
        });
    });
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
    const search = document.getElementById('notification-search');
    const selectedList = document.getElementById('notification-selected-learners');
    const results = document.getElementById('notification-search-results');
    const status = document.getElementById('notification-search-status');
    const selected = new Set([...selectedList.querySelectorAll('[data-selected-id]')].map(row => row.dataset.selectedId));
    const updateSelection = () => {
        const count = selected.size;
        document.getElementById('notification-selection-count').textContent = `${count} learner${count === 1 ? '' : 's'} selected`;
        results.querySelectorAll('[data-add-id]').forEach(button => {
            button.disabled = selected.has(button.dataset.addId);
            button.textContent = button.disabled ? 'Selected' : 'Add';
        });
    };
    selectedList.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-learner]');
        if (!button) return;
        const row = button.closest('[data-selected-id]');
        selected.delete(row.dataset.selectedId);
        row.remove();
        updateSelection();
        search.focus();
    });
    const addLearner = (learner, label) => {
        if (selected.has(learner.id)) return;
        selected.add(learner.id);
        const row = document.createElement('div');
        row.className = 'notification-learner';
        row.dataset.selectedId = learner.id;
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'learner_ids[]';
        input.value = learner.id;
        input.disabled = audience.value !== 'selected';
        const text = document.createElement('span');
        text.textContent = label;
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'notification-learner-action';
        remove.dataset.removeLearner = '';
        remove.textContent = 'Remove';
        remove.setAttribute('aria-label', `Remove ${label}`);
        row.append(input, text, remove);
        selectedList.append(row);
        updateSelection();
    };
    let timer;
    let request;
    let version = 0;
    search.addEventListener('input', () => {
        clearTimeout(timer);
        request?.abort();
        const currentVersion = ++version;
        const term = search.value.trim();
        results.replaceChildren();
        if (Array.from(term).length < 2) {
            status.textContent = 'Type at least 2 characters to find learners.';
            return;
        }
        status.textContent = 'Searching…';
        timer = setTimeout(async () => {
            request = new AbortController();
            try {
                const url = new URL(search.dataset.searchUrl, window.location.href);
                url.searchParams.set('q', term);
                const response = await fetch(url, {signal: request.signal, headers: {'Accept': 'application/json'}});
                if (!response.ok) throw new Error('Search failed');
                const data = await response.json();
                if (currentVersion !== version) return;
                data.learners.forEach(learner => {
                    const label = `${learner.first_name} ${learner.last_name} (${learner.email})`;
                    const row = document.createElement('div');
                    row.className = 'notification-learner';
                    const text = document.createElement('span');
                    text.textContent = label;
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'notification-learner-action';
                    button.dataset.addId = learner.id;
                    button.setAttribute('aria-label', `Add ${label}`);
                    button.addEventListener('click', () => addLearner(learner, label));
                    row.append(text, button);
                    results.append(row);
                });
                updateSelection();
                status.textContent = data.has_more
                    ? 'Showing the first 20 matches. Type more to narrow your search.'
                    : (data.learners.length
                        ? `${data.learners.length} matching learner${data.learners.length === 1 ? '' : 's'}.`
                        : 'No matching learners.');
            } catch (error) {
                if (error.name !== 'AbortError' && currentVersion === version) {
                    status.textContent = 'Could not search learners. Check your connection and try again.';
                }
            }
        }, 300);
    });
    updateSelection();
});
