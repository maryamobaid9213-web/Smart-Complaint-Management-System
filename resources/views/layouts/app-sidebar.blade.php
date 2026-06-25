@php
    $useSidebar = auth()->check() && (auth()->user()->isStudent() || auth()->user()->isAdmin() || auth()->user()->isStaff());
    $complaintHubInitialTheme = null;
    $topbarProfileRoute = null;
    $topbarSettingsRoute = null;
    $topbarUserLabel = null;
    if (auth()->check()) {
        $tm = auth()->user()->theme_mode ?? 'light';
        $complaintHubInitialTheme = in_array($tm, ['light', 'dark'], true) ? $tm : 'light';
        $topbarUserLabel = auth()->user()->name ?? auth()->user()->email;
        if (auth()->user()->isStudent()) {
            $topbarProfileRoute = route('profile');
            $topbarSettingsRoute = route('settings');
        } elseif (auth()->user()->isStaff()) {
            $topbarProfileRoute = route('staff.profile');
            $topbarSettingsRoute = route('staff.profile');
        } else {
            $topbarProfileRoute = route('admin.profile');
            $topbarSettingsRoute = route('admin.settings');
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script>
        (function () {
            try {
                var STORAGE_KEY = 'complaint-hub-theme';
                var LEGACY_KEY = 'fixit-theme';
                var SERVER = @json($complaintHubInitialTheme);
                if (localStorage.getItem(STORAGE_KEY) === null) {
                    var leg = localStorage.getItem(LEGACY_KEY);
                    if (leg !== null) {
                        localStorage.setItem(STORAGE_KEY, leg === 'light' ? 'light' : 'dark');
                    }
                }
                var t;
                if (SERVER === 'light' || SERVER === 'dark') {
                    t = SERVER;
                    try {
                        localStorage.setItem(STORAGE_KEY, t);
                    } catch (e) { /* ignore */ }
                } else {
                    t = localStorage.getItem(STORAGE_KEY);
                }
                var dark = (t !== 'light');
                var r = document.documentElement;
                r.classList.remove('theme-light', 'theme-dark');
                r.classList.add(dark ? 'theme-dark' : 'theme-light');
                r.setAttribute('data-theme', dark ? 'dark' : 'light');
            } catch (e) {
                var r = document.documentElement;
                r.classList.add('theme-dark');
                r.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <title>@yield('title', 'Complaint Hub')</title>
    <link rel="stylesheet" href="{{ asset('css/shared/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/sidebar-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/theme.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/shared/panel-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/admin-dashboard-buttons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/ui-refresh.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/complaint-badges.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/saas-shell.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/design-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/responsive-foundation.css') }}">
    <style>
    body {
        overflow-x: hidden;
    }

    .main-content {
        overflow-x: hidden;
        margin-left: 250px;
        padding: 10px;
    }

    .container,
    .content-wrapper {
        max-width: 100%;
    }

    .app-topbar {
        position: sticky;
        top: 0;
        z-index: 999;
        background: #fff;
    }

    .app-main {
        overflow-y: auto;
        height: 100vh;
    }

    /* Top bar + theme toggle: sidebar-layout.css (body.sidebar-shell .app-topbar). */

    /* Ghost logout (not primary submit): light theme uses !important on submit buttons in theme.css. */
    body.sidebar-shell .app-sidebar button.app-sidebar__logout-btn[type="submit"] {
        width: auto;
        margin-top: 0;
        padding: 6px 12px;
        background: transparent !important;
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, 0.85) !important;
    }

    body.sidebar-shell .app-sidebar button.app-sidebar__logout-btn[type="submit"]:hover {
        background: rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        border-color: rgba(255, 255, 255, 0.35) !important;
    }

    body.sidebar-shell .app-sidebar button.app-sidebar__logout-btn[type="submit"] .app-sidebar__logout-text,
    body.sidebar-shell .app-sidebar button.app-sidebar__logout-btn[type="submit"] .app-sidebar__logout-fa {
        color: #fff !important;
    }
</style>
</head>
<body class="sidebar-shell page-transition{{ auth()->check() && auth()->user()->isStaff() ? ' staff-panel' : '' }}">
<script>try{document.body.setAttribute('data-theme',document.documentElement.getAttribute('data-theme')||'dark');}catch(e){}</script>
@if(auth()->check())
    <script>
        window.__COMPLAINT_HUB_THEME_SAVE_URL__ = @json(route('user.theme'));
        window.__CAMPUSCARE_THEME_SAVE_URL__ = window.__COMPLAINT_HUB_THEME_SAVE_URL__;
    </script>
@endif
<div id="global-page-loader" class="global-page-loader" aria-hidden="true">
    <div class="global-page-loader__bar"></div>
</div>
<div id="global-toast-root" class="global-toast-root" aria-live="polite" aria-atomic="true">
    @if (session('success'))
        <div class="global-toast global-toast--success" data-toast>
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="global-toast__close" data-toast-close aria-label="Dismiss notification">&times;</button>
        </div>
    @endif
    @if (session('error'))
        <div class="global-toast global-toast--error" data-toast>
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="global-toast__close" data-toast-close aria-label="Dismiss notification">&times;</button>
        </div>
    @endif
    @if (session('status'))
        <div class="global-toast global-toast--info" data-toast>
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
            <span>{{ session('status') }}</span>
            <button type="button" class="global-toast__close" data-toast-close aria-label="Dismiss notification">&times;</button>
        </div>
    @endif
    @if ($errors->any())
        <div class="global-toast global-toast--error" data-toast>
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <span>{{ $errors->first() }}</span>
            <button type="button" class="global-toast__close" data-toast-close aria-label="Dismiss notification">&times;</button>
        </div>
    @endif
</div>
@if($useSidebar)
    <div class="app-sidebar-overlay" data-sidebar-overlay hidden></div>
    @include('partials.sidebar-nav')
    <div class="app-shell app-shell--stacked">
        <header class="app-topbar top-bar">
            <h1 class="app-topbar__title">@yield('title', 'Complaint Hub')</h1>
            <div class="app-topbar__actions">
                <button type="button" class="app-sidebar-toggle" data-sidebar-toggle aria-label="Open sidebar" aria-expanded="false">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
                @include('partials.theme-toggle')
                <div class="topbar-profile-dropdown" data-profile-dropdown>
                    <button type="button" class="topbar-profile-dropdown__toggle" data-profile-toggle aria-expanded="false">
                        <i class="fa-solid fa-user-circle" aria-hidden="true"></i>
                        <span class="app-topbar__user">{{ $topbarUserLabel }}</span>
                        <i class="fa-solid fa-chevron-down topbar-profile-dropdown__caret" aria-hidden="true"></i>
                    </button>
                    <div class="topbar-profile-dropdown__menu" data-profile-menu>
                        <a href="{{ $topbarProfileRoute }}" class="topbar-profile-dropdown__item">
                            <i class="fa-solid fa-user"></i> Profile
                        </a>
                        <a href="{{ $topbarSettingsRoute }}" class="topbar-profile-dropdown__item">
                            <i class="fa-solid fa-gear"></i> Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="topbar-profile-dropdown__logout">
                            @csrf
                            <button type="submit" class="topbar-profile-dropdown__item topbar-profile-dropdown__item--danger">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        <main class="app-main">
            @yield('content')
        </main>
        @include('partials.site-footer')
    </div>
@else
    <div class="app-guest-layout app-shell--stacked">
        <header class="app-guest-bar">
            <a href="{{ route('login') }}" class="app-guest-bar__brand">Complaint Hub</a>
            <span class="app-guest-bar__actions">
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            </span>
        </header>
        <main class="app-main app-main--guest">
            @yield('content')
        </main>
        @include('partials.site-footer')
    </div>
@endif
<script src="{{ asset('js/complaint-hub-theme.js') }}"></script>
<script src="{{ asset('js/saas-shell.js') }}"></script>
@stack('scripts')
</body>
</html>
