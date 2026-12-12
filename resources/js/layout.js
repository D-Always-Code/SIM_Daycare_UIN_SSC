/**
 * ============================================================
 * Layout & UI Interactivity System
 * Sistem Informasi Manajemen Daycare
 * ============================================================
 */

// ------------------------------------------------------------
// 1. Theme Management (Light / Dark / System)
// ------------------------------------------------------------
const THEME_STORAGE_KEY = 'theme';

export function getActiveTheme() {
    return localStorage.getItem(THEME_STORAGE_KEY) || 'system';
}

export function setTheme(theme) {
    localStorage.setItem(THEME_STORAGE_KEY, theme);
    applyTheme();
}

export function toggleQuickTheme() {
    const isDark = document.documentElement.classList.contains('dark');
    setTheme(isDark ? 'light' : 'dark');
}

export function applyTheme() {
    const theme = getActiveTheme();
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const shouldBeDark = theme === 'dark' || (theme === 'system' && prefersDark);

    if (shouldBeDark) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }

    updateThemeUI(theme, shouldBeDark);
}

export function updateThemeUI(theme, isDark) {
    // Update quick toggle sun/moon icons in header
    const sunIcon = document.getElementById('theme-sun-icon');
    const moonIcon = document.getElementById('theme-moon-icon');
    if (sunIcon && moonIcon) {
        if (isDark) {
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        } else {
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        }
    }

    // Update profile dropdown theme selector buttons
    ['light', 'dark', 'system'].forEach(t => {
        const btn = document.getElementById('theme-btn-' + t);
        if (btn) {
            if (theme === t) {
                btn.style.backgroundColor = 'var(--primary)';
                btn.style.color = '#FFFFFF';
                btn.style.fontWeight = '600';
            } else {
                btn.style.backgroundColor = 'transparent';
                btn.style.color = 'var(--text-secondary)';
                btn.style.fontWeight = '500';
            }
        }
    });
}

// ------------------------------------------------------------
// 2. Sidebar State Management (Expand / Collapse & Drawer)
// ------------------------------------------------------------
const SIDEBAR_EXPANDED_WIDTH = '260px';
const SIDEBAR_COLLAPSED_WIDTH = '76px';
const STORAGE_KEY = 'sidebar_collapsed';

export function getSidebarElements() {
    return {
        sidebar: document.getElementById('sidebar'),
        mainArea: document.getElementById('main-area'),
        overlay: document.getElementById('sidebar-overlay'),
        collapseIcon: document.getElementById('collapse-icon'),
    };
}

export function initSidebar() {
    const { sidebar, mainArea, collapseIcon } = getSidebarElements();
    if (!sidebar || !mainArea) return;

    const isCollapsed = localStorage.getItem(STORAGE_KEY) === 'true';
    if (isCollapsed && window.innerWidth >= 1024) {
        collapseSidebar(false);
    } else if (window.innerWidth >= 1024) {
        expandSidebar(false);
    }
}

export function handleSidebarToggle() {
    const { sidebar } = getSidebarElements();
    if (!sidebar) return;

    if (window.innerWidth < 1024) {
        const isOpen = sidebar.classList.contains('translate-x-0');
        if (isOpen) {
            closeMobileSidebar();
        } else {
            openMobileSidebar();
        }
    } else {
        toggleSidebar();
    }
}

export function toggleSidebar() {
    const { sidebar } = getSidebarElements();
    if (!sidebar) return;

    const isExpanded = sidebar.dataset.expanded === 'true';
    if (isExpanded) {
        collapseSidebar(true);
    } else {
        expandSidebar(true);
    }
}

export function expandSidebar(animate = true) {
    const { sidebar, mainArea, collapseIcon } = getSidebarElements();
    if (!sidebar || !mainArea) return;

    sidebar.dataset.expanded = 'true';
    sidebar.style.width = SIDEBAR_EXPANDED_WIDTH;
    mainArea.style.marginLeft = SIDEBAR_EXPANDED_WIDTH;

    if (collapseIcon) {
        collapseIcon.style.transform = 'rotate(0deg)';
    }

    localStorage.setItem(STORAGE_KEY, 'false');
}

export function collapseSidebar(animate = true) {
    const { sidebar, mainArea, collapseIcon } = getSidebarElements();
    if (!sidebar || !mainArea) return;

    sidebar.dataset.expanded = 'false';
    sidebar.style.width = SIDEBAR_COLLAPSED_WIDTH;
    mainArea.style.marginLeft = SIDEBAR_COLLAPSED_WIDTH;

    if (collapseIcon) {
        collapseIcon.style.transform = 'rotate(180deg)';
    }

    localStorage.setItem(STORAGE_KEY, 'true');
}

export function openMobileSidebar() {
    const { sidebar, overlay } = getSidebarElements();
    if (!sidebar) return;

    sidebar.dataset.expanded = 'true';
    sidebar.style.width = SIDEBAR_EXPANDED_WIDTH;
    sidebar.classList.remove('-translate-x-full');
    sidebar.classList.add('translate-x-0');

    if (overlay) {
        overlay.classList.remove('hidden');
        requestAnimationFrame(() => {
            overlay.style.opacity = '1';
        });
    }

    document.body.style.overflow = 'hidden';
}

export function closeMobileSidebar() {
    const { sidebar, overlay } = getSidebarElements();
    if (!sidebar) return;

    sidebar.classList.remove('translate-x-0');
    sidebar.classList.add('-translate-x-full');

    if (overlay) {
        overlay.style.opacity = '0';
        setTimeout(() => {
            overlay.classList.add('hidden');
        }, 200);
    }

    document.body.style.overflow = '';
}

// ------------------------------------------------------------
// 3. Profile Dropdown Management
// ------------------------------------------------------------
export function toggleProfileDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    const chevron = document.getElementById('profile-chevron');
    if (!dropdown) return;

    const isOpen = dropdown.classList.contains('opacity-100');
    if (isOpen) {
        dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
        dropdown.classList.add('opacity-0', 'invisible', 'translate-y-1');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    } else {
        dropdown.classList.remove('opacity-0', 'invisible', 'translate-y-1');
        dropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    }
}

// ------------------------------------------------------------
// 4. Modal Management (<x-ui.modal>)
// ------------------------------------------------------------
export function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

export function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// ------------------------------------------------------------
// 5. Global Window Bindings & Event Listeners
// ------------------------------------------------------------
window.getActiveTheme = getActiveTheme;
window.setTheme = setTheme;
window.toggleQuickTheme = toggleQuickTheme;
window.applyTheme = applyTheme;
window.handleSidebarToggle = handleSidebarToggle;
window.toggleSidebar = toggleSidebar;
window.expandSidebar = expandSidebar;
window.collapseSidebar = collapseSidebar;
window.openMobileSidebar = openMobileSidebar;
window.closeMobileSidebar = closeMobileSidebar;
window.toggleProfileDropdown = toggleProfileDropdown;
window.openModal = openModal;
window.closeModal = closeModal;

// Listen for OS theme changes when in 'system' mode
if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (getActiveTheme() === 'system') {
            applyTheme();
        }
    });
}

// Click outside handler for profile dropdown
document.addEventListener('click', (e) => {
    const container = document.getElementById('profile-dropdown-container');
    const dropdown = document.getElementById('profile-dropdown');
    if (container && dropdown && !container.contains(e.target)) {
        dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
        dropdown.classList.add('opacity-0', 'invisible', 'translate-y-1');
        const chevron = document.getElementById('profile-chevron');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
});

// Window resize handler
window.addEventListener('resize', () => {
    const { sidebar, mainArea, overlay } = getSidebarElements();
    if (!sidebar || !mainArea) return;

    const width = window.innerWidth;
    if (width >= 1024) {
        sidebar.classList.remove('-translate-x-full', 'translate-x-0');
        sidebar.classList.add('translate-x-0');
        if (overlay) {
            overlay.classList.add('hidden');
            overlay.style.opacity = '0';
        }
        document.body.style.overflow = '';

        const isCollapsed = localStorage.getItem(STORAGE_KEY) === 'true';
        if (isCollapsed) {
            collapseSidebar(false);
        } else {
            expandSidebar(false);
        }
    } else {
        sidebar.classList.remove('translate-x-0');
        sidebar.classList.add('-translate-x-full');
        mainArea.style.marginLeft = '0';
        document.body.style.overflow = '';
    }
});

// Init on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    applyTheme();

    const { sidebar } = getSidebarElements();
    if (sidebar && window.innerWidth >= 1024) {
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        initSidebar();
    }

    // Bind sidebar menu item click to auto-close drawer on mobile
    if (sidebar) {
        sidebar.querySelectorAll('.sidebar-menu-item').forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closeMobileSidebar();
                }
            });
        });
    }
});
