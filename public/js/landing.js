
document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.fade-in');

    elements.forEach(el => {
        requestAnimationFrame(() => {
            el.classList.add('show');
        });
    });
});
