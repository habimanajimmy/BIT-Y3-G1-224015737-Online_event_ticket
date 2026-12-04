document.addEventListener('submit', function (event) {
    const form = event.target;
    const required = form.querySelectorAll('[required]');
    for (const field of required) {
        if (!field.value.trim()) {
            event.preventDefault();
            field.focus();
            field.classList.add('is-invalid');
            return;
        }
        field.classList.remove('is-invalid');
    }
});
