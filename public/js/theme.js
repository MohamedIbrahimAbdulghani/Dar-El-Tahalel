(function () {
    'use strict';

    const THEME_KEY = 'dar_el_tahalel_theme';

    /**
     * Apply the selected theme ('light' or 'dark') to the document root.
     */
    function applyTheme(theme) {
        const resolved = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', resolved);
        document.documentElement.setAttribute('data-bs-theme', resolved);

        document.querySelectorAll('[data-theme-icon]').forEach(function (icon) {
            icon.className = resolved === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        });
    }

    /**
     * Toggle between light and dark theme and persist in localStorage.
     */
    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        localStorage.setItem(THEME_KEY, next);
        applyTheme(next);
    }

    /**
     * Initialize theme toggle, mobile sidebar drawer, and AOS animations.
     */
    document.addEventListener('DOMContentLoaded', function () {
        const savedTheme = localStorage.getItem(THEME_KEY) || 'light';
        applyTheme(savedTheme);

        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', toggleTheme);
        });

        const sidebar = document.getElementById('dashboardSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        document.querySelectorAll('[data-sidebar-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (sidebar && backdrop) {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                }
            });
        });

        if (backdrop && sidebar) {
            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });
        }

        if (typeof window.AOS !== 'undefined') {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.AOS.init({
                duration: 600,
                once: true,
                disable: prefersReduced,
            });
        }

        if (typeof window.toastr !== 'undefined') {
            window.toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: document.documentElement.dir === 'rtl'
                    ? 'toast-top-left'
                    : 'toast-top-right',
                timeOut: 4000,
            };
        }

        document.querySelectorAll('.js-loading-form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    const loadingText = btn.getAttribute('data-loading-text');
                    if (loadingText) {
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>' + loadingText;
                    } else {
                        btn.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>');
                    }
                }
            });
        });
    });
})();
