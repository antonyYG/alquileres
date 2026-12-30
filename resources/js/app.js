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

document.addEventListener('click', (event) => {
    const openModalButton = event.target.closest('[data-modal-open]');

    if (openModalButton) {
        const modal = document.getElementById(openModalButton.dataset.modalOpen);

        if (modal instanceof HTMLDialogElement) {
            modal.showModal();
            modal.querySelector('input, button')?.focus();
        }

        return;
    }

    const closeModalButton = event.target.closest('[data-modal-close]');

    if (closeModalButton) {
        closeModalButton.closest('dialog')?.close();
    }

    const dismissButton = event.target.closest('[data-admin-alert-dismiss]');

    if (dismissButton) {
        dismissButton.closest('[role="alert"]')?.remove();
    }
});

document.querySelectorAll('dialog').forEach((modal) => {
    modal.addEventListener('click', (event) => {
        if (event.target === modal) modal.close();
    });
});

document.querySelectorAll('[data-admin-alert]').forEach((alert) => {
    const duration = Number.parseInt(alert.dataset.duration, 10) || 5000;
    window.setTimeout(() => alert.remove(), duration);
});

const buildingForm = document.querySelector('#building-create-form');

document.querySelectorAll('form[data-loading-form]').forEach((form) => {
    const submitButton = form.querySelector('[data-loading-submit]');

    form.addEventListener('submit', () => {
        if (!submitButton || submitButton.disabled) return;

        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
    });
});

const commercialSpaceForm = document.querySelector('#create-commercial-space form');

const spaceExplorer = document.querySelector('[data-space-explorer]');

if (spaceExplorer) {
    const filters = { type: 'ALL', status: 'ALL' };
    const filterButtons = spaceExplorer.querySelectorAll('[data-space-filter]');
    const spaceCards = document.querySelectorAll('[data-space-card]');

    const updateSpaceFilters = () => {
        spaceCards.forEach((card) => {
            const matchesType = filters.type === 'ALL' || card.dataset.spaceType === filters.type;
            const matchesStatus = filters.status === 'ALL' || card.dataset.spaceStatus === filters.status;
            const isMatch = matchesType && matchesStatus;

            card.classList.toggle('opacity-30', !isMatch);
            card.classList.toggle('grayscale', !isMatch);
        });

        filterButtons.forEach((button) => {
            const isActive = filters[button.dataset.spaceFilter] === button.dataset.filterValue;

            button.setAttribute('aria-pressed', String(isActive));
            button.classList.toggle('ring-2', isActive);
            button.classList.toggle('ring-offset-1', isActive);
            button.classList.toggle('ring-slate-300', isActive);
        });
    };

    spaceExplorer.addEventListener('click', (event) => {
        const button = event.target.closest('[data-space-filter]');

        if (!button) return;

        filters[button.dataset.spaceFilter] = button.dataset.filterValue;
        updateSpaceFilters();
    });

    updateSpaceFilters();
}

if (commercialSpaceForm) {
    const widthInput = commercialSpaceForm.querySelector('[data-cs-width]');
    const lengthInput = commercialSpaceForm.querySelector('[data-cs-length]');
    const areaInput = commercialSpaceForm.querySelector('[data-cs-area]');

    const updateCommercialSpaceArea = () => {
        const width = Number.parseFloat(widthInput.value);
        const length = Number.parseFloat(lengthInput.value);

        if (Number.isFinite(width) && Number.isFinite(length)) {
            areaInput.value = (width * length).toFixed(2);
        } else {
            areaInput.value = '';
        }
    };

    widthInput.addEventListener('input', updateCommercialSpaceArea);
    lengthInput.addEventListener('input', updateCommercialSpaceArea);
}

if (buildingForm) {
    const nameInput = buildingForm.querySelector('[data-building-name]');
    const floorsInput = buildingForm.querySelector('[data-building-floors]');
    const facade = buildingForm.querySelector('[data-building-facade]');
    const extraFloors = buildingForm.querySelector('[data-building-extra]');
    const floorLabel = buildingForm.querySelector('[data-building-floor-label]');
    const measure = buildingForm.querySelector('[data-building-measure]');
    const previewName = buildingForm.querySelector('[data-building-preview-name]');
    const previewFloors = buildingForm.querySelector('[data-building-preview-floors]');
    const renderBuilding = () => {
        const floors = Math.max(1, Number.parseInt(floorsInput.value, 10) || 1);
        const visibleFloors = Math.min(floors, 8);
        const hiddenFloors = floors - visibleFloors;

        facade.replaceChildren();

        for (let floor = visibleFloors; floor >= 1; floor -= 1) {
            const row = document.createElement('div');
            row.className = floor === 1
                ? 'flex h-5 items-end justify-between gap-2 bg-slate-100 px-2'
                : 'flex h-5 items-center justify-center gap-2 border-b border-slate-200 px-2';

            for (let windowIndex = 0; windowIndex < 4; windowIndex += 1) {
                if (floor === 1 && windowIndex === 2) {
                    const door = document.createElement('span');
                    door.className = 'h-3.5 w-4 shrink-0 rounded-t border-x border-t border-slate-700 bg-slate-800';
                    row.append(door);
                } else {
                    const window = document.createElement('span');
                    const isLit = ((floor + windowIndex) % 3) === 0;
                    window.className = `h-2 flex-1 rounded-[1px] ${isLit ? 'bg-slate-700' : 'bg-slate-200'}`;
                    row.append(window);
                }
            }

            facade.append(row);
        }

        extraFloors.textContent = hiddenFloors > 0 ? `+${hiddenFloors} niveles` : '';
        extraFloors.classList.toggle('hidden', hiddenFloors < 1);
        floorLabel.textContent = `${floors}P`;
        measure.style.height = `${visibleFloors * 20 + 8}px`;
        previewName.textContent = nameInput.value.trim() || 'Nombre del edificio';
        previewFloors.textContent = `${floors} ${floors === 1 ? 'piso' : 'pisos'}`;
    };

    nameInput.addEventListener('input', renderBuilding);
    floorsInput.addEventListener('input', renderBuilding);
    renderBuilding();
}
