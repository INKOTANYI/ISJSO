import '../css/app.css';

// Scroll animation for stat cards
window.addEventListener('scroll', () => {
    document.querySelectorAll('.stat-card').forEach(card => {
        if (card.getBoundingClientRect().top < window.innerHeight - 100) {
            card.classList.add('visible');
        }
    });
});