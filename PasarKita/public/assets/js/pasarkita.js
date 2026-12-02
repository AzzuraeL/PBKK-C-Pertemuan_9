const navBtn = document.querySelector('[data-pk-menu-toggle]');
const navMenu = document.querySelector('#pk-nav-menu');
if (navBtn && navMenu) {
    navBtn.addEventListener('click', () => {
        const shown = navMenu.classList.toggle('show');
        navBtn.setAttribute('aria-expanded', String(shown));
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && navMenu.classList.contains('show')) {
            navMenu.classList.remove('show');
            navBtn.setAttribute('aria-expanded', 'false');
            navBtn.focus();
        }
    });
}
