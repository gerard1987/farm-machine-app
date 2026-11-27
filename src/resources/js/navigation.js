/**
 * Responsive main navigation: the mobile menu toggle and the dropdowns.
 * Open states are kept in aria-expanded, which the styles also use (group-aria-expanded).
 */

const DESKTOP_MEDIA_QUERY = '(min-width: 64rem)';

/**
 * @param {HTMLElement} navigation
 */
function initialiseNavigation(navigation) {
    const menuToggle = navigation.querySelector('[data-navigation-toggle]');
    const menuPanel = navigation.querySelector('[data-navigation-panel]');
    const dropdowns = [...navigation.querySelectorAll('[data-nav-dropdown]')];

    /**
     * @param {boolean} isOpen
     */
    function setMenuOpen(isOpen) {
        if (!menuToggle || !menuPanel) {
            return;
        }

        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuPanel.hidden = !isOpen;
    }

    /**
     * @param {HTMLElement} dropdown
     * @returns {HTMLButtonElement|null}
     */
    function dropdownToggle(dropdown) {
        return dropdown.querySelector('[data-nav-dropdown-toggle]');
    }

    /**
     * @param {HTMLElement} dropdown
     * @param {boolean} isOpen
     */
    function setDropdownOpen(dropdown, isOpen) {
        const toggle = dropdownToggle(dropdown);
        const panel = toggle ? document.getElementById(toggle.getAttribute('aria-controls')) : null;

        if (!toggle || !panel) {
            return;
        }

        toggle.setAttribute('aria-expanded', String(isOpen));
        panel.hidden = !isOpen;
    }

    /**
     * @param {HTMLElement} dropdown
     * @returns {boolean}
     */
    function isDropdownOpen(dropdown) {
        return dropdownToggle(dropdown)?.getAttribute('aria-expanded') === 'true';
    }

    menuToggle?.addEventListener('click', () => {
        setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    dropdowns.forEach((dropdown) => {
        dropdownToggle(dropdown)?.addEventListener('click', () => {
            const shouldOpen = !isDropdownOpen(dropdown);

            dropdowns.filter((otherDropdown) => otherDropdown !== dropdown && !menuPanel?.contains(otherDropdown))
                .forEach((otherDropdown) => setDropdownOpen(otherDropdown, false));
            setDropdownOpen(dropdown, shouldOpen);
        });

        if (!menuPanel?.contains(dropdown)) {
            dropdown.addEventListener('focusout', (event) => {
                if (!dropdown.contains(event.relatedTarget)) {
                    setDropdownOpen(dropdown, false);
                }
            });
        }
    });

    document.addEventListener('click', (event) => {
        dropdowns.filter((dropdown) => !menuPanel?.contains(dropdown) && !dropdown.contains(event.target))
            .forEach((dropdown) => setDropdownOpen(dropdown, false));
    });

    navigation.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        const openDropdown = dropdowns.find((dropdown) => isDropdownOpen(dropdown) && dropdown.contains(document.activeElement));

        if (openDropdown) {
            setDropdownOpen(openDropdown, false);
            dropdownToggle(openDropdown)?.focus();

            return;
        }

        if (menuToggle?.getAttribute('aria-expanded') === 'true') {
            setMenuOpen(false);
            menuToggle.focus();
        }
    });

    window.matchMedia(DESKTOP_MEDIA_QUERY).addEventListener('change', (event) => {
        if (event.matches) {
            setMenuOpen(false);
        }
    });
}

document.querySelectorAll('[data-navigation]').forEach(initialiseNavigation);
