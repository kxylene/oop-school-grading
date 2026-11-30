(() => {
    const shell = document.getElementById('appShell');
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const sidebar = document.getElementById('primarySidebar');

    if (!shell || !toggle || !sidebar) return;

    const mobileQuery = window.matchMedia('(max-width: 700px)');

    const isOpen = () => mobileQuery.matches
        ? shell.classList.contains('sidebar-open')
        : !shell.classList.contains('sidebar-collapsed');

    const updateAccessibility = () => {
        const open = isOpen();
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Hide sidebar' : 'Show sidebar');
        if (backdrop) backdrop.hidden = !(mobileQuery.matches && open);
        sidebar.setAttribute('aria-hidden', String(mobileQuery.matches && !open));
        sidebar.inert = mobileQuery.matches && !open;
    };

    const setOpen = (open) => {
        if (mobileQuery.matches) {
            shell.classList.toggle('sidebar-open', open);
        } else {
            shell.classList.toggle('sidebar-collapsed', !open);
        }
        updateAccessibility();
    };

    toggle.addEventListener('click', () => setOpen(!isOpen()));
    backdrop?.addEventListener('click', () => setOpen(false));

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (mobileQuery.matches) setOpen(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileQuery.matches && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });

    const handleBreakpoint = () => setOpen(!mobileQuery.matches);
    mobileQuery.addEventListener?.('change', handleBreakpoint);
    handleBreakpoint();
})();
