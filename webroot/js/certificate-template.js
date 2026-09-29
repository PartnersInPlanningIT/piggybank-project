document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-template-field]').forEach(input => {
        input.addEventListener('input', () => {
            const target = document.querySelector(`[data-certificate-field="${input.dataset.templateField}"]`);
            if (target) target.textContent = input.value;
        });
    });
});
