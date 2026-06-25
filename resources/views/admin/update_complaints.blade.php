@extends('layouts.app-sidebar')

@section('title', 'Update Status')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container">
        <p class="admin-page-intro">Pick a complaint to open the status update form (same workflow as before).</p>

        @include('admin.partials.complaint_filters', ['formAction' => route('admin.update')])

        <div class="complaints-table-section">
            <h3>Complaints</h3>
            <table>
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Title</th>
                        <th>Student ID</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints ?? [] as $complaint)
                        <tr>
                            <td><span class="ticket-number">{{ $complaint->ticket_number ?? ('#' . $complaint->complaint_id) }}</span></td>
                            <td>{{ $complaint->title }}</td>
                            <td>{{ $complaint->student_id }}</td>
                            <td>
                                @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                            </td>
                            <td>
                                <a href="{{ route('admin.complaint.update', $complaint->complaint_id) }}" class="action-btn update-btn">Update status</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="no-data">No complaints found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
