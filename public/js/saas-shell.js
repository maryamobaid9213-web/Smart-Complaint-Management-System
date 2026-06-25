(function () {
    var loader = document.getElementById('global-page-loader');
    var toasts = Array.prototype.slice.call(document.querySelectorAll('[data-toast]'));
    var dropdownRoot = document.querySelector('[data-profile-dropdown]');
    var dropdownToggle = document.querySelector('[data-profile-toggle]');
    var sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    var sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
    var sidebarBreakpoint = window.matchMedia('(max-width: 992px)');

    function showLoader() {
        if (loader) {
            loader.classList.add('is-active');
            loader.setAttribute('aria-hidden', 'false');
        }
    }

    function hideLoader() {
        if (loader) {
            loader.classList.remove('is-active');
            loader.setAttribute('aria-hidden', 'true');
        }
    }

    function isSamePageAnchor(link) {
        if (!link || !link.href) return false;
        var targetUrl = new URL(link.href, window.location.origin);
        return targetUrl.pathname === window.location.pathname && targetUrl.hash !== '';
    }

    document.addEventListener('click', function (event) {
        var closeBtn = event.target.closest('[data-toast-close]');
        if (closeBtn) {
            var toast = closeBtn.closest('[data-toast]');
            if (toast) toast.remove();
            return;
        }

        var anchor = event.target.closest('a[href]');
        if (anchor && anchor.target !== '_blank' && !anchor.hasAttribute('download') && !isSamePageAnchor(anchor)) {
            var href = anchor.getAttribute('href') || '';
            if (href && href.indexOf('javascript:') !== 0 && href.charAt(0) !== '#') {
                showLoader();
            }
        }

        if (dropdownRoot && !dropdownRoot.contains(event.target)) {
            dropdownRoot.classList.remove('is-open');
            if (dropdownToggle) dropdownToggle.setAttribute('aria-expanded', 'false');
        }

        if (sidebarBreakpoint.matches && document.body.classList.contains('sidebar-mobile-open')) {
            var inSidebar = event.target.closest('.app-sidebar');
            var inToggle = event.target.closest('[data-sidebar-toggle]');
            if (!inSidebar && !inToggle) {
                closeSidebar();
            }
        }
    });

    document.addEventListener('submit', function () {
        showLoader();
    });

    window.addEventListener('pageshow', function () {
        hideLoader();
    });

    function openSidebar() {
        document.body.classList.add('sidebar-mobile-open');
        if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'true');
        if (sidebarOverlay) sidebarOverlay.removeAttribute('hidden');
    }

    function closeSidebar() {
        document.body.classList.remove('sidebar-mobile-open');
        if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'false');
        if (sidebarOverlay) sidebarOverlay.setAttribute('hidden', 'hidden');
    }

    if (dropdownToggle && dropdownRoot) {
        dropdownToggle.addEventListener('click', function () {
            var isOpen = dropdownRoot.classList.toggle('is-open');
            dropdownToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (!sidebarBreakpoint.matches) return;
            if (document.body.classList.contains('sidebar-mobile-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            closeSidebar();
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && document.body.classList.contains('sidebar-mobile-open')) {
            closeSidebar();
        }
    });

    function handleSidebarBreakpoint() {
        if (!sidebarBreakpoint.matches) {
            closeSidebar();
        }
    }
    if (sidebarBreakpoint.addEventListener) {
        sidebarBreakpoint.addEventListener('change', handleSidebarBreakpoint);
    } else if (sidebarBreakpoint.addListener) {
        sidebarBreakpoint.addListener(handleSidebarBreakpoint);
    }

    toasts.forEach(function (toast, idx) {
        window.setTimeout(function () {
            if (toast && toast.parentNode) {
                toast.remove();
            }
        }, 4500 + (idx * 400));
    });
})();
