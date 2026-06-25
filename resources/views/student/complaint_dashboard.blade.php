{{-- Developed by Maryam --}}
@extends('layouts.app-sidebar')

@section('title', 'My Complaints')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/student-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student/dashboard.css') }}">
@endpush

@section('content')
    <div class="form-container">
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @auth
            @if(auth()->user()->isStudent())
                <p>Registration number: <strong>{{ auth()->user()->student_id }}</strong></p>
            @endif
        @else
            @if(empty($studentId))
                <form method="get" action="{{ route('complaints.index') }}">
                    <label for="student_id">Enter Student ID:</label>
                    <input type="text" name="student_id" id="student_id" required>
                    <button type="submit">Go</button>
                </form>
                @php return; @endphp
            @endif
        @endauth

        <div class="add-complaint">
            @auth
                <a href="{{ route('complaints.create') }}">+ File New Complaint</a>
            @else
                <a href="{{ route('complaints.create') }}?student_id={{ $studentId }}">+ File New Complaint</a>
            @endauth
        </div>

        @if(!empty($studentId) || auth()->check())
            <div class="filter-container">
                <h3 class="panel-section-heading panel-section-heading--tight">Filter Complaints</h3>
                <form method="GET" action="{{ route('complaints.index') }}" class="filter-form">
                    @if(!auth()->check() && !empty($studentId))
                        <input type="hidden" name="student_id" value="{{ $studentId }}">
                    @endif

                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="status">Status:</label>
                            <select name="status" id="status">
                                <option value="">All statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In progress</option>
                                <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="category">Category:</label>
                            <select name="category" id="category">
                                <option value="">All Categories</option>
                                <option value="Academic" {{ request('category') == 'Academic' ? 'selected' : '' }}>Academic</option>
                                <option value="Facilities" {{ request('category') == 'Facilities' ? 'selected' : '' }}>Facilities</option>
                                <option value="IT" {{ request('category') == 'IT' ? 'selected' : '' }}>IT Services</option>
                                <option value="Security" {{ request('category') == 'Security' ? 'selected' : '' }}>Security</option>
                                <option value="Food Services" {{ request('category') == 'Food Services' ? 'selected' : '' }}>Food Services</option>
                                <option value="Maintenance" {{ request('category') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="Other" {{ request('category') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="priority">Priority:</label>
                            <select name="priority" id="priority">
                                <option value="">All Priorities</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>
                    </div>

                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="date_from">From Date:</label>
                            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}">
                        </div>

                        <div class="filter-group">
                            <label for="date_to">To Date:</label>
                            <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}">
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">Apply Filters</button>
                        <a href="{{ route('complaints.index') }}{{ !auth()->check() && !empty($studentId) ? '?student_id=' . $studentId : '' }}" class="btn-clear">Reset</a>
                    </div>
                </form>
            </div>
        @endif

        @if(!empty($studentId) || auth()->check())
            <h3 class="panel-section-heading">My complaints</h3>
            <table>
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date sent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($complaints as $complaint)
                        <tr class="clickable-row" data-href="/complaints/{{ $complaint->complaint_id }}{{ auth()->check() ? '' : '?student_id=' . $studentId }}">
                            <td><span class="ticket-number">{{ $complaint->ticket_number ?? '—' }}</span></td>
                            <td>{{ $complaint->title }}</td>
                            <td>{{ ucfirst($complaint->category) }}</td>
                            <td>
                                @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?? 'medium'])
                            </td>
                            <td>
                                @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                            </td>
                            <td>{{ $complaint->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="no-data">No complaints yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.clickable-row').forEach(function (row) {
                row.addEventListener('click', function () {
                    window.location = this.dataset.href;
                });
                row.style.cursor = 'pointer';
            });
        });
    </script>
@endpush
