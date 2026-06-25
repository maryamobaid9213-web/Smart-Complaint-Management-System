@extends('layouts.app-sidebar')

@section('title', 'My Profile')

@push('styles')
    @include('admin.partials._admin_table_styles')
    <style>
        .staff-profile-wrap {
            max-width: 38rem;
            margin: 0 auto;
        }
        .profile-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem;
            background: #ffffff;
        }
        html.theme-dark .profile-card,
        html[data-theme="dark"] .profile-card {
            background: #1f2937;
            border-color: #334155;
        }
        .profile-info p {
            margin: 0.45rem 0;
        }
    </style>
@endpush

@section('content')
    <div class="form-container staff-profile-wrap">
        @if (session('success'))
            <p class="admin-page-intro" style="color: #15803d; font-weight: 600;">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="admin-page-intro" style="color: #b91c1c;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="profile-card">
            @include('partials.profile-picture-upload', [
                'updateUrl' => route('staff.profile.avatar'),
                'deleteUrl' => route('profile.picture.delete'),
                'imageUrl' => $user->profile_image_url,
                'initials' => $user->initials,
            ])

            <div class="profile-info" style="margin-top: 1.25rem;">
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Role:</strong> Staff</p>
            </div>
        </div>
    </div>
@endsection
