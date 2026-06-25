@extends('layouts.app-sidebar')

@section('title', 'Manage Complaints')

@push('styles')
    @include('admin.partials._admin_table_styles')
@endpush

@section('content')
    <div class="form-container">
        <p class="admin-page-intro">Filter and open complaints. Actions use the same screens as before.</p>

        @include('admin.partials.complaint_filters', ['formAction' => route('admin.manage')])

        <div class="complaints-table-section">
            <h3 class="panel-section-heading">All complaints</h3>
            <table>
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Title</th>
                        <th>Student ID</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date sent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints ?? [] as $complaint)
                        <tr>
                            <td><span class="ticket-number">{{ $complaint->ticket_number ?? ('#' . ($complaint->complaint_id ?? $complaint->id)) }}</span></td>
                            <td>{{ $complaint->title }}</td>
                            <td>{{ $complaint->student_id }}</td>
                            <td>{{ ucfirst($complaint->category) }}</td>
                            <td>
                                @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?? 'medium'])
                            </td>
                            <td>
                                @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                            </td>
                            <td>{{ $complaint->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.complaint.detail', $complaint->complaint_id) }}" class="action-btn view-btn">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="no-data">No complaints found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if (method_exists($complaints, 'links'))
                <div class="table-pagination-wrap">
                  {{ $complaints->links('pagination::bootstrap-4') }}
                  
                </div>
            @endif
        </div>
    </div>
@endsection
