@extends('layouts.app-sidebar')

@section('title', 'Assigned Complaints')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container">
        @if (session('success'))
            <p class="admin-page-intro" style="color: #15803d; font-weight: 600;">{{ session('success') }}</p>
        @endif

        @include('staff.partials.assigned-complaints-table', ['complaints' => $complaints ?? collect()])
    </div>
@endsection
