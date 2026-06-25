@extends('layouts.app-sidebar')

@section('title', 'Settings')

@push('styles')
    <style>
        .student-settings {
            max-width: 36rem;
            margin: 0 auto;
            padding: 0 0.25rem 1rem;
        }

        .student-settings__stack {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .student-settings__card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.35rem 1.4rem 1.4rem;
            box-shadow: 0 2px 14px rgba(15, 23, 42, 0.06);
        }

        .student-settings__card-title {
            margin: 0 0 1rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            padding-bottom: 0.65rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .student-settings__dl {
            margin: 0;
            display: grid;
            gap: 0.85rem;
        }

        .student-settings__dt {
            margin: 0;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .student-settings__dd {
            margin: 0;
            font-size: 1rem;
            color: #0f172a;
            font-weight: 500;
        }

        .student-settings__field {
            margin-bottom: 1rem;
        }

        .student-settings__field:last-of-type {
            margin-bottom: 0;
        }

        .student-settings__label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
        }

        .student-settings__input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            background: #f8fafc;
            color: #0f172a;
        }

        .student-settings__input:focus {
            outline: none;
            border-color: #0d47a1;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .student-settings__submit {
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

        .student-settings__submit:hover {
            background: #0a3d86;
            box-shadow: 0 2px 10px rgba(37, 99, 235, 0.35);
        }

        .student-settings__hint {
            margin: 0 0 0.75rem;
            font-size: 0.9rem;
            line-height: 1.55;
            color: #475569;
        }

        .student-settings__option-row {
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

        .student-settings__option-label {
            font-size: 0.92rem;
            font-weight: 600;
            color: #334155;
        }

        .student-settings__toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.86rem;
            color: #475569;
            font-weight: 600;
        }

        .student-settings__toggle input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
        }

        .student-settings__chip {
            display: inline-flex;
            align-items: center;
            padding: 0.22rem 0.55rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background: #dbeafe;
            color: #0d47a1;
        }

        .student-settings__fieldset {
            border: none;
            margin: 0 0 0.75rem;
            padding: 0;
        }

        .student-settings__legend {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.5rem;
            padding: 0;
        }

        /* Dark mode: match shell; panel-ui .form-container is overridden via body.sidebar-shell */
        html.theme-dark body.sidebar-shell .app-main .form-container.student-settings,
        html[data-theme="dark"] body.sidebar-shell .app-main .form-container.student-settings {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
            box-shadow: 0 4px 28px rgba(0, 0, 0, 0.35);
        }

        html.theme-dark .student-settings__card,
        html[data-theme="dark"] .student-settings__card {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
            box-shadow: none;
        }

        html.theme-dark .student-settings__card-title,
        html[data-theme="dark"] .student-settings__card-title {
            color: #e2e8f0;
            border-bottom-color: #334155;
        }

        html.theme-dark body.sidebar-shell .app-main .student-settings .student-settings__card-title.panel-section-heading,
        html[data-theme="dark"] body.sidebar-shell .app-main .student-settings .student-settings__card-title.panel-section-heading {
            color: #e2e8f0 !important;
            border-left-color: #60a5fa !important;
        }

        html.theme-dark .student-settings__dt,
        html[data-theme="dark"] .student-settings__dt {
            color: #94a3b8;
        }

        html.theme-dark .student-settings__dd,
        html[data-theme="dark"] .student-settings__dd {
            color: #e2e8f0;
        }

        html.theme-dark .student-settings__label,
        html[data-theme="dark"] .student-settings__label {
            color: #e2e8f0;
        }

        html.theme-dark .student-settings__input,
        html[data-theme="dark"] .student-settings__input {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #334155;
        }

        html.theme-dark .student-settings__input:focus,
        html[data-theme="dark"] .student-settings__input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.2);
        }

        html.theme-dark .student-settings__hint,
        html[data-theme="dark"] .student-settings__hint {
            color: #cbd5e1;
        }

        html.theme-dark .student-settings__option-row,
        html[data-theme="dark"] .student-settings__option-row {
            background: #0f172a;
            border-color: #334155;
        }

        html.theme-dark .student-settings__option-label,
        html[data-theme="dark"] .student-settings__option-label {
            color: #e2e8f0;
        }

        html.theme-dark .student-settings__toggle,
        html[data-theme="dark"] .student-settings__toggle {
            color: #cbd5e1;
        }

        html.theme-dark .student-settings__legend,
        html[data-theme="dark"] .student-settings__legend {
            color: #94a3b8;
        }

        html.theme-dark .student-settings__chip,
        html[data-theme="dark"] .student-settings__chip {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
        }
    </style>
@endpush

@section('content')
    <div class="form-container student-settings">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="student-settings__stack">
            <section class="student-settings__card" aria-labelledby="settings-account-heading">
                <h3 id="settings-account-heading" class="student-settings__card-title panel-section-heading panel-section-heading--tight">Account info</h3>
                <dl class="student-settings__dl">
                    <div>
                        <dt class="student-settings__dt">Name</dt>
                        <dd class="student-settings__dd">{{ auth()->user()->name }}</dd>
                    </div>
                    <div>
                        <dt class="student-settings__dt">Email</dt>
                        <dd class="student-settings__dd">{{ auth()->user()->email }}</dd>
                    </div>
                </dl>
            </section>

            <section class="student-settings__card" aria-labelledby="settings-password-heading">
                <h3 id="settings-password-heading" class="student-settings__card-title panel-section-heading panel-section-heading--tight">Change password</h3>
                <form class="student-settings__password-form" action="{{ route('password.update') }}" method="post">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-error">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="student-settings__field">
                        <label class="student-settings__label" for="current_password">Current password</label>
                        <input class="student-settings__input" type="password" id="current_password" name="current_password" autocomplete="current-password" placeholder="••••••••">
                    </div>
                    <div class="student-settings__field">
                        <label class="student-settings__label" for="new_password">New password</label>
                        <input class="student-settings__input" type="password" id="new_password" name="new_password" autocomplete="new-password" placeholder="••••••••">
                    </div>
                    <div class="student-settings__field">
                        <label class="student-settings__label" for="new_password_confirmation">Confirm password</label>
                        <input class="student-settings__input" type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" placeholder="••••••••">
                    </div>
                    <button type="submit" class="student-settings__submit">Update password</button>
                </form>
            </section>

            <section class="student-settings__card" aria-labelledby="settings-prefs-heading">
                <h3 id="settings-prefs-heading" class="student-settings__card-title panel-section-heading panel-section-heading--tight">Preferences</h3>
                @if ($errors->has('theme_mode'))
                    <div class="alert alert-error" role="alert">{{ $errors->first('theme_mode') }}</div>
                @endif
                <form action="{{ route('settings.update') }}" method="post" class="student-settings__prefs-form">
                    @csrf
                    <fieldset class="student-settings__fieldset">
                        <legend class="student-settings__legend">Theme</legend>
                        <label class="student-settings__option-row" for="theme_mode_light">
                            <span class="student-settings__option-label">Light</span>
                            <input
                                id="theme_mode_light"
                                type="radio"
                                name="theme_mode"
                                value="light"
                                {{ old('theme_mode', $user->theme_mode ?? 'light') === 'light' ? 'checked' : '' }}
                            >
                        </label>
                        <label class="student-settings__option-row" for="theme_mode_dark">
                            <span class="student-settings__option-label">Dark</span>
                            <input
                                id="theme_mode_dark"
                                type="radio"
                                name="theme_mode"
                                value="dark"
                                {{ old('theme_mode', $user->theme_mode ?? 'light') === 'dark' ? 'checked' : '' }}
                            >
                        </label>
                    </fieldset>
                    <input type="hidden" name="email_notifications" value="0">
                    <label class="student-settings__option-row" for="student_email_notify">
                        <span class="student-settings__option-label">Email notifications</span>
                        <span class="student-settings__toggle">
                            <input
                                id="student_email_notify"
                                type="checkbox"
                                name="email_notifications"
                                value="1"
                                {{ (string) old('email_notifications', $user->prefersEmailNotifications() ? '1' : '0') === '1' ? 'checked' : '' }}
                            >
                            <span>ON</span>
                        </span>
                    </label>
                    <input type="hidden" name="system_notifications" value="0">
                    <label class="student-settings__option-row" for="student_system_notify">
                        <span class="student-settings__option-label">System notifications</span>
                        <span class="student-settings__toggle">
                            <input
                                id="student_system_notify"
                                type="checkbox"
                                name="system_notifications"
                                value="1"
                                {{ (string) old('system_notifications', $user->prefersSystemNotifications() ? '1' : '0') === '1' ? 'checked' : '' }}
                            >
                            <span>ON</span>
                        </span>
                    </label>
                    <p class="student-settings__hint">When disabled, you will not receive status emails or in-app alerts for complaint updates.</p>
                    <button type="submit" class="student-settings__submit">Save preferences</button>
                </form>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.querySelector('.student-settings__prefs-form');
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
