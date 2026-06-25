@extends('layouts.app-sidebar')

@section('title', 'Notifications')

@push('styles')
    <style>
        .staff-notifications-page .notification-item {
            display: block;
            padding: 0.65rem 0.75rem; margin-bottom: 0.5rem; border-radius: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.9rem; color: #334155;
            text-decoration: none;
        }
        .staff-notifications-page .notification-item--unread { font-weight: 700; }
        .staff-notifications-page .notification-item--read { opacity: 0.7; }
        .staff-notifications-page__empty { text-align: center; color: #64748b; }
    </style>
@endpush

@section('content')
    <div class="form-container staff-notifications-page">
        <h2 class="panel-section-heading panel-section-heading--h2 panel-section-heading--tight">Notifications</h2>
        @forelse ($notifications as $n)
            <a href="{{ route('notifications.open', $n->id) }}"
               class="notification-item {{ $n->is_read ? 'notification-item--read' : 'notification-item--unread' }}">
                <div class="notification-text">{{ $n->message }}</div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 0.25rem;">{{ $n->created_at?->format('Y-m-d H:i') }}</div>
            </a>
        @empty
            <p class="staff-notifications-page__empty">No notifications yet.</p>
        @endforelse
    </div>
@endsection
