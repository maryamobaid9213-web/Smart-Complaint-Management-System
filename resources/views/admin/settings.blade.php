@extends('layouts.app-sidebar')

@section('title', 'Admin Settings')

@push('styles')
    <style>
        .admin-settings {
            max-width: 40rem;
            margin: 0 auto;
            padding: 0 0.25rem 1rem;
        }

        .admin-settings__stack {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .admin-settings__card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.35rem 1.4rem 1.4rem;
            box-shadow: 0 2px 14px rgba(15, 23, 42, 0.06);
        }

        .admin-settings__card-title {
            margin: 0 0 1rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            padding-bottom: 0.65rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-settings__dl {
            margin: 0;
            display: grid;
            gap: 0.85rem;
        }

        .admin-settings__dt {
            margin: 0;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .admin-settings__dd {
            margin: 0;
            font-size: 1rem;
            color: #0f172a;
            font-weight: 500;
        }

        .admin-settings__field {
            margin-bottom: 1rem;
        }

        .admin-settings__field:last-of-type {
            margin-bottom: 0;
        }

        .admin-settings__label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
        }

        .admin-settings__input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            background: #f8fafc;
            color: #0f172a;
        }

        .admin-settings__input:focus {
            outline: none;
            border-color: #0d47a1;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .admin-settings__submit {
            margin-top: 1.1rem;
            width: 100%;
            padding: 0.65rem 1rem;
            border: none;
            border-radius: 10px;
            background: #0d47a1;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, box-shadow 0.15s ease;
        }

        .admin-settings__submit:hover {
            background: #0a3d86;
            box-shadow: 0 2px 10px rgba(37, 99, 235, 0.35);
        }

        .admin-settings__hint {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.55;
            color: #475569;
        }

        .admin-settings__toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
        }

        .admin-settings__toggle input[type='checkbox'] {
            width: 1rem;
            height: 1rem;
        }

        .admin-settings__option-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            margin-bottom: 0.7rem;
        }

        .admin-settings__option-label {
            font-size: 0.92rem;
            font-weight: 600;
            color: #334155;
        }

        .admin-settings__avatar-wrap {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.9rem;
        }

        .admin-settings__avatar {
            width: 100px;
            height: 100px;
            border-radius: 999px;
            object-fit: cover;
            border: 2px solid #dbeafe;
            background: #f8fafc;
        }

        .admin-settings__avatar-form {
            display: grid;
            gap: 0.7rem;
            max-width: 22rem;
        }

        .admin-settings input[type="file"] {
            display: block;
        }

        .admin-settings__fieldset {
            border: none;
            margin: 0 0 0.75rem;
            padding: 0;
        }

        .admin-settings__legend {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.5rem;
            padding: 0;
        }

        html.theme-dark body.sidebar-shell .app-main .form-container.admin-settings,
        html[data-theme="dark"] body.sidebar-shell .app-main .form-container.admin-settings {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
            box-shadow: 0 4px 28px rgba(0, 0, 0, 0.35);
        }

        html.theme-dark .admin-settings__card .form-container,
        html[data-theme="dark"] .admin-settings__card .form-container {
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 0;
            margin: 0;
            color: inherit;
        }

        html.theme-dark .admin-settings__card,
        html[data-theme="dark"] .admin-settings__card {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
            box-shadow: none;
        }

        html.theme-dark .admin-settings__card-title,
        html[data-theme="dark"] .admin-settings__card-title {
            color: #e2e8f0;
            border-bottom-color: #334155;
        }

        html.theme-dark body.sidebar-shell .app-main .admin-settings .admin-settings__card-title.panel-section-heading,
        html[data-theme="dark"] body.sidebar-shell .app-main .admin-settings .admin-settings__card-title.panel-section-heading {
            color: #e2e8f0 !important;
            border-left-color: #60a5fa !important;
        }

        html.theme-dark .admin-settings__dt,
        html[data-theme="dark"] .admin-settings__dt {
            color: #94a3b8;
        }

        html.theme-dark .admin-settings__dd,
        html[data-theme="dark"] .admin-settings__dd {
            color: #e2e8f0;
        }

        html.theme-dark .admin-settings__label,
        html[data-theme="dark"] .admin-settings__label {
            color: #e2e8f0;
        }

        html.theme-dark .admin-settings__input,
        html[data-theme="dark"] .admin-settings__input {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        html.theme-dark .admin-settings__input:focus,
        html[data-theme="dark"] .admin-settings__input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.2);
        }

        html.theme-dark .admin-settings__hint,
        html[data-theme="dark"] .admin-settings__hint {
            color: #cbd5e1;
        }

        html.theme-dark .admin-settings__option-row,
        html[data-theme="dark"] .admin-settings__option-row {
            background: #0f172a;
            border-color: #334155;
        }

        html.theme-dark .admin-settings__option-label,
        html[data-theme="dark"] .admin-settings__option-label {
            color: #e2e8f0;
        }

        html.theme-dark .admin-settings__toggle,
        html[data-theme="dark"] .admin-settings__toggle {
            color: #cbd5e1;
        }

        html.theme-dark .admin-settings__legend,
        html[data-theme="dark"] .admin-settings__legend {
            color: #94a3b8;
        }

        html.theme-dark .admin-settings__avatar,
        html[data-theme="dark"] .admin-settings__avatar {
            border-color: #334155;
            background: #0f172a;
        }
    </style>
@endpush

@section('content')
    <div class="form-container admin-settings">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="admin-settings__stack">
            <section class="admin-settings__card" aria-labelledby="admin-profile-heading">
                <div class="form-container">
                    <h3 id="admin-profile-heading" class="admin-settings__card-title">Profile Picture</h3>

                    @include('partials.profile-picture-upload', [
                        'updateUrl' => route('admin.profile.avatar'),
                        'deleteUrl' => route('profile.picture.delete'),
                        'imageUrl' => auth()->user()->profile_image_url,
                        'initials' => auth()->user()->initials,
                    ])
                </div>
            </section>

            <section class="admin-settings__card" aria-labelledby="admin-account-heading">
                <h3 id="admin-account-heading" class="admin-settings__card-title">Account Info</h3>
                <div class="admin-settings__field">
                    <label class="admin-settings__label" for="admin_name">Name</label>
                    <input class="admin-settings__input" id="admin_name" type="text" value="{{ auth()->user()->name }}" readonly>
                </div>
                <div class="admin-settings__field">
                    <label class="admin-settings__label" for="admin_email">Email</label>
                    <input class="admin-settings__input" id="admin_email" type="email" value="{{ auth()->user()->email }}" readonly>
                </div>
            </section>

            <section class="admin-settings__card" aria-labelledby="admin-password-heading">
                <h3 id="admin-password-heading" class="admin-settings__card-title">Change Password</h3>
                <form action="{{ route('password.update') }}" method="post">
                    @csrf
                    <div class="admin-settings__field">
                        <label class="admin-settings__label" for="admin_current_password">Current Password</label>
                        <input class="admin-settings__input" type="password" id="admin_current_password" name="current_password" autocomplete="current-password" required>
                    </div>
                    <div class="admin-settings__field">
                        <label class="admin-settings__label" for="admin_new_password">New Password</label>
                        <input class="admin-settings__input" type="password" id="admin_new_password" name="new_password" autocomplete="new-password" required>
                    </div>
                    <div class="admin-settings__field">
                        <label class="admin-settings__label" for="admin_new_password_confirmation">Confirm Password</label>
                        <input class="admin-settings__input" type="password" id="admin_new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="admin-settings__submit">Update Password</button>
                </form>
            </section>

            <section class="admin-settings__card" aria-labelledby="admin-notify-heading">
                <h3 id="admin-notify-heading" class="admin-settings__card-title">Preferences</h3>
                @if ($errors->has('theme_mode'))
                    <div class="alert alert-error" role="alert">{{ $errors->first('theme_mode') }}</div>
                @endif
                <form action="{{ route('admin.settings.update') }}" method="post" class="admin-settings__prefs-form">
                    @csrf
                    <fieldset class="admin-settings__fieldset">
                        <legend class="admin-settings__legend">Theme</legend>
                        <label class="admin-settings__option-row" for="admin_theme_mode_light">
                            <span class="admin-settings__option-label">Light</span>
                            <input
                                id="admin_theme_mode_light"
                                type="radio"
                                name="theme_mode"
                                value="light"
                                {{ old('theme_mode', auth()->user()->theme_mode ?? 'light') === 'light' ? 'checked' : '' }}
                            >
                        </label>
                        <label class="admin-settings__option-row" for="admin_theme_mode_dark">
                            <span class="admin-settings__option-label">Dark</span>
                            <input
                                id="admin_theme_mode_dark"
                                type="radio"
                                name="theme_mode"
                                value="dark"
                                {{ old('theme_mode', auth()->user()->theme_mode ?? 'light') === 'dark' ? 'checked' : '' }}
                            >
                        </label>
                    </fieldset>
                    <input type="hidden" name="email_notifications" value="0">
                    <label class="admin-settings__option-row" for="admin_email_notify">
                        <span class="admin-settings__option-label">Email notifications</span>
                        <span class="admin-settings__toggle">
                            <input
                                type="checkbox"
                                id="admin_email_notify"
                                name="email_notifications"
                                value="1"
                                {{ (string) old('email_notifications', auth()->user()->prefersEmailNotifications() ? '1' : '0') === '1' ? 'checked' : '' }}
                            >
                            <span>ON</span>
                        </span>
                    </label>
                    <input type="hidden" name="system_notifications" value="0">
                    <label class="admin-settings__option-row" for="admin_system_notify">
                        <span class="admin-settings__option-label">System notifications</span>
                        <span class="admin-settings__toggle">
                            <input
                                type="checkbox"
                                id="admin_system_notify"
                                name="system_notifications"
                                value="1"
                                {{ (string) old('system_notifications', auth()->user()->prefersSystemNotifications() ? '1' : '0') === '1' ? 'checked' : '' }}
                            >
                            <span>ON</span>
                        </span>
                    </label>
                    <p class="admin-settings__hint">Theme applies across the admin panel. Notification toggles control email and in-app alerts where supported.</p>
                    <button type="submit" class="admin-settings__submit">Save preferences</button>
                </form>
            </section>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('.admin-settings__prefs-form');
            if (!form) {
                return;
            }
            form.querySelectorAll('input[name="theme_mode"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (this.checked && typeof window.complaintHubSetTheme === 'function') {
                        window.complaintHubSetTheme(this.value);
                    }
                });
            });
        });
    </script>
@endpush
