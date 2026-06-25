/**
 * Landing page: mobile hamburger menu (max-width 768px).
 */
(function () {
    var header = document.querySelector('.landing-header');
    var toggle = document.querySelector('[data-landing-mobile-nav-toggle]');
    var backdrop = document.querySelector('[data-landing-mobile-nav-backdrop]');
    var menu = document.getElementById('landing-mobile-nav-menu');

    if (!header || !toggle || !menu) return;

    var mq = window.matchMedia('(max-width: 768px)');

    function isMobile() {
        return mq.matches;
    }

    function setOpen(open) {
        if (open) {
            header.classList.add('landing-nav-open');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Close menu');
            if (backdrop) {
                backdrop.setAttribute('aria-hidden', 'false');
            }
        } else {
            header.classList.remove('landing-nav-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open menu');
            if (backdrop) {
                backdrop.setAttribute('aria-hidden', 'true');
            }
        }
    }

    function close() {
        setOpen(false);
    }

    function open() {
        if (isMobile()) setOpen(true);
    }

    function toggleMenu() {
        if (!isMobile()) return;
        if (header.classList.contains('landing-nav-open')) {
            close();
        } else {
            open();
        }
    }

    toggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        toggleMenu();
    });

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            close();
        });
    }

    document.addEventListener('click', function (e) {
        if (!header.classList.contains('landing-nav-open')) return;
        if (!isMobile()) return;
        var t = e.target;
        if (header.contains(t)) {
            if (menu.contains(t) || toggle.contains(t)) return;
            close();
            return;
        }
        close();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && header.classList.contains('landing-nav-open')) {
            close();
            toggle.focus();
        }
    });

    menu.querySelectorAll('a.nav-btn').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) close();
        });
    });

    function onMqChange() {
        if (!isMobile()) close();
    }

    if (typeof mq.addEventListener === 'function') {
        mq.addEventListener('change', onMqChange);
    } else if (typeof mq.addListener === 'function') {
        mq.addListener(onMqChange);
    }

    window.closeLandingMobileNav = close;
})();
