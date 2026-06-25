<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Complaint Hub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth/guest-shell.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/responsive-foundation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/complaint-badges.css') }}">
    @stack('styles')
</head>
<body class="guest-body">
    <div class="guest-shell">
        <a href="{{ url('/') }}" class="guest-brand">Complaint Hub</a>

        <main class="guest-main">
            @yield('content')
        </main>

        <p class="guest-footer">&copy; {{ date('Y') }} Complaint Hub</p>
    </div>
    @stack('scripts')
</body>
</html>
