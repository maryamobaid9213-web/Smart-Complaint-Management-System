@extends('layouts.app-sidebar')

@section('title', 'Update Status')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container">
        @if (session('success'))
            <p class="admin-page-intro" style="color: #15803d; font-weight: 600;">{{ session('success') }}</p>
        @endif

        <div class="complaints-table-section">
            <table>
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Title</th>
                        <th>Current Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints ?? [] as $complaint)
                        <tr>
                            <td><span class="ticket-number">{{ $complaint->ticket_number ?? ('#' . $complaint->complaint_id) }}</span></td>
                            <td>{{ $complaint->title }}</td>
                            <td>
                                @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                            </td>
                            <td>
                                <a href="{{ route('staff.complaints.edit', $complaint->complaint_id) }}" class="action-btn view-btn" style="padding: 0.35rem 0.75rem;">
                                    Update
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="no-data">No complaints assigned to you yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
