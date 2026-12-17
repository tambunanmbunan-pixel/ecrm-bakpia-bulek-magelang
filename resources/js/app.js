import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.querySelectorAll('[data-qris-timer]').forEach((timer) => {
    let seconds = 300;
    const render = () => {
        timer.textContent = `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`;
        if (seconds > 0) seconds -= 1;
    };
    render();
    window.setInterval(render, 1000);
});
