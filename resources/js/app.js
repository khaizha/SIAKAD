function initDosenSidebar()
{
    const sidebar = document.querySelector('[data-dosen-sidebar]');
    const backdrop = document.querySelector('[data-dosen-sidebar-backdrop]');
    const openButton = document.querySelector('[data-dosen-sidebar-open]');
    const closeButton = document.querySelector('[data-dosen-sidebar-close]');

    if (!sidebar || !backdrop || !openButton) {
        return;
    }

    const setSidebarState = (isOpen) => {
        sidebar.classList.toggle('-translate-x-full', !isOpen);
        backdrop.classList.toggle('hidden', !isOpen);
        openButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };

    openButton.addEventListener('click', () => setSidebarState(true));
    closeButton?.addEventListener('click', () => setSidebarState(false));
    backdrop.addEventListener('click', () => setSidebarState(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setSidebarState(false);
        }
    });
}

document.addEventListener('DOMContentLoaded', initDosenSidebar);
