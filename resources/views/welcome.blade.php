<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Complaint Hub — Smart Complaint Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/landing-modals.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing-welcome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/responsive-foundation.css') }}">
    @php
        $landingOpenModal = session('open_modal') ?? old('form_context');
        if ($landingOpenModal && !in_array($landingOpenModal, ['login', 'register', 'track'], true)) {
            $landingOpenModal = null;
        }
        $navLogoUrl = file_exists(public_path('images/logo.png'))
            ? asset('images/logo.png')
            : (file_exists(public_path('assets/logo.png')) ? asset('assets/logo.png') : asset('images/lnd2.png'));
        $heroImageUrl = file_exists(public_path('images/hero.png'))
            ? asset('images/hero.png')
            : asset('images/landing.png');
        $hasDedicatedMobileHero = file_exists(public_path('images/hero-mobile.png'))
            || file_exists(public_path('images/hero-mobile.webp'))
            || file_exists(public_path('images/hero-mobile.jpg'));
        $heroImageMobileUrl = null;
        if ($hasDedicatedMobileHero) {
            $heroImageMobileUrl = file_exists(public_path('images/hero-mobile.png'))
                ? asset('images/hero-mobile.png')
                : (file_exists(public_path('images/hero-mobile.webp'))
                    ? asset('images/hero-mobile.webp')
                    : asset('images/hero-mobile.jpg'));
        }
    @endphp
</head>
<body class="landing-page{{ $landingOpenModal ? ' landing-modal-open' : '' }}{{ $hasDedicatedMobileHero ? '' : ' landing-hero-fallback' }}">
    <header class="landing-header landing-animate-in">
        <nav class="nav-container navbar">
            <div class="nav-left nav-brand">
                <div class="logo-wrapper nav-logo">
                    <img src="{{ $navLogoUrl }}" alt="Complaint Hub logo" width="74" height="74" decoding="async">
                </div>
                <div class="nav-text nav-brand-text">
                    <span class="brand-main nav-brand-title">Complaint <span class="brand-blue">Hub</span></span>
                    <span class="brand-sub nav-brand-subtitle">Management Portal</span>
                </div>
            </div>

            <div class="landing-header__toolbar">
                <button
                    type="button"
                    class="landing-mobile-nav-toggle"
                    data-landing-mobile-nav-toggle
                    aria-expanded="false"
                    aria-controls="landing-mobile-nav-menu"
                    aria-label="Open menu"
                >
                    <i class="fas fa-bars landing-mobile-nav-toggle__icon landing-mobile-nav-toggle__icon--bars" aria-hidden="true"></i>
                    <i class="fas fa-times landing-mobile-nav-toggle__icon landing-mobile-nav-toggle__icon--close" aria-hidden="true"></i>
                </button>
                <div id="landing-mobile-nav-menu" class="nav-right nav-buttons" role="navigation" aria-label="Main navigation">
                    <a href="{{ url('/') }}" class="nav-btn{{ request()->is('/') ? ' active' : '' }}"><i class="fas fa-home"></i> Home</a>
                    <a href="{{ url('/login') }}" class="nav-btn{{ request()->routeIs('login') ? ' active' : '' }}"><i class="fas fa-user"></i> Login</a>
                    <a href="{{ url('/register') }}" class="nav-btn{{ request()->routeIs('register') ? ' active' : '' }}"><i class="fas fa-user-plus"></i> Register</a>
                    <a href="{{ url('/track') }}" class="nav-btn{{ request()->routeIs('track') || request()->routeIs('track.check') ? ' active' : '' }}"><i class="fas fa-search"></i> Track</a>
                    <a href="{{ url('/help') }}" class="nav-btn">
    <i class="fas fa-circle-question"></i> Help
</a>
                </div>
            </div>
        </nav>
        <div class="landing-mobile-nav-backdrop" data-landing-mobile-nav-backdrop aria-hidden="true"></div>
    </header>

    <main class="landing-page-main">
        <section class="hero landing-hero-section landing-animate-in">
            <div class="landing-hero-bg" aria-hidden="true"></div>
            <div class="hero-grid landing-hero-grid">

                <div class="hero-text landing-hero-content">
                    <span class="badge">Smart • Simple • Transparent</span>

                    <h1 class="landing-hero-heading">
                        Smart <span class="blue">Complaint</span><br>
                        Management Portal
                    </h1>

                    <p class="landing-hero-lead">
                        Easily submit, track and manage complaints in real-time.
                        We are here to listen and help you better.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ url('/register') }}" class="btn primary">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                        <a href="{{ url('/track') }}" class="btn outline">
                            <i class="fas fa-search"></i> Track Complaint
                        </a>
                    </div>
                </div>

                <div class="hero-image landing-hero-visual landing-animate-in landing-animate-in--delay">
                    <div class="landing-hero-visual__bg" aria-hidden="true">
                        <span class="landing-hero-visual__dots"></span>
                        <span class="landing-hero-visual__geo landing-hero-visual__geo--1"></span>
                        <span class="landing-hero-visual__geo landing-hero-visual__geo--2"></span>
                        <span class="landing-hero-visual__geo landing-hero-visual__geo--3"></span>
                        <svg class="landing-hero-visual__plant landing-hero-visual__plant--bl" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 72 88" width="72" height="88" fill="none" focusable="false">
                            <path stroke="rgba(37,99,235,0.14)" stroke-width="1.2" stroke-linecap="round" d="M36 82V18" />
                            <path fill="rgba(37,99,235,0.06)" d="M36 26C18 22 8 36 10 52c8-6 18-8 26-6V26z" />
                            <path fill="rgba(37,99,235,0.05)" d="M36 38C52 30 66 42 64 58c-8-8-18-12-28-10V38z" />
                            <path fill="rgba(37,99,235,0.05)" d="M36 48C22 54 14 68 18 82c10-12 14-22 18-34V48z" />
                        </svg>
                        <svg class="landing-hero-visual__plant landing-hero-visual__plant--br" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 72 88" width="72" height="88" fill="none" focusable="false">
                            <path stroke="rgba(37,99,235,0.14)" stroke-width="1.2" stroke-linecap="round" d="M36 82V18" />
                            <path fill="rgba(37,99,235,0.06)" d="M36 26C54 22 64 36 62 52c-8-6-18-8-26-6V26z" />
                            <path fill="rgba(37,99,235,0.05)" d="M36 38C20 30 6 42 8 58c8-8 18-12 28-10V38z" />
                            <path fill="rgba(37,99,235,0.05)" d="M36 48C50 54 58 68 54 82c-10-12-14-22-18-34V48z" />
                        </svg>
                    </div>
                    <div class="hero-image-desktop">
                        <img
                            src="{{ $heroImageUrl }}"
                            alt="Complaint management illustration"
                            class="landing-hero-img landing-hero-img--desktop"
                            loading="eager"
                            decoding="async"
                        >
                    </div>
                    @if ($hasDedicatedMobileHero)
                        <div class="hero-image-mobile">
                            <img
                                src="{{ $heroImageMobileUrl }}"
                                alt="Complaint management illustration"
                                class="landing-hero-img landing-hero-img--mobile"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    @endif
                </div>

            </div>
        </section>

        <section class="landing-features features-section" aria-label="Highlights">
            <div class="landing-container">
                <div class="landing-features__grid">
                    <div class="feature feature-item feature-card">
                        <div class="feature__icon" aria-hidden="true">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <div class="feature__body">
                            <h4 class="feature__title">Real-time Tracking</h4>
                            <p class="feature__desc">Track complaints instantly in real time</p>
                        </div>
                    </div>
                    <div class="feature feature-item feature-card">
                        <div class="feature__icon" aria-hidden="true">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="feature__body">
                            <h4 class="feature__title">Transparent Process</h4>
                            <p class="feature__desc">Clear and transparent workflow system</p>
                        </div>
                    </div>
                    <div class="feature feature-item feature-card">
                        <div class="feature__icon" aria-hidden="true">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <div class="feature__body">
                            <h4 class="feature__title">24/7 Support</h4>
                            <p class="feature__desc">Always available support</p>
                        </div>
                    </div>
                    <div class="feature feature-item feature-card">
                        <div class="feature__icon" aria-hidden="true">
                            <i class="fa-solid fa-shield"></i>
                        </div>
                        <div class="feature__body">
                            <h4 class="feature__title">Secure System</h4>
                            <p class="feature__desc">Secure and protected system</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Modals: login / register / track --}}
    <div
        id="landing-modal-root"
        class="landing-modal-root{{ $landingOpenModal ? ' is-open' : '' }}"
        role="presentation"
        aria-hidden="{{ $landingOpenModal ? 'false' : 'true' }}"
    >
        <div class="landing-modal-root__backdrop" aria-hidden="true"></div>
        <div class="landing-modal-root__dialog" role="dialog" aria-modal="true" aria-label="Complaint Hub account">
            <button type="button" class="landing-modal__close" data-modal-close aria-label="Close">&times;</button>
            <div class="landing-modal__panel">
                {{-- Login --}}
                <div id="landing-modal-login" @if(($landingOpenModal ?? '') !== 'login') hidden @endif>
                    <h2 class="landing-modal__title">Sign in</h2>
                    <p class="landing-modal__lead">Enter your email and password.</p>

                    @if (session('success'))
                        <div class="landing-modal__success" role="status">{{ session('success') }}</div>
                    @endif

                    @if (old('form_context') === 'login' && $errors->any())
                        <div class="landing-modal__error" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="landing-modal-form">
                        @csrf
                        <input type="hidden" name="form_context" value="login">

                        <div class="landing-modal__field">
                            <label for="modal-login-email">Email</label>
                            <input id="modal-login-email" type="email" name="email" value="{{ old('form_context') === 'login' ? old('email') : '' }}" required autocomplete="username">
                        </div>
                        <div class="landing-modal__field">
                            <label for="modal-login-password">Password</label>
                            <input id="modal-login-password" type="password" name="password" required autocomplete="current-password">
                        </div>

                        <button type="submit" class="landing-modal__btn-primary">Login</button>
                        <button type="button" class="landing-modal__btn-secondary" data-switch-modal="register">Create account</button>
                        <button type="button" class="landing-modal__btn-secondary" data-switch-modal="track">Track complaint</button>
                    </form>

                    <div class="landing-modal__links">
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>
                </div>

                {{-- Register --}}
                <div id="landing-modal-register" @if(($landingOpenModal ?? '') !== 'register') hidden @endif>
                    <h2 class="landing-modal__title" id="landing-modal-register-title">Create account</h2>
                    <p class="landing-modal__lead">Student registration. Use a valid registration number on file with your school.</p>

                    @if (old('form_context') === 'register' && $errors->any())
                        <div class="landing-modal__error" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="landing-modal-form">
                        @csrf
                        <input type="hidden" name="form_context" value="register">

                        <div class="landing-modal__field">
                            <label for="modal-reg-name">Name</label>
                            <input id="modal-reg-name" type="text" name="name" value="{{ old('form_context') === 'register' ? old('name') : '' }}" required autocomplete="name">
                        </div>
                        <div class="landing-modal__field">
                            <label for="modal-reg-email">Email</label>
                            <input id="modal-reg-email" type="email" name="email" value="{{ old('form_context') === 'register' ? old('email') : '' }}" required autocomplete="email">
                        </div>
                        <div class="landing-modal__field">
                            <label for="landing-reg-number">Registration number</label>
                            <input
                                id="landing-reg-number"
                                type="text"
                                name="registration_number"
                                value="{{ old('form_context') === 'register' ? old('registration_number') : '' }}"
                                placeholder="2022-AG-1234"
                                pattern="[0-9]{4}-[A-Za-z]{2,10}-[0-9]{3,12}"
                                title="Format: YYYY-AG-1234 (e.g. 2022-AG-1234)"
                                required
                                autocomplete="off"
                            >
                            <p class="landing-modal__hint">Format: YYYY-AG-1234 (example: 2022-AG-1234)</p>
                        </div>
                        <div class="landing-modal__field">
                            <label for="modal-reg-course">Course</label>
                            <select id="modal-reg-course" name="course" required>
                                <option value="">Select course</option>
                                <option value="Computer Science" {{ old('form_context') === 'register' && old('course') == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                <option value="Information Technology" {{ old('form_context') === 'register' && old('course') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                <option value="Business Administration" {{ old('form_context') === 'register' && old('course') == 'Business Administration' ? 'selected' : '' }}>Business Administration</option>
                                <option value="Accounting" {{ old('form_context') === 'register' && old('course') == 'Accounting' ? 'selected' : '' }}>Accounting</option>
                                <option value="Engineering" {{ old('form_context') === 'register' && old('course') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                <option value="Education" {{ old('form_context') === 'register' && old('course') == 'Education' ? 'selected' : '' }}>Education</option>
                                <option value="Nursing" {{ old('form_context') === 'register' && old('course') == 'Nursing' ? 'selected' : '' }}>Nursing</option>
                                <option value="Psychology" {{ old('form_context') === 'register' && old('course') == 'Psychology' ? 'selected' : '' }}>Psychology</option>
                                <option value="Marketing" {{ old('form_context') === 'register' && old('course') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="Finance" {{ old('form_context') === 'register' && old('course') == 'Finance' ? 'selected' : '' }}>Finance</option>
                            </select>
                        </div>
                        <div class="landing-modal__field">
                            <label for="modal-reg-semester">Semester</label>
                            <select id="modal-reg-semester" name="year_level" required>
                                <option value="">Select semester</option>
                                @for ($s = 1; $s <= 8; $s++)
                                    <option value="{{ $s }}" {{ old('form_context') === 'register' && (string) old('year_level') === (string) $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="landing-modal__field">
                            <label for="modal-reg-password">Password</label>
                            <input id="modal-reg-password" type="password" name="password" required autocomplete="new-password" minlength="8">
                        </div>
                        <div class="landing-modal__field">
                            <label for="modal-reg-password-confirm">Confirm password</label>
                            <input id="modal-reg-password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" minlength="8">
                        </div>

                        <button type="submit" class="landing-modal__btn-primary">Register</button>
                    </form>

                    <div class="landing-modal__links">
                        <button type="button" class="landing-modal__btn-secondary" data-switch-modal="login">Already have an account? Sign in</button>
                    </div>
                </div>

                {{-- Track --}}
                <div id="landing-modal-track" @if(($landingOpenModal ?? '') !== 'track') hidden @endif>
                    <h2 class="landing-modal__title">Track complaint</h2>
                    <p class="landing-modal__lead">Enter your ticket number (e.g. CMP-001).</p>

                    @if (old('form_context') === 'track' && $errors->has('ticket_number'))
                        <div class="landing-modal__error" role="alert">{{ $errors->first('ticket_number') }}</div>
                    @endif

                    <form id="landing-track-form" method="POST" action="{{ route('track.check') }}">
                        @csrf
                        <input type="hidden" name="form_context" value="track">
                        <div class="landing-modal__field">
                            <label for="modal-track-ticket">Ticket number</label>
                            <input
                                id="modal-track-ticket"
                                type="text"
                                name="ticket_number"
                                value="{{ old('form_context') === 'track' ? old('ticket_number') : '' }}"
                                placeholder="CMP-001"
                                maxlength="32"
                                required
                                autocomplete="off"
                            >
                        </div>
                        <button type="submit" class="landing-modal__btn-primary">Track</button>
                        <button type="button" class="landing-modal__btn-secondary" data-switch-modal="login">Sign in</button>
                        <button type="button" class="landing-modal__btn-secondary" data-switch-modal="register">Create account</button>
                    </form>

                    <div id="landing-track-error" class="landing-modal__error landing-modal__track-error" hidden role="alert"></div>
                    <div id="landing-track-result" class="landing-modal__track-result" hidden></div>
                </div>
            </div>
        </div>
    </div>

    <footer class="landing-footer">
        <div class="landing-container">&copy; {{ date('Y') }} Complaint Hub. All rights reserved.</div>
    </footer>

    <script>
        window.LANDING_MODAL_BOOT = @json([
            'open' => $landingOpenModal,
            'trackCheck' => route('track.check'),
        ]);
    </script>
    <script src="{{ asset('js/landing-mobile-nav.js') }}" defer></script>
    <script src="{{ asset('js/landing-modals.js') }}" defer></script>
</body>
</html>
