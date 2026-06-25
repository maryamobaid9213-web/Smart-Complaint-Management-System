/**
 * Profile picture: hidden file input, preview, AJAX upload/delete, sidebar sync.
 */
(function () {
    function csrfToken() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    function updateSidebarAvatar(url, initials) {
        var link = document.querySelector('.app-sidebar__profile-anchor');
        if (!link) return;
        if (url) {
            var bust = (url.indexOf('?') >= 0 ? '&' : '?') + 't=' + Date.now();
            link.innerHTML =
                '<img src="' +
                url +
                bust +
                '" alt="Profile photo" class="app-sidebar__avatar-image" width="60" height="60">';
        } else {
            link.innerHTML =
                '<span class="app-sidebar__avatar-fallback">' +
                (initials || 'U') +
                '</span>';
        }
    }

    function setStatus(el, text, isError) {
        if (!el) return;
        if (!text) {
            el.hidden = true;
            el.textContent = '';
            return;
        }
        el.hidden = false;
        el.textContent = text;
        el.style.color = isError ? '#b91c1c' : '#15803d';
    }

    function bindRoot(root) {
        var updateUrl = root.getAttribute('data-update-url');
        var deleteUrl = root.getAttribute('data-delete-url');
        var input = root.querySelector('.profile-picture-upload__input');
        var preview = root.querySelector('[data-profile-preview]');
        var img = root.querySelector('[data-profile-preview-img]');
        var placeholder = root.querySelector('[data-profile-preview-placeholder]');
        var chooseBtn = root.querySelector('[data-profile-choose-upload]');
        var deleteBtn = root.querySelector('[data-profile-delete]');
        var statusEl = root.querySelector('[data-profile-status]');
        var initialsFallback = root.getAttribute('data-initials') || 'U';

        function openPicker() {
            if (input) input.click();
        }

        function applyPreviewDataUrl(dataUrl) {
            if (img) {
                img.src = dataUrl;
                img.hidden = false;
                if (placeholder) placeholder.hidden = true;
            } else if (placeholder) {
                var wrap = placeholder.parentNode;
                var n = document.createElement('img');
                n.className = (img && img.className) || 'profile-picture-upload__img';
                n.setAttribute('data-profile-preview-img', '');
                n.alt = 'Profile preview';
                n.src = dataUrl;
                wrap.replaceChild(n, placeholder);
                img = n;
                placeholder = null;
            }
        }

        function postFile(file) {
            var fd = new FormData();
            fd.append('avatar', file);
            fd.append('_token', csrfToken());
            setStatus(statusEl, 'Uploading…', false);
            fetch(updateUrl, {
                method: 'POST',
                body: fd,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                credentials: 'same-origin',
            })
                .then(function (res) {
                    var ct = res.headers.get('content-type') || '';
                    if (ct.indexOf('application/json') === -1) {
                        return { ok: false, data: { message: 'Unexpected response from server.' } };
                    }
                    return res.json().then(function (data) {
                        return { ok: res.ok, status: res.status, data: data };
                    });
                })
                .then(function (r) {
                    if (!r.ok) {
                        var msg = 'Upload failed.';
                        if (r.data) {
                            if (r.data.errors && r.data.errors.avatar && r.data.errors.avatar[0]) {
                                msg = r.data.errors.avatar[0];
                            } else if (r.data.message) {
                                msg = r.data.message;
                            }
                        }
                        setStatus(statusEl, msg, true);
                        return;
                    }
                    setStatus(statusEl, r.data.message || 'Saved.', false);
                    if (r.data.url) {
                        if (img) {
                            img.src = r.data.url + (r.data.url.indexOf('?') >= 0 ? '&' : '?') + 't=' + Date.now();
                            img.hidden = false;
                        }
                        if (placeholder) placeholder.hidden = true;
                        if (deleteBtn) deleteBtn.hidden = false;
                        updateSidebarAvatar(r.data.url, r.data.initials);
                    }
                    if (input) input.value = '';
                })
                .catch(function () {
                    setStatus(statusEl, 'Network error.', true);
                });
        }

        if (preview) {
            preview.addEventListener('click', openPicker);
            preview.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openPicker();
                }
            });
        }
        if (chooseBtn) chooseBtn.addEventListener('click', openPicker);

        if (input) {
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) return;
                if (!file.type.match(/^image\//)) {
                    setStatus(statusEl, 'Please choose an image file.', true);
                    return;
                }
                var reader = new FileReader();
                reader.onload = function (evt) {
                    applyPreviewDataUrl(evt.target.result);
                    postFile(file);
                };
                reader.readAsDataURL(file);
            });
        }

        if (deleteBtn && deleteUrl) {
            deleteBtn.addEventListener('click', function () {
                if (!confirm('Remove your profile picture?')) return;
                setStatus(statusEl, 'Removing…', false);
                fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    credentials: 'same-origin',
                })
                    .then(function (res) {
                        var ct = res.headers.get('content-type') || '';
                        if (ct.indexOf('application/json') === -1) {
                            return { ok: false, data: { message: 'Unexpected response.' } };
                        }
                        return res.json().then(function (data) {
                            return { ok: res.ok, data: data };
                        });
                    })
                    .then(function (r) {
                        if (!r.ok) {
                            setStatus(statusEl, (r.data && r.data.message) || 'Could not remove.', true);
                            return;
                        }
                        setStatus(statusEl, r.data.message || 'Removed.', false);
                        if (preview) {
                            preview.querySelectorAll('[data-profile-preview-img]').forEach(function (el) {
                                el.remove();
                            });
                        }
                        var ph = root.querySelector('[data-profile-preview-placeholder]');
                        if (!ph) {
                            ph = document.createElement('div');
                            ph.className = 'profile-picture-upload__placeholder';
                            ph.setAttribute('data-profile-preview-placeholder', '');
                            ph.innerHTML = '<span>' + (r.data.initials || initialsFallback) + '</span>';
                            if (preview) preview.insertBefore(ph, preview.firstChild);
                        }
                        ph.hidden = false;
                        placeholder = ph;
                        img = null;
                        if (deleteBtn) deleteBtn.hidden = true;
                        if (input) input.value = '';
                        updateSidebarAvatar(null, r.data.initials || initialsFallback);
                    })
                    .catch(function () {
                        setStatus(statusEl, 'Network error.', true);
                    });
            });
        }
    }

    document.querySelectorAll('[data-profile-upload-root]').forEach(bindRoot);
})();
