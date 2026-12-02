const toggle = document.querySelector('[data-nav-toggle]');
const closeBtn = document.querySelector('[data-nav-close]');

if (toggle) {
    toggle.addEventListener('click', () => {
        const open = document.body.classList.toggle('nav-open');
        toggle.setAttribute('aria-expanded', String(open));
    });
}
if (closeBtn) {
    closeBtn.addEventListener('click', () => {
        document.body.classList.remove('nav-open');
        toggle?.setAttribute('aria-expanded', 'false');
    });
}
