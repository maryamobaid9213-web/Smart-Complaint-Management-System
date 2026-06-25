@extends('layouts.auth')

@section('title', 'Login — Complaint Hub')

@section('content')
    <div class="guest-card">
        <h1 class="guest-card__title">Sign in</h1>
        <p class="guest-card__lead">Use your email and password to continue.</p>

        @if (session('success'))
            <div class="alert alert-success py-2 small" role="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="guest-form">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            </div>

            <button type="submit" class="guest-btn-primary">Login</button>
        </form>

        <div class="guest-links">
            <p><a href="{{ route('register') }}">Create an account</a></p>
            <p><a href="{{ route('password.request') }}">Forgot password?</a></p>
            <p><a href="{{ route('track') }}">Track a complaint</a></p>
        </div>
    </div>
@endsection
