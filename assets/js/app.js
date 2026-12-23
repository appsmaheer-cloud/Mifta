(() => {
    const sidebar = document.querySelector('#app-sidebar');
    const toggle = document.querySelector('[data-nav-toggle]');
    const scrim = document.querySelector('[data-nav-close]');

    function setNavigation(open) {
        if (!sidebar || !toggle || !scrim) return;
        sidebar.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        scrim.hidden = !open;
        document.body.style.overflow = open ? 'hidden' : '';
    }

    toggle?.addEventListener('click', () => {
        setNavigation(!sidebar.classList.contains('is-open'));
    });
    scrim?.addEventListener('click', () => setNavigation(false));
    window.addEventListener('keydown', event => {
        if (event.key === 'Escape') setNavigation(false);
    });

    const checkpoints = [...document.querySelectorAll('[data-checkpoint]')];
    const completeButton = document.querySelector('[data-complete-lesson]');
    if (checkpoints.length && completeButton) {
        const updateCheckStatus = () => {
            const allChecked = checkpoints.every(item => item.checked);
            if (allChecked) {
                completeButton.classList.remove('is-disabled');
                completeButton.removeAttribute('aria-disabled');
                if (completeButton.dataset.originalText) {
                    completeButton.textContent = completeButton.dataset.originalText;
                }
            } else {
                if (!completeButton.dataset.originalText) {
                    completeButton.dataset.originalText = completeButton.textContent;
                }
                completeButton.classList.add('is-disabled');
                completeButton.setAttribute('aria-disabled', 'true');
                completeButton.textContent = 'Selesaikan checklist';
            }
        };

        checkpoints.forEach(checkpoint => {
            checkpoint.addEventListener('change', updateCheckStatus);
        });

        // Initialize state based on initial checkboxes
        const isInitiallyReady = checkpoints.every(item => item.checked);
        if (!isInitiallyReady) {
            completeButton.dataset.originalText = completeButton.textContent;
            completeButton.classList.add('is-disabled');
            completeButton.setAttribute('aria-disabled', 'true');
            completeButton.textContent = 'Selesaikan checklist';
        }
    }

    // Theme Switcher (Putih Cerah vs Clean Ergonomic Dark)
    function getStoredTheme() {
        return localStorage.getItem('lensa_theme') || 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        try {
            localStorage.setItem('lensa_theme', theme);
        } catch (e) {}

        const metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', theme === 'dark' ? '#0b0f19' : '#0284c7');
        }
    }

    const themeToggles = document.querySelectorAll('[data-theme-toggle]');
    themeToggles.forEach(btn => {
        btn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || getStoredTheme();
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            applyTheme(newTheme);
        });
    });
})();
