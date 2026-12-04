document.querySelectorAll('.alert').forEach((alert) => {
    setTimeout(() => alert.classList.add('hide'), 5000);
});

function updateEventCountdowns() {
    document.querySelectorAll('[data-event-countdown]').forEach((element) => {
        const target = new Date(element.dataset.eventDate).getTime();
        const distance = target - Date.now();
        const output = element.querySelector('.countdown-time');
        if (!output) return;

        if (distance <= 0) {
            output.textContent = 'Event started';
            element.classList.add('countdown-started');
            return;
        }

        const days = Math.floor(distance / 86400000);
        const hours = Math.floor((distance % 86400000) / 3600000);
        const minutes = Math.floor((distance % 3600000) / 60000);
        const seconds = Math.floor((distance % 60000) / 1000);

        output.textContent = days > 0
            ? `${days}d ${hours}h ${minutes}m ${seconds}s`
            : `${hours}h ${minutes}m ${seconds}s`;
    });
}

updateEventCountdowns();
setInterval(updateEventCountdowns, 1000);
