const userMenuButton = document.querySelector('#admin-user-menu-button');
const userMenu = document.querySelector('#admin-user-menu');

if (userMenuButton && userMenu) {
    const setUserMenuOpen = (isOpen) => {
        userMenu.classList.toggle('hidden', !isOpen);
        userMenuButton.setAttribute('aria-expanded', String(isOpen));
    };

    userMenuButton.addEventListener('click', () => {
        setUserMenuOpen(userMenu.classList.contains('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
            setUserMenuOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setUserMenuOpen(false);
            userMenuButton.focus();
        }
    });
}

const sidebar = document.querySelector('#admin-sidebar');
const drawerButton = document.querySelector('[data-drawer-toggle="admin-sidebar"]');

if (sidebar && drawerButton) {
    drawerButton.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('-translate-x-full') === false;
        drawerButton.setAttribute('aria-expanded', String(isOpen));
    });
}
