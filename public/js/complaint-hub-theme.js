/**
 * Complaint Hub theme: toggles html.theme-light | html.theme-dark, data-theme on html/body,
 * persists in localStorage. Default when unset: dark.
 */
(function () {
    var STORAGE_KEY = 'complaint-hub-theme';
    var LEGACY_KEY = 'fixit-theme';
    var OLDER_KEY = 'campuscare-theme';

    function migrateStorage() {
        try {
            if (localStorage.getItem(STORAGE_KEY) === null) {
                var legacy = localStorage.getItem(OLDER_KEY);
                if (legacy === null) {
                    legacy = localStorage.getItem(LEGACY_KEY);
                }
                if (legacy !== null) {
                    localStorage.setItem(STORAGE_KEY, legacy === 'light' ? 'light' : 'dark');
                }
            }
        } catch (e) { /* ignore */ }
    }

    migrateStorage();

    function isDark() {
        return document.documentElement.classList.contains('theme-dark');
    }

    function applyDomTheme(dark) {
        var root = document.documentElement;
        root.classList.remove('theme-light', 'theme-dark');
        root.classList.add(dark ? 'theme-dark' : 'theme-light');
        var mode = dark ? 'dark' : 'light';
        root.setAttribute('data-theme', mode);
        if (document.body) {
            document.body.setAttribute('data-theme', mode);
        }
    }

    function syncToggleButtons() {
        var dark = isDark();
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
            btn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
        });
    }

    function persistThemeToServer(mode) {
        var saveUrl =
            (typeof window.__COMPLAINT_HUB_THEME_SAVE_URL__ === 'string' && window.__COMPLAINT_HUB_THEME_SAVE_URL__) ||
            (typeof window.__CAMPUSCARE_THEME_SAVE_URL__ === 'string' && window.__CAMPUSCARE_THEME_SAVE_URL__) ||
            (function () {
                try {
                    var b = document.body;
                    return b && b.getAttribute('data-theme-save-url') ? b.getAttribute('data-theme-save-url') : '';
                } catch (e) {
                    return '';
                }
            })();
        if (!saveUrl || !window.fetch) {
            return;
        }
        var meta = document.querySelector('meta[name="csrf-token"]');
        var csrf = meta ? meta.getAttribute('content') : '';
        if (!csrf) {
            return;
        }
        window
            .fetch(saveUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ theme_mode: mode }),
            })
            .catch(function () { /* ignore */ });
    }

    function setTheme(mode) {
        var dark = mode === 'dark';
        applyDomTheme(dark);
        try {
            localStorage.setItem(STORAGE_KEY, dark ? 'dark' : 'light');
        } catch (e) { /* ignore */ }
        syncToggleButtons();
        persistThemeToServer(dark ? 'dark' : 'light');
    }

    window.complaintHubSetTheme = setTheme;
    window.campusCareSetTheme = setTheme;
    window.fixitSetTheme = setTheme;

    function bind() {
        if (document.body && !document.body.getAttribute('data-theme')) {
            document.body.setAttribute('data-theme', isDark() ? 'dark' : 'light');
        }
        syncToggleButtons();
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setTheme(isDark() ? 'light' : 'dark');
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bind);
    } else {
        bind();
    }
})();
