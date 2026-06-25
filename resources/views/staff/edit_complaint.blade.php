@extends('layouts.app-sidebar')

@section('title', 'Update Complaint')

@push('styles')
    @include('admin.partials._admin_table_styles')
    <style>
        .staff-update-wrap {
            max-width: 56rem;
            margin: 0 auto;
        }
        .staff-update-wrap .status-summary,
        .staff-update-wrap .status-update-section,
        .staff-update-wrap .status-history-section {
            margin-bottom: 1.5rem;
            padding: 20px;
            background: var(--dashboard-alt);
            border-radius: 6px;
            border: 1px solid var(--dashboard-border);
        }
        .staff-update-wrap .status-summary h3,
        .staff-update-wrap .status-update-section h3,
        .staff-update-wrap .status-history-section h3 {
            margin-bottom: 15px;
            color: var(--form-label);
        }
        .staff-update-wrap .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .staff-update-wrap .status-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .staff-update-wrap .status-item label {
            font-weight: 600;
            color: var(--form-label);
            font-size: 0.9em;
        }
        .staff-update-wrap .status-item span {
            color: var(--dashboard-text);
            font-size: 1em;
        }
        .staff-update-wrap .status-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .staff-update-wrap .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .staff-update-wrap .form-group label {
            font-weight: 600;
            color: var(--form-label);
        }
        .staff-update-wrap .form-group select,
        .staff-update-wrap .form-group input,
        .staff-update-wrap .form-group textarea {
            padding: 10px 12px;
            background: var(--form-input-bg);
            border: 1px solid var(--form-input-border);
            border-radius: 4px;
            color: var(--color-text-light);
            font-family: inherit;
        }
        .staff-update-wrap .form-group select:focus,
        .staff-update-wrap .form-group input:focus,
        .staff-update-wrap .form-group textarea:focus {
            border-color: var(--form-input-focus);
            outline: none;
        }
        .staff-update-wrap .resolution-group,
        .staff-update-wrap .follow-up-group {
            padding: 15px;
            background: var(--form-input-bg);
            border-radius: 4px;
            border: 1px solid var(--form-input-border);
        }
        .staff-update-wrap .form-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 1.25rem;
        }
        .staff-update-wrap .btn-primary,
        .staff-update-wrap .btn-success,
        .staff-update-wrap .btn-secondary,
        .staff-update-wrap .btn-cancel {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 1em;
            min-width: 120px;
            text-align: center;
        }
        .staff-update-wrap .btn-primary,
        .staff-update-wrap .btn-success {
            background: #0d47a1;
            color: #ffffff;
        }
        .staff-update-wrap .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }
        .staff-update-wrap .btn-cancel {
            background: #e5e7eb;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }
        .staff-update-wrap .btn-success:hover { background: #0069d9; }
        .staff-update-wrap .btn-secondary:hover { background: #d1d5db; }
        .staff-update-wrap .btn-cancel:hover { background: #d1d5db; }
        @media (max-width: 768px) {
            .staff-update-wrap {
                max-width: 100%;
            }
            .staff-update-wrap .status-grid {
                grid-template-columns: 1fr;
            }
            .staff-update-wrap .form-actions {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
    <div class="form-container staff-update-wrap">
        @if ($errors->any())
            <div class="admin-page-intro" style="color: #b91c1c;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                @if(isset($complaint->department))
                <div class="status-item">
                    <label>Department:</label>
                    <span>{{ $complaint->department }}</span>
                </div>
                @endif
                <div class="status-item">
                    <label>Category:</label>
                    <span>{{ ucfirst($complaint->category ?? 'Not set') }}</span>
                </div>
                <div class="status-item">
                    <label>Description:</label>
                    <span>{{ $complaint->description }}</span>
                </div>
            </div>
        </div>

        <!-- Status Update Form -->
        <div class="status-update-section">
            <h3 class="panel-section-heading panel-section-heading--tight">Update status and outcome</h3>
            <form method="POST" action="{{ route('staff.complaints.update', $complaint->complaint_id) }}" class="status-form">
                @csrf

                <!-- Status Selection -->
                <div class="form-group">
                    <label for="status">New status:</label>
                    <select name="status" id="status" required>
                        <option value="pending" {{ old('status', $complaint->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ old('status', $complaint->status) === 'in_progress' ? 'selected' : '' }}>In progress</option>
                        <option value="resolved" {{ old('status', $complaint->status) === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ old('status', $complaint->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <!-- Resolution Details (for resolved status) -->
                <div class="form-group resolution-group" id="resolution_group" style="display: none;">
                    <label for="resolution">What was done:</label>
                    <textarea name="resolution" id="resolution" rows="6" placeholder="Briefly explain what was fixed and how it was closed.">{{ old('resolution', $complaint->resolution) }}</textarea>
                </div>

                <!-- Actions Taken -->
                <div class="form-group">
                    <label for="actions_taken">Steps taken:</label>
                    <textarea name="actions_taken" id="actions_taken" rows="4" placeholder="List the main steps you took (visits, calls, repairs, and so on).">{{ old('actions_taken', $complaint->actions_taken) }}</textarea>
                </div>

                <!-- Time Spent -->
                <div class="form-group">
                    <label for="time_spent">Time spent (hours):</label>
                    <input type="number" name="time_spent" id="time_spent" min="0" step="0.5" placeholder="Approximate hours" value="{{ old('time_spent', $complaint->time_spent) }}">
                </div>

                <!-- Follow-up Required -->
                <div class="form-group">
                    <label for="follow_up_required">Follow-up needed?</label>
                    <select name="follow_up_required" id="follow_up_required">
                        <option value="no" {{ old('follow_up_required', $complaint->follow_up_required) === 'no' ? 'selected' : '' }}>No</option>
                        <option value="yes" {{ old('follow_up_required', $complaint->follow_up_required) === 'yes' ? 'selected' : '' }}>Yes — schedule a follow-up</option>
                        <option value="monitoring" {{ old('follow_up_required', $complaint->follow_up_required) === 'monitoring' ? 'selected' : '' }}>Yes — keep watching</option>
                    </select>
                </div>

                <!-- Follow-up Date (if required) -->
                <div class="form-group follow-up-group" id="follow_up_group" style="display: none;">
                    <label for="follow_up_date">Follow-up date:</label>
                    <input type="date" name="follow_up_date" id="follow_up_date" value="{{ old('follow_up_date', $complaint->follow_up_date) }}">
                </div>

                <!-- Internal Notes -->
                <div class="form-group">
                    <label for="internal_notes">Internal notes (optional):</label>
                    <textarea name="internal_notes" id="internal_notes" rows="3" placeholder="Notes for your team only.">{{ old('internal_notes', $complaint->internal_notes) }}</textarea>
                </div>

                <!-- Notification Options -->
                <div class="notification-section">
                    <h4 class="panel-section-subheading">Notifications</h4>
                    <div class="notification-options">
                        @php
                            $currentUser = auth()->user();
                            $notifyStudentDefault = old('notify_student', true);
                            $notifyAdminDefault = old('notify_admin', true);
                            $showResolutionDefault = old('show_resolution_summary', false);
                        @endphp

                        <label class="checkbox-label">
                            <input type="checkbox" name="notify_student" value="1" {{ $notifyStudentDefault ? 'checked' : '' }}>
                            <span>Email the student about this update</span>
                        </label>

                        @if ($currentUser?->isStaff())
                            <label class="checkbox-label">
                                <input type="checkbox" name="notify_admin" value="1" {{ $notifyAdminDefault ? 'checked' : '' }}>
                                <span>Notify Admin about this update</span>
                            </label>
                        @endif

                        <label class="checkbox-label">
                            <input type="checkbox" name="show_resolution_summary" value="1" {{ $showResolutionDefault ? 'checked' : '' }}>
                            <span>Show Resolution Summary</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="submit" name="action" value="update" class="btn-primary">Save &amp; Update</button>
                    <button type="submit" name="action" value="save_draft" class="btn-secondary">Save Draft</button>
                    <a href="{{ route('staff.dashboard') }}" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Show/hide resolution field based on status
        document.getElementById('status').addEventListener('change', function() {
            const resolutionGroup = document.getElementById('resolution_group');
            const followUpGroup = document.getElementById('follow_up_group');
            const followUpRequired = document.getElementById('follow_up_required');
            
            if (this.value === 'resolved') {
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
            const statusSelect = document.getElementById('status');
            const resolutionGroup = document.getElementById('resolution_group');
            const followUpRequired = document.getElementById('follow_up_required');
            const followUpGroup = document.getElementById('follow_up_group');
            
            if (statusSelect.value === 'resolved') {
                resolutionGroup.style.display = 'block';
            }
            
            if (followUpRequired.value !== 'no') {
                followUpGroup.style.display = 'block';
            }
        });
    </script>
@endpush
