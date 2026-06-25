@extends('layouts.auth')

@section('title', 'Track complaint — Complaint Hub')

@section('content')
    <div class="guest-card">
        <h1 class="guest-card__title">Track complaint</h1>
        <p class="guest-card__lead">Enter your ticket number to see the latest status.</p>

        <form method="POST" action="{{ route('track.check') }}" class="guest-form">
            @csrf
            <div class="mb-3">
                <label for="ticket_number" class="form-label">Ticket number</label>
                <input
                    type="text"
                    class="form-control"
                    id="ticket_number"
                    name="ticket_number"
                    value="{{ old('ticket_number') }}"
                    placeholder="e.g. CMP-001"
                    autocomplete="off"
                    maxlength="32"
                    required
                >
            </div>
            <button type="submit" class="guest-btn-primary">Track</button>
        </form>

        @error('ticket_number')
            <div class="alert alert-warning small mt-3 mb-0 py-2" role="alert">{{ $message }}</div>
        @enderror
    </div>

    @if (!empty($complaint))
        <div class="guest-card">
            <h2 class="h6 text-uppercase text-secondary text-center fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 0.08em;">Complaint status</h2>
            <dl class="mb-0">
                <div class="mb-3">
                    <dt class="track-result__label">Ticket number</dt>
                    <dd class="track-result__value"><span class="track-ticket">{{ $complaint->ticket_number }}</span></dd>
                </div>
                <div class="mb-3">
                    <dt class="track-result__label">Title</dt>
                    <dd class="track-result__value">{{ $complaint->title }}</dd>
                </div>
                <div class="mb-3">
                    <dt class="track-result__label">Status</dt>
                    <dd class="track-result__value">
                        @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                    </dd>
                </div>
                <div class="mb-3">
                    <dt class="track-result__label">Priority</dt>
                    <dd class="track-result__value">
                        @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?? 'medium'])
                    </dd>
                </div>
                <div class="mb-3">
                    <dt class="track-result__label">Category</dt>
                    <dd class="track-result__value">{{ $complaint->category }}</dd>
                </div>
                <div class="mb-0">
                    <dt class="track-result__label">Submitted</dt>
                    <dd class="track-result__value">{{ $complaint->created_at?->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>
        </div>
    @endif

    <div class="guest-links guest-links--bare">
        <p class="mb-0"><a href="{{ url('/') }}">Back to home</a> · <a href="{{ route('login') }}">Login</a> · <a href="{{ route('register') }}">Register</a></p>
    </div>
@endsection
