@extends('layouts.app-sidebar')

@section('title', 'Complaint Detail')

@section('content')
    <div class="form-container">
        <div class="detail-header">
            <div class="header-actions">
                <a href="{{ route('admin.manage') }}" class="back-btn">← Back to complaints</a>
                <a href="{{ route('admin.complaint.assign', $complaint->complaint_id) }}" class="action-btn assign-btn">Assign</a>
                <a href="{{ route('admin.complaint.update', $complaint->complaint_id) }}" class="action-btn update-btn">Update Status</a>
            </div>
        </div>

        <!-- Complaint Information -->
        <div class="complaint-info-section">
            <h3>Complaint Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Ticket:</label>
                    <span class="ticket-number">{{ $complaint->ticket_number ?? '—' }}</span>
                </div>
                <div class="info-item">
                    <label>Complaint ID:</label>
                    <span>#{{ $complaint->complaint_id }}</span>
                </div>
                <div class="info-item">
                    <label>Student ID:</label>
                    <span>{{ $complaint->student_id }}</span>
                </div>
                <div class="info-item">
                    <label>Title:</label>
                    <span>{{ $complaint->title }}</span>
                </div>
                <div class="info-item">
                    <label>Category:</label>
                    <span class="category-badge">{{ ucfirst($complaint->category) }}</span>
                </div>
                <div class="info-item">
                    <label>Priority:</label>
                    @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?? 'medium'])
                </div>
                <div class="info-item">
                    <label>Status:</label>
                    @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                </div>
                <div class="info-item">
                    <label>Submitted:</label>
                    <span>{{ $complaint->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="info-item">
                    <label>Last Updated:</label>
                    <span>{{ $complaint->updated_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Complaint Description -->
        <div class="complaint-description-section">
            <h3>Description</h3>
            <div class="description-content">
                {{ $complaint->description }}
            </div>
        </div>

        <!-- Complaint Images -->
        @if($complaint->image_path)
        <div class="complaint-images-section">
            <h3>Attached Images</h3>
            <div class="image-gallery">
                <div class="image-item">
                    <img src="{{ asset('storage/' . $complaint->image_path) }}" alt="Complaint Image" class="complaint-image">
                    <div class="image-actions">
                        <a href="{{ asset('storage/' . $complaint->image_path) }}" target="_blank" class="view-full-btn">View Full Size</a>
                        <a href="{{ asset('storage/' . $complaint->image_path) }}" download class="download-btn">Download</a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Assignment Information -->
        @if(isset($complaint->assigned_to) || isset($complaint->department))
        <div class="assignment-section">
            <h3>Assignment Information</h3>
            <div class="info-grid">
                @if(isset($complaint->assigned_to))
                <div class="info-item">
                    <label>Assigned To:</label>
                    <span>
                        @php
                            $assignee = $complaint->assignedUser;
                        @endphp
                        @if($assignee)
                            {{ $assignee->name ?? $assignee->email }} ({{ $assignee->email }})
                        @else
                            {{ $complaint->assigned_to }}
                        @endif
                    </span>
                </div>
                @endif
                @if(isset($complaint->department))
                <div class="info-item">
                    <label>Department:</label>
                    <span>{{ $complaint->department }}</span>
                </div>
                @endif
                @if(isset($complaint->assigned_at))
                <div class="info-item">
                    <label>Assigned Date:</label>
                    <span>{{ $complaint->assigned_at->format('Y-m-d H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Resolution Information -->
        @if(isset($complaint->resolution) || isset($complaint->resolved_at))
        <div class="resolution-section">
            <h3>Resolution Information</h3>
            <div class="info-grid">
                @if(isset($complaint->resolved_at))
                <div class="info-item">
                    <label>Resolved Date:</label>
                    <span>{{ $complaint->resolved_at->format('Y-m-d H:i') }}</span>
                </div>
                @endif
                @if(isset($complaint->resolution))
                <div class="info-item full-width">
                    <label>Resolution Details:</label>
                    <div class="resolution-content">
                        {{ $complaint->resolution }}
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

    </div>
@endsection

@push('styles')
    <style>
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .back-btn {
            background: #e5e7eb;
            color: #1f2937;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #d1d5db;
        }

        .back-btn:hover {
            background: #d1d5db;
        }

        .complaint-info-section,
        .complaint-description-section,
        .complaint-images-section,
        .assignment-section,
        .resolution-section {
            margin-bottom: 30px;
            padding: 20px;
            background: var(--dashboard-alt);
            border-radius: 6px;
            border: 1px solid var(--dashboard-border);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
        }

        .info-item label {
            font-weight: 600;
            color: var(--form-label);
            font-size: 0.9em;
        }

        .info-item span {
            color: var(--dashboard-text);
            font-size: 1em;
        }

        .category-badge {
            display: inline-block;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            font-size: 0.78em;
            font-weight: 600;
            width: fit-content;
            border: 1px solid transparent;
            background: #6c757d;
            color: white;
        }

        .description-content,
        .resolution-content {
            background: var(--form-input-bg);
            padding: 15px;
            border-radius: 4px;
            border: 1px solid var(--form-input-border);
            color: var(--color-text-light);
            white-space: pre-wrap;
            line-height: 1.5;
        }

        .image-gallery {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .image-item {
            background: var(--form-input-bg);
            padding: 15px;
            border-radius: 6px;
            border: 1px solid var(--form-input-border);
        }

        .complaint-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .image-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .view-full-btn,
        .download-btn {
            background: #e5e7eb;
            color: #1f2937;
            padding: 8px 12px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.8em;
            font-weight: 600;
            border: 1px solid #d1d5db;
        }

        .view-full-btn:hover,
        .download-btn:hover {
            background: #d1d5db;
        }

        .action-btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 600;
        }

        .assign-btn { background: #28a745; color: #ffffff; }
        .update-btn { background: #e5e7eb; color: #1f2937; border: 1px solid #d1d5db; }

        .action-btn:hover {
            opacity: 0.8;
        }

        .ticket-number {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush 