<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="theme-light" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Complaint Hub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/shared/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/ui-refresh.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/complaint-badges.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/saas-shell.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/design-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/responsive-foundation.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="auth-shell page-transition">
<script>try{document.body.setAttribute('data-theme','light');}catch(e){}</script>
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
        @if ($errors->any())
            <div class="global-toast global-toast--error" data-toast>
                <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                <span>{{ $errors->first() }}</span>
                <button type="button" class="global-toast__close" data-toast-close aria-label="Dismiss notification">&times;</button>
            </div>
        @endif
    </div>
    <header class="navbar">
        <div class="navbar-inner">
            <div class="navbar-left">
                <a href="{{ route('dashboard') }}" class="logo" style="font-size: 26px; font-weight: 700; color: #1e2a3a; font-family: 'Poppins', sans-serif; text-decoration: none;">Complaint Hub</a>
            </div>
            <nav class="navbar-center">
                @guest
                    <a href="{{ route('track') }}" class="{{ request()->routeIs('track', 'track.check') ? 'active' : '' }}">Track Complaint</a>
                @endguest
                @yield('navbar-center')
            </nav>
            <div class="navbar-right"></div>
        </div>
    </header>

    <div class="auth-shell__inner">
        @yield('content')
    </div>

    @include('partials.site-footer')

    <script src="{{ asset('js/saas-shell.js') }}"></script>
    @stack('scripts')
</body>
</html>
