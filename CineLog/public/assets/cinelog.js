const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

if (sidebarToggle) {
    const desktop = window.matchMedia('(min-width: 992px)');
    const syncSidebar = () => {
        const toggled = document.body.classList.contains('sb-sidenav-toggled');
        const visible = desktop.matches ? !toggled : toggled;
        sidebarToggle.setAttribute('aria-expanded', String(visible));
        document.querySelector('#layoutSidenav_nav').inert = !visible;
    };

    syncSidebar();
    desktop.addEventListener('change', syncSidebar);
    sidebarToggle.addEventListener('click', () => requestAnimationFrame(syncSidebar));
}
