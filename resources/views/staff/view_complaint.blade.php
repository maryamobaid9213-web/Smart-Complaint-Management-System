@extends('layouts.app-sidebar')

@section('title', 'View Complaint')

@push('styles')
    @include('admin.partials._admin_table_styles')
    <style>
        .staff-view-wrap {
            max-width: 44rem;
            margin: 0 auto;
        }
        .staff-view-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem 1.25rem 1.1rem;
            background: #ffffff;
        }
        html.theme-dark .staff-view-card,
        html[data-theme="dark"] .staff-view-card {
            background: #1f2937;
            border-color: #334155;
        }
        .staff-view-grid {
            display: grid;
            gap: 0.9rem;
        }
        .staff-view-item__label {
            display: block;
            margin-bottom: 0.2rem;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }
        html.theme-dark .staff-view-item__label,
        html[data-theme="dark"] .staff-view-item__label {
            color: #94a3b8;
        }
        .staff-view-actions {
            margin-top: 1rem;
        }
    </style>
@endpush

@section('content')
    <div class="form-container staff-view-wrap">
        <div class="staff-view-card">
            <div class="staff-view-grid">
                <div>
                    <span class="staff-view-item__label">Title</span>
                    <div>{{ $complaint->title }}</div>
                </div>
                <div>
                    <span class="staff-view-item__label">Category</span>
                    <div>{{ ucfirst($complaint->category ?? 'Not set') }}</div>
                </div>
                <div>
                    <span class="staff-view-item__label">Description</span>
                    <div>{{ $complaint->description }}</div>
                </div>
                <div>
                    <span class="staff-view-item__label">Status</span>
                    <div>
                        @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                    </div>
                </div>
                <div>
                    <span class="staff-view-item__label">Created Date</span>
                    <div>{{ $complaint->created_at?->format('Y-m-d H:i') }}</div>
                </div>
            </div>

            <div class="staff-view-actions">
                <a href="{{ route('staff.assigned') }}" class="action-btn view-btn">Back to Assigned Complaints</a>
            </div>
        </div>
    </div>
@endsection
