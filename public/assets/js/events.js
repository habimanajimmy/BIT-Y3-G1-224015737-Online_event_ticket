document.querySelectorAll('[data-event-card]').forEach((card) => {
    card.addEventListener('mouseenter', () => card.classList.add('lifted'));
    card.addEventListener('mouseleave', () => card.classList.remove('lifted'));
});
