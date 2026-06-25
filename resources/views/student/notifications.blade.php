@extends('layouts.app-sidebar')

@section('title', 'Notifications')

@push('styles')
    <style>
        body.sidebar-shell .app-main .form-container.student-notifications-page {
            max-width: min(100%, 40rem);
            margin-left: auto;
            margin-right: auto;
        }

        .student-notifications-page .notification-item {
            display: block;
            padding: 0.65rem 0.75rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.9rem;
            color: #334155;
            line-height: 1.45;
            text-decoration: none;
        }

        .student-notifications-page .notification-item--unread {
            font-weight: 700;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .student-notifications-page .notification-item--read {
            opacity: 0.7;
        }

        html.theme-dark .student-notifications-page .notification-item,
        html[data-theme="dark"] .student-notifications-page .notification-item {
            background: #1f2937;
            border-color: #374151;
            color: #e5e7eb;
        }

        html.theme-dark .student-notifications-page .notification-item--unread,
        html[data-theme="dark"] .student-notifications-page .notification-item--unread {
            background: #1e3a5f;
            border-color: #3b82f6;
        }

        .student-notifications-page__empty {
            margin: 0;
            font-size: 0.95rem;
            color: #64748b;
            text-align: center;
        }

        .student-notifications-page__footer {
            text-align: center;
            margin-top: 1.25rem;
        }
    </style>
@endpush

@section('content')
    <div class="form-container student-notifications-page">
        <h2 class="panel-section-heading panel-section-heading--h2 panel-section-heading--tight">Notifications</h2>
        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @forelse(($notifications ?? collect()) as $note)
            <a href="{{ route('notifications.open', $note->id) }}"
               class="notification-item {{ $note->is_read ? 'notification-item--read' : 'notification-item--unread' }}">
                <div class="notification-text">{{ $note->message }}</div>
            </a>
        @empty
            <p class="student-notifications-page__empty">No notifications</p>
        @endforelse

        <p class="student-notifications-page__footer">
            <a href="{{ route('dashboard') }}" class="admin-muted-link">&larr; Back to Dashboard</a>
        </p>
    </div>
@endsection
