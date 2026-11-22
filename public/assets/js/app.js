/**
 * EnriQclassroom Lightweight UI Interactions
 * Handles public mobile drawer, dashboard sidebar drawer, alerts, and confirmation prompts.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Public Navigation Mobile Drawer Toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');
    const navBackdrop = document.getElementById('navBackdrop');

    const setPublicNav = (open) => {
        if (!navLinks || !mobileToggle) return;
        navLinks.classList.toggle('open', open);
        mobileToggle.classList.toggle('is-active', open);
        if (navBackdrop) navBackdrop.classList.toggle('open', open);
        mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
    };

    const closePublicNav = () => setPublicNav(false);

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !navLinks.classList.contains('open');
            setPublicNav(isOpen);
        });

        // Close mobile drawer when a navigation link is clicked
        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closePublicNav();
                }
            });
        });

        if (navBackdrop) {
            navBackdrop.addEventListener('click', closePublicNav);
        }

        document.querySelectorAll('[data-mobile-menu-trigger]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = !navLinks.classList.contains('open');
                setPublicNav(isOpen);
            });
        });
    }

    // 2. Role Dashboard Mobile Sidebar Drawer + Desktop Collapsible Rail
    const dashShell = document.getElementById('dashShell');
    const dashMenuBtn = document.getElementById('dashMenuBtn');
    const dashCollapseBtn = document.getElementById('dashCollapseBtn');
    const dashSidebar = document.getElementById('dashSidebar');
    const dashSidebarClose = document.getElementById('dashSidebarClose');
    const dashBackdrop = document.getElementById('dashBackdrop');

    const setDashSidebar = (open) => {
        if (!dashSidebar) return;
        dashSidebar.classList.toggle('open', open);
        if (dashBackdrop) dashBackdrop.classList.toggle('open', open);
        if (dashMenuBtn) dashMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
    };

    if (dashShell && dashCollapseBtn) {
        try {
            if (localStorage.getItem('eq_sidebar_collapsed') === '1') {
                dashShell.classList.add('sidebar-collapsed');
                dashCollapseBtn.setAttribute('aria-expanded', 'false');
            }
        } catch (err) {}

        dashCollapseBtn.addEventListener('click', () => {
            const collapsed = dashShell.classList.toggle('sidebar-collapsed');
            dashCollapseBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            try {
                localStorage.setItem('eq_sidebar_collapsed', collapsed ? '1' : '0');
            } catch (err) {}
        });
    }

    if (dashMenuBtn && dashSidebar) {
        dashMenuBtn.addEventListener('click', () => {
            const isOpen = !dashSidebar.classList.contains('open');
            setDashSidebar(isOpen);
        });
    }
    document.querySelectorAll('[data-dash-menu-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!dashSidebar) return;
            const isOpen = !dashSidebar.classList.contains('open');
            setDashSidebar(isOpen);
        });
    });
    if (dashSidebarClose) {
        dashSidebarClose.addEventListener('click', () => setDashSidebar(false));
    }
    if (dashBackdrop) {
        dashBackdrop.addEventListener('click', () => setDashSidebar(false));
    }

    // Close drawers on Escape key or desktop resize
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closePublicNav();
            setDashSidebar(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            closePublicNav();
            setDashSidebar(false);
        }
    });

    // 3. Auto-Dismiss Flash Alert Messages
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 250ms ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 260);
        }, 5500);
    });

    // 4. Confirm Destructive / High-Impact Actions
    const dangerousActions = document.querySelectorAll('[data-confirm]');
    dangerousActions.forEach(element => {
        element.addEventListener('click', (e) => {
            const message = element.getAttribute('data-confirm') || 'Are you sure you wish to proceed with this action?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
