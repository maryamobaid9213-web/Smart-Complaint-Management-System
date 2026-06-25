@extends('layouts.auth')

@section('title', 'Reset password — Complaint Hub')

@section('content')
    <div class="guest-card">
        <h1 class="guest-card__title">Reset password</h1>
        <p class="guest-card__lead">Enter your email and choose a new password.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.reset.submit') }}" class="guest-form">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">New password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password" minlength="8">
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm new password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" minlength="8">
            </div>
            <button type="submit" class="guest-btn-primary">Reset password</button>
        </form>

        <div class="guest-links">
            <p class="mb-0"><a href="{{ route('login') }}">Back to sign in</a></p>
        </div>
    </div>
@endsection
