(function () {
  'use strict';

  const THEME_KEY = 'labsync-theme';

  function getRoot() {
    return document.documentElement;
  }

  function getStoredTheme() {
    return localStorage.getItem(THEME_KEY) || 'light';
  }

  function applyTheme(theme) {
    const value = theme === 'dark' ? 'dark' : 'light';
    getRoot().setAttribute('data-theme', value);
    localStorage.setItem(THEME_KEY, value);
    syncThemeControls(value);
  }

  function syncThemeControls(theme) {
    document.querySelectorAll('[data-theme-option]').forEach((btn) => {
      const active = btn.getAttribute('data-theme-option') === theme;
      btn.classList.toggle('active', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const themeLabel = document.getElementById('themeStatusLabel');
    if (themeLabel) {
      themeLabel.textContent = theme === 'dark' ? 'Dark mode' : 'Light mode';
    }

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      const icon = btn.querySelector('i');
      if (!icon) return;
      icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
      btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
      btn.setAttribute('title', theme === 'dark' ? 'Light mode' : 'Dark mode');
    });

    document.documentElement.style.colorScheme = theme;
  }

  function toggleTheme() {
    const next = getStoredTheme() === 'dark' ? 'light' : 'dark';
    applyTheme(next);
  }

  function closeAllDropdowns(except) {
    document.querySelectorAll('.topbar-dropdown.is-open').forEach((wrap) => {
      if (wrap !== except) {
        wrap.classList.remove('is-open');
        const btn = wrap.querySelector('.topbar-icon-btn');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  function initDropdowns() {
    document.querySelectorAll('.topbar-dropdown').forEach((wrap) => {
      const btn = wrap.querySelector('.topbar-icon-btn');
      const panel = wrap.querySelector('.topbar-panel');
      if (!btn || !panel) return;

      panel.addEventListener('click', (e) => e.stopPropagation());

      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = wrap.classList.contains('is-open');
        closeAllDropdowns(wrap);
        wrap.classList.toggle('is-open', !isOpen);
        btn.setAttribute('aria-expanded', (!isOpen).toString());
      });
    });

    document.addEventListener('click', () => closeAllDropdowns());
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeAllDropdowns();
    });
  }

  function initThemeToggle() {
    applyTheme(getStoredTheme());

    document.querySelectorAll('[data-theme-option]').forEach((btn) => {
      btn.addEventListener('click', () => {
        applyTheme(btn.getAttribute('data-theme-option'));
      });
    });

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      btn.addEventListener('click', toggleTheme);
    });
  }

  function initSearch() {
    const input = document.querySelector('.topbar-search input');
    if (!input) return;

    input.addEventListener('keydown', (e) => {
      if (e.key !== 'Enter') return;
      const q = input.value.trim().toLowerCase();
      if (!q) return;

      const routes = [
        { keys: ['book', 'booking', 'reserve', 'lab'], href: 'book_lab.php' },
        { keys: ['schedule', 'calendar'], href: 'lab_usage_report.php' },
        { keys: ['equipment', 'tool'], href: 'log_equipment.php' },
        { keys: ['report', 'usage'], href: 'view_report.php' },
        { keys: ['approve', 'pending'], href: 'approve_booking.php' },
        { keys: ['register', 'new lab'], href: 'register_lab.php' },
      ];

      const match = routes.find((r) => r.keys.some((k) => q.includes(k)));
      if (match) window.location.href = match.href;
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initDropdowns();
    initThemeToggle();
    initSearch();
  });
})();
