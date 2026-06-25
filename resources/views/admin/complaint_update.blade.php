@extends('layouts.app-sidebar')

@section('title', 'Update Complaint Status')

@section('content')
    <div class="form-container">
        <div class="detail-header">
            <div class="header-actions">
                <a href="{{ route('admin.complaint.detail', $complaint->complaint_id) }}" class="back-btn">← Back to Detail</a>
            </div>
        </div>

        <!-- Current Status Summary -->
        <div class="status-summary">
            <h3 class="panel-section-heading panel-section-heading--tight">Current Status</h3>
            <div class="status-grid">
                <div class="status-item">
                    <label>Complaint ID:</label>
                    <span>#{{ $complaint->complaint_id }}</span>
                </div>
                <div class="status-item">
                    <label>Title:</label>
                    <span>{{ $complaint->title }}</span>
                </div>
                <div class="status-item">
                    <label>Current Status:</label>
                    @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                </div>
                <div class="status-item">
                    <label>Priority:</label>
                    @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?? 'medium'])
                </div>
                @if(isset($complaint->assigned_to))
                <div class="status-item">
                    <label>Assigned To:</label>
                    <span>
                        @php $assignee = $complaint->assignedUser; @endphp
                        @if($assignee)
                            {{ $assignee->name ?? $assignee->email }} ({{ $assignee->email }})
                        @else
                            {{ $complaint->assigned_to }}
                        @endif
                    </span>
                </div>
                @endif
                @if(isset($complaint->department))
                <div class="status-item">
                    <label>Department:</label>
                    <span>{{ $complaint->department }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Status Update Form -->
        <div class="status-update-section">
            <h3 class="panel-section-heading panel-section-heading--tight">Update status and outcome</h3>
            <form method="post" action="{{ route('admin.complaint.update', $complaint->complaint_id) }}" class="status-form">
                @csrf
                
                <!-- Status Selection -->
                <div class="form-group">
                    <label for="new_status">New status:</label>
                    <select name="new_status" id="new_status" required>
                        <option value="pending" {{ ($complaint->status == 'pending') ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ ($complaint->status == 'in_progress') ? 'selected' : '' }}>In progress</option>
                        <option value="resolved" {{ ($complaint->status == 'resolved') ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ ($complaint->status == 'closed') ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <!-- Resolution Details (for resolved/closed status) -->
                <div class="form-group resolution-group" id="resolution_group" style="display: none;">
                    <label for="resolution">What was done:</label>
                    <textarea name="resolution" id="resolution" rows="6" placeholder="Briefly explain what was fixed and how it was closed."></textarea>
                </div>

                <!-- Actions Taken -->
                <div class="form-group">
                    <label for="actions_taken">Steps taken:</label>
                    <textarea name="actions_taken" id="actions_taken" rows="4" placeholder="List the main steps you took (visits, calls, repairs, and so on)."></textarea>
                </div>

                <!-- Time Spent -->
                <div class="form-group">
                    <label for="time_spent">Time spent (hours):</label>
                    <input type="number" name="time_spent" id="time_spent" min="0" step="0.5" placeholder="Approximate hours">
                </div>

                <!-- Follow-up Required -->
                <div class="form-group">
                    <label for="follow_up_required">Follow-up needed?</label>
                    <select name="follow_up_required" id="follow_up_required">
                        <option value="no">No</option>
                        <option value="yes">Yes — schedule a follow-up</option>
                        <option value="monitoring">Yes — keep watching</option>
                    </select>
                </div>

                <!-- Follow-up Date (if required) -->
                <div class="form-group follow-up-group" id="follow_up_group" style="display: none;">
                    <label for="follow_up_date">Follow-up date:</label>
                    <input type="date" name="follow_up_date" id="follow_up_date">
                </div>

                <!-- Internal Notes -->
                <div class="form-group">
                    <label for="internal_notes">Internal notes (optional):</label>
                    <textarea name="internal_notes" id="internal_notes" rows="3" placeholder="Notes for your team only."></textarea>
                </div>

                <!-- Notification Options -->
                <div class="notification-section">
                    <h4 class="panel-section-subheading">Notifications</h4>
                    <div class="notification-options">
                        @php
                        $currentUser = auth()->user();
                        $notifyStudentDefault = old('notify_student', $complaint->notify_student ?? true);
                        $notifyAdminDefault = old('notify_admin', true);
                    @endphp

                    <label class="checkbox-label">
                        <input type="checkbox" name="notify_student" value="1" {{ $notifyStudentDefault ? 'checked' : '' }}>
                        <span>Email the student about this update</span>
                    </label>

                    @if ($currentUser?->isStaff())
                        <label class="checkbox-label">
                            <input type="checkbox" name="notify_admin" value="1" {{ $notifyAdminDefault ? 'checked' : '' }}>
                            <span>Email an admin about this update</span>
                        </label>
                    @endif

                    <label class="checkbox-label">
                        <input type="checkbox" name="create_report" value="1">
                        <span>Save a short resolution summary</span>
                    </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="submit" name="action" value="update" class="btn-primary">Save update</button>
                    <button type="submit" name="action" value="save_draft" class="btn-secondary">Save draft</button>
                    <a href="{{ route('admin.complaint.detail', $complaint->complaint_id) }}" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>

        <!-- Status History -->
        <div class="status-history-section">
            <h3 class="panel-section-heading panel-section-heading--tight">Status History</h3>
            <div class="history-timeline">
                @forelse($statusHistory ?? [] as $history)
                    <div class="history-item">
                        <div class="history-date">{{ $history->created_at->format('Y-m-d H:i') }}</div>
                        <div class="history-content">
                            <div class="history-status">
                                @include('partials.complaint-status-badge', ['status' => $history->status ?? 'pending'])
                            </div>
                            @if($history->actions_taken)
                                <div class="history-actions">
                                    <strong>Actions:</strong> {{ $history->actions_taken }}
                                </div>
                            @endif
                            @if($history->resolution)
                                <div class="history-resolution">
                                    <strong>Resolution:</strong> {{ $history->resolution }}
                                </div>
                            @endif
                            <div class="history-author">
                                Updated by: {{ $history->updated_by ?? 'Admin' }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="no-history">No status history available.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Show/hide resolution field based on status
        document.getElementById('new_status').addEventListener('change', function() {
            const resolutionGroup = document.getElementById('resolution_group');
            const followUpGroup = document.getElementById('follow_up_group');
            const followUpRequired = document.getElementById('follow_up_required');
            
            if (this.value === 'resolved' || this.value === 'closed') {
                resolutionGroup.style.display = 'block';
            } else {
                resolutionGroup.style.display = 'none';
            }
            
            // Show/hide follow-up date based on follow-up required
            if (followUpRequired.value !== 'no') {
                followUpGroup.style.display = 'block';
            } else {
                followUpGroup.style.display = 'none';
            }
        });

        // Show/hide follow-up date field
        document.getElementById('follow_up_required').addEventListener('change', function() {
            const followUpGroup = document.getElementById('follow_up_group');
            if (this.value !== 'no') {
                followUpGroup.style.display = 'block';
            } else {
                followUpGroup.style.display = 'none';
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('new_status');
            const resolutionGroup = document.getElementById('resolution_group');
            const followUpRequired = document.getElementById('follow_up_required');
            const followUpGroup = document.getElementById('follow_up_group');
            
            if (statusSelect.value === 'resolved' || statusSelect.value === 'closed') {
                resolutionGroup.style.display = 'block';
            }
            
            if (followUpRequired.value !== 'no') {
                followUpGroup.style.display = 'block';
            }
        });
    </script>
@endpush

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

        .status-summary,
        .status-update-section,
        .status-history-section {
            margin-bottom: 30px;
            padding: 20px;
            background: var(--dashboard-alt);
            border-radius: 6px;
            border: 1px solid var(--dashboard-border);
        }

        .status-summary h3,
        .status-update-section h3,
        .status-history-section h3 {
            margin-bottom: 15px;
            color: var(--form-label);
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .status-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .status-item label {
            font-weight: 600;
            color: var(--form-label);
            font-size: 0.9em;
        }

        .status-item span {
            color: var(--dashboard-text);
            font-size: 1em;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 600;
            color: var(--form-label);
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            padding: 10px 12px;
            background: var(--form-input-bg);
            border: 1px solid var(--form-input-border);
            border-radius: 4px;
            color: var(--color-text-light);
            font-family: inherit;
        }

        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--form-input-focus);
            outline: none;
        }

        .resolution-group,
        .follow-up-group {
            padding: 15px;
            background: var(--form-input-bg);
            border-radius: 4px;
            border: 1px solid var(--form-input-border);
        }

        .notification-section {
            padding: 15px;
            background: var(--form-input-bg);
            border-radius: 4px;
            border: 1px solid var(--form-input-border);
        }

        .notification-section h4 {
            margin-bottom: 15px;
            color: var(--form-label);
        }

        .notification-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: var(--color-text-light);
        }

        .checkbox-label input[type="checkbox"] {
            width: auto;
            margin: 0;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-primary,
        .btn-secondary,
        .btn-cancel {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 1em;
        }

        .btn-primary {
            background: #0d47a1;
            color: #ffffff;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }

        .btn-primary:hover { background: #0069d9; }
        .btn-secondary:hover { background: #d1d5db; }
        .btn-cancel:hover { background: #d1d5db; }

        .history-timeline {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .history-item {
            display: flex;
            gap: 15px;
            padding: 15px;
            background: var(--form-input-bg);
            border-radius: 6px;
            border: 1px solid var(--form-input-border);
        }

        .history-date {
            font-weight: 600;
            color: var(--form-label);
            font-size: 0.9em;
            min-width: 120px;
        }

        .history-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .history-status {
            margin-bottom: 5px;
        }

        .history-actions,
        .history-resolution {
            color: var(--color-text-light);
            font-size: 0.9em;
            line-height: 1.4;
        }

        .history-author {
            color: var(--color-accent-light);
            font-size: 0.8em;
            font-style: italic;
        }

        .no-history {
            color: var(--color-accent-light);
            font-style: italic;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .status-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .history-item {
                flex-direction: column;
                gap: 10px;
            }

            .history-date {
                min-width: auto;
            }
        }
    </style>
@endpush 