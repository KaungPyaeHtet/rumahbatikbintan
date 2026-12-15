(() => {
    'use strict';

    const navbar = document.getElementById('mainNavbar');
    const header = document.getElementById('headerWrap');
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('sidebarToggle');
    const close = document.getElementById('sidebarClose');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!navbar || !header || !sidebar || !overlay || !toggle || !close) return;

    const dropdowns = [...header.querySelectorAll('[data-nav-dropdown]')];
    const closeDropdowns = (focus = false) => dropdowns.forEach((dropdown) => {
        if (!dropdown.open) return;
        dropdown.open = false;
        if (focus) dropdown.querySelector('summary').focus();
    });
    dropdowns.forEach((dropdown) => {
        dropdown.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => { dropdown.open = false; }));
        dropdown.addEventListener('focusout', (event) => {
            if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) dropdown.open = false;
        });
    });
    document.addEventListener('click', (event) => {
        dropdowns.forEach((dropdown) => { if (!dropdown.contains(event.target)) dropdown.open = false; });
    });

    sidebar.inert = true;

    const topbar = header.querySelector('.topbar-header');
    if (topbar) {
        // Transforms leave this measurement unchanged during collapse.
        const measureTopbar = () => header.style.setProperty('--header-topbar-height', `${topbar.offsetHeight}px`);
        measureTopbar();
        if ('ResizeObserver' in window) {
            new window.ResizeObserver(measureTopbar).observe(topbar);
        } else {
            window.addEventListener('resize', measureTopbar);
        }
    }

    let headerScrolled = null;
    const updateHeader = () => {
        // A fixed body temporarily resets scrollY while the reservation popup is open.
        if (document.documentElement.classList.contains('workshop-booking-open')) return;
        const scrollY = Math.max(0, window.scrollY);
        // Separate thresholds prevent touch bounce from repeatedly changing state.
        const scrolled = headerScrolled ? scrollY > 32 : scrollY > 96;
        if (scrolled === headerScrolled) return;
        headerScrolled = scrolled;
        navbar.classList.toggle('scrolled', scrolled);
        header.classList.toggle('scrolled', scrolled);
        if (topbar) topbar.inert = scrolled;
    };

    const closeSidebar = () => {
        const wasOpen = sidebar.classList.contains('open');
        sidebar.classList.remove('open');
        sidebar.setAttribute('aria-hidden', 'true');
        sidebar.inert = true;
        toggle.setAttribute('aria-expanded', 'false');
        overlay.classList.remove('active');
        if (wasOpen) document.body.style.overflow = '';
    };

    toggle.addEventListener('click', () => {
        closeDropdowns();
        sidebar.classList.add('open');
        sidebar.inert = false;
        sidebar.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        close.focus();
    });

    close.addEventListener('click', () => {
        closeSidebar();
        toggle.focus();
    });
    overlay.addEventListener('click', closeSidebar);
    sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));
    // Close the drawer before the reservation button opens a modal and locks scrolling.
    sidebar.querySelector('button.nav-cta-btn')?.addEventListener('click', closeSidebar, { capture: true });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeDropdowns(true);
        if (event.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
            toggle.focus();
        }
    });

    window.matchMedia('(min-width: 1200px)').addEventListener?.('change', (event) => {
        closeDropdowns();
        if (event.matches) closeSidebar();
    });

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            const target = document.getElementById(link.getAttribute('href').slice(1));
            if (!target) return;

            event.preventDefault();
            const targetTop = target.getBoundingClientRect().top + window.scrollY;
            const compactHeight = parseFloat(window.getComputedStyle(header).getPropertyValue('--navbar-compact-height')) || navbar.offsetHeight;
            const compactTop = targetTop - compactHeight;
            const willCollapse = compactTop > (headerScrolled ? 32 : 96);
            const top = Math.max(0, targetTop - (willCollapse ? compactHeight : header.offsetHeight));
            window.scrollTo({ top, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
        });
    });

    window.addEventListener('scroll', updateHeader, { passive: true });
    updateHeader();
})();
