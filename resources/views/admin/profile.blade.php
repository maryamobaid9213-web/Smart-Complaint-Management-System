@extends('layouts.app-sidebar')

@section('title', 'Admin Profile')

@push('styles')
    <style>
        .admin-profile-wrap { max-width: 42rem; margin: 0 auto; }
        .admin-profile-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            padding: 1.25rem;
        }
        html.theme-dark .admin-profile-card,
        html[data-theme="dark"] .admin-profile-card {
            background: #1f2937;
            border-color: #334155;
        }
    </style>
@endpush

@section('content')
    <div class="form-container admin-profile-wrap">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="admin-profile-card">
            @include('partials.profile-picture-upload', [
                'updateUrl' => route('admin.profile.avatar'),
                'deleteUrl' => route('profile.picture.delete'),
                'imageUrl' => $user->profile_image_url,
                'initials' => $user->initials,
            ])

            <hr style="margin: 1.25rem 0; border: 0; border-top: 1px solid #e2e8f0;">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> Admin</p>
            <p><a href="{{ route('admin.settings') }}">Open Settings</a></p>
        </div>
    </div>
@endsection
