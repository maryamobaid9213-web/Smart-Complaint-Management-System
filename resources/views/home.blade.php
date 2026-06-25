{{-- Developed by Maryam --}}
@extends('layouts.app-sidebar')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/dashboard.css') }}">
    <style>
        .student-home-dashboard .student-home__notifications-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .student-home-dashboard .student-home__notifications-link {
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        html.theme-light .student-home-dashboard .student-home__notifications-link,
        html[data-theme="light"] .student-home-dashboard .student-home__notifications-link {
            color: #0d47a1;
        }

        html.theme-dark .student-home-dashboard .student-home__notifications-link,
        html[data-theme="dark"] .student-home-dashboard .student-home__notifications-link {
            color: #93c5fd;
        }

        .student-home-dashboard .admin-notifications__title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
        }

        html.theme-light .student-home-dashboard .admin-notifications__title,
        html[data-theme="light"] .student-home-dashboard .admin-notifications__title {
            color: #0f172a;
        }

        html.theme-dark .student-home-dashboard .admin-notifications__title,
        html[data-theme="dark"] .student-home-dashboard .admin-notifications__title {
            color: #f9fafb;
        }

        .student-home-dashboard .notification-item {
            padding: 0.65rem 0.75rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.9rem;
            color: #334155;
            line-height: 1.45;
        }

        .student-home-dashboard .notification-item--unread {
            font-weight: 700;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        html.theme-dark .student-home-dashboard .notification-item,
        html[data-theme="dark"] .student-home-dashboard .notification-item {
            background: #1f2937;
            border-color: #374151;
            color: #e5e7eb;
        }

        html.theme-dark .student-home-dashboard .notification-item--unread,
        html[data-theme="dark"] .student-home-dashboard .notification-item--unread {
            background: #1e3a5f;
            border-color: #3b82f6;
        }

        .student-home-dashboard .admin-notifications__empty {
            margin: 0;
            font-size: 0.9rem;
            color: #64748b;
            text-align: center;
        }

        html.theme-dark .student-home-dashboard .admin-notifications__empty,
        html[data-theme="dark"] .student-home-dashboard .admin-notifications__empty {
            color: #94a3b8;
        }
    </style>
@endpush

@section('content')
    <div class="form-container student-home-dashboard">
        @auth
            @if(auth()->user()->isStudent())
                <header class="student-home__welcome-card">
                    <h1 class="student-home__welcome-title">Welcome back, {{ Auth::user()->name }}</h1>
                    <p class="student-home__welcome-subtitle">Here is an overview of your complaints.</p>
                </header>

                @include('student.dashboard', ['dashboardMetrics' => $dashboardMetrics ?? []])

                <section class="student-home__notifications-card admin-notifications" aria-labelledby="student-notifications-heading">
                    <div class="student-home__notifications-head">
                        <h2 id="student-notifications-heading" class="admin-notifications__title">Notifications</h2>
                        <a href="{{ route('student.notifications') }}" class="student-home__notifications-link">View all</a>
                    </div>
                    @forelse(($notifications ?? collect())->take(4) as $note)
                        <div class="notification-item {{ $note->is_read ? '' : 'notification-item--unread' }}">
                            {{ $note->message }}
                        </div>
                    @empty
                        <p class="admin-notifications__empty">No new notifications</p>
                    @endforelse
                </section>
            @endif
        @endauth
    </div>
@endsection
