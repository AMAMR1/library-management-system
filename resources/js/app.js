import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('appShell', () => ({
    theme: 'light',
    sidebarOpen: false,

    init() {
        const stored = localStorage.getItem('library-theme');
        const current = document.documentElement.getAttribute('data-theme');
        this.theme = stored === 'dark' || stored === 'light' ? stored : (current === 'dark' ? 'dark' : 'light');
        this.applyTheme();
    },

    toggleTheme() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('library-theme', this.theme);
        this.applyTheme();
    },

    applyTheme() {
        document.documentElement.setAttribute('data-theme', this.theme);
    },

    closeSidebar() {
        this.sidebarOpen = false;
    },
}));

Alpine.start();
