/**
 * Landing page modals: open/close, switch panels, AJAX track check.
 */
(function () {
    var root = document.getElementById('landing-modal-root');
    if (!root) return;

    var backdrop = root.querySelector('.landing-modal-root__backdrop');
    var dialog = root.querySelector('.landing-modal-root__dialog');
    var panels = {
        login: document.getElementById('landing-modal-login'),
        register: document.getElementById('landing-modal-register'),
        track: document.getElementById('landing-modal-track'),
    };
    var closeBtn = root.querySelector('[data-modal-close]');
    var boot = window.LANDING_MODAL_BOOT || {};
    var trackForm = document.getElementById('landing-track-form');
    var trackResult = document.getElementById('landing-track-result');
    var trackErrorEl = document.getElementById('landing-track-error');
    var csrf = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrf ? csrf.getAttribute('content') : '';

    var openers = document.querySelectorAll('[data-open-modal]');

    function getPanel(name) {
        return panels[name] || null;
    }

    function showPanel(name) {
        Object.keys(panels).forEach(function (key) {
            if (panels[key]) {
                panels[key].hidden = key !== name;
            }
        });
    }

    function openModal(name) {
        if (!panels[name]) return;
        var nav = document.getElementById('nav-links');
        var navBtn = document.getElementById('nav-toggle');
        if (nav && window.matchMedia('(max-width: 767px)').matches) {
            nav.classList.remove('is-open');
            if (navBtn) navBtn.setAttribute('aria-expanded', 'false');
        }
        if (typeof window.closeLandingMobileNav === 'function') {
            window.closeLandingMobileNav();
        }
        document.body.classList.add('landing-modal-open');
        root.classList.add('is-open');
        root.setAttribute('aria-hidden', 'false');
        showPanel(name);
        requestAnimationFrame(function () {
            var focusEl = panels[name].querySelector('input:not([type="hidden"]), select, textarea, button');
            if (focusEl) focusEl.focus();
        });
    }

    function closeModal() {
        document.body.classList.remove('landing-modal-open');
        root.classList.remove('is-open');
        root.setAttribute('aria-hidden', 'true');
        if (trackResult) {
            trackResult.innerHTML = '';
            trackResult.hidden = true;
        }
        if (trackErrorEl) {
            trackErrorEl.textContent = '';
            trackErrorEl.hidden = true;
        }
        try {
            history.replaceState(null, '', window.location.pathname + window.location.search);
        } catch (e) {}
    }

    function switchModal(name) {
        openModal(name);
        try {
            history.replaceState(null, '', '#' + name);
        } catch (e) {}
    }

    openers.forEach(function (el) {
        el.addEventListener('click', function () {
            var m = el.getAttribute('data-open-modal');
            if (m) switchModal(m);
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }
    if (backdrop) {
        backdrop.addEventListener('click', closeModal);
    }
    if (dialog) {
        dialog.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && root.classList.contains('is-open')) {
            closeModal();
        }
    });

    /* Switch buttons inside modals */
    root.querySelectorAll('[data-switch-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var m = btn.getAttribute('data-switch-modal');
            if (m) switchModal(m);
        });
    });

    /* Registration number optional live pattern (YYYY-AG-1234) */
    var regInput = document.getElementById('landing-reg-number');
    var regPattern = /^\d{4}-[A-Za-z]{2,10}-\d{3,12}$/;
    if (regInput) {
        regInput.addEventListener('blur', function () {
            var v = regInput.value.trim();
            if (!v) {
                regInput.classList.remove('is-invalid');
                return;
            }
            regInput.classList.toggle('is-invalid', !regPattern.test(v));
        });
    }

    /* Track via fetch — no full page navigation */
    if (trackForm && boot.trackCheck) {
        trackForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (trackErrorEl) {
                trackErrorEl.textContent = '';
                trackErrorEl.hidden = true;
            }
            if (trackResult) {
                trackResult.innerHTML = '';
                trackResult.hidden = true;
            }

            var fd = new FormData(trackForm);

            fetch(boot.trackCheck, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: fd,
                credentials: 'same-origin',
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, status: res.status, data: data };
                    });
                })
                .then(function (r) {
                    if (r.ok && r.data && r.data.complaint) {
                        renderTrackResult(r.data.complaint);
                        return;
                    }
                    var msg =
                        (r.data &&
                            r.data.errors &&
                            r.data.errors.ticket_number &&
                            r.data.errors.ticket_number[0]) ||
                        (r.data && r.data.message) ||
                        'Could not look up that ticket.';
                    if (trackErrorEl) {
                        trackErrorEl.textContent = msg;
                        trackErrorEl.hidden = false;
                    }
                })
                .catch(function () {
                    if (trackErrorEl) {
                        trackErrorEl.textContent = 'Something went wrong. Please try again.';
                        trackErrorEl.hidden = false;
                    }
                });
        });
    }

    function statusLabel(s) {
        if (s === 'in_progress') return 'In progress';
        if (s === 'pending') return 'Pending';
        if (s === 'resolved') return 'Resolved';
        if (s === 'closed') return 'Closed';
        return String(s || '').replace(/_/g, ' ');
    }

    function renderTrackResult(c) {
        if (!trackResult) return;
        var p = (c.priority || 'medium').toLowerCase();
        var s = c.status || 'pending';
        trackResult.innerHTML =
            '<h3 class="landing-modal__title" style="font-size:0.95rem;margin-bottom:0.75rem">Complaint status</h3>' +
            '<dl class="landing-modal__track-result">' +
            row('Ticket number', '<span style="font-family:ui-monospace;font-weight:700">' + esc(c.ticket_number) + '</span>') +
            row('Title', esc(c.title)) +
            row('Status', '<span class="landing-modal__badge landing-modal__badge--' + esc(s) + '">' + esc(statusLabel(s)) + '</span>') +
            row(
                'Priority',
                '<span class="landing-modal__badge landing-modal__badge--priority-' +
                    esc(p) +
                    '">' +
                    esc(c.priority ? c.priority.charAt(0).toUpperCase() + c.priority.slice(1) : 'Medium') +
                    '</span>'
            ) +
            row('Category', esc(c.category)) +
            row('Submitted', esc(c.created_at || '')) +
            '</dl>';
        trackResult.hidden = false;
    }

    function row(dt, html) {
        return (
            '<dt>' +
            esc(dt) +
            '</dt><dd>' +
            html +
            '</dd>'
        );
    }

    function esc(s) {
        if (s == null) return '';
        var d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    /* Initial open: server hint, then hash */
    function initialOpen() {
        if (boot.open && panels[boot.open]) {
            openModal(boot.open);
            return;
        }
        var h = (window.location.hash || '').replace(/^#/, '');
        if (h === 'login' || h === 'register' || h === 'track') {
            openModal(h);
        }
    }

    initialOpen();
})();
