@extends('layouts.app-sidebar')

@section('title', 'Assign Complaint')

@section('content')
    <div class="form-container">
        <div class="detail-header">
            <div class="header-actions">
                <a href="{{ route('admin.complaint.detail', $complaint->complaint_id) }}" class="back-btn">← Back to Detail</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="admin-page-intro" style="color: #b91c1c; margin-bottom: 1rem;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Complaint Summary -->
        <div class="complaint-summary">
            <h3 class="panel-section-heading panel-section-heading--tight">Complaint Summary</h3>
            <div class="summary-grid">
                <div class="summary-item">
                    <label>ID:</label>
                    <span>#{{ $complaint->complaint_id }}</span>
                </div>
                <div class="summary-item">
                    <label>Complaint Title:</label>
                    <span>{{ $complaint->title ?: 'Not set' }}</span>
                </div>
                <div class="summary-item">
                    <label>Category:</label>
                    <span class="category-badge">{{ ucfirst($complaint->category ?: 'Not set') }}</span>
                </div>
                <div class="summary-item">
                    <label>Description:</label>
                    <span>{{ $complaint->description ?: 'No description provided.' }}</span>
                </div>
                <div class="summary-item">
                    <label>Priority:</label>
                    @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?: 'medium'])
                </div>
                <div class="summary-item">
                    <label>Department:</label>
                    <span>{{ $complaint->department ?: 'Not assigned yet' }}</span>
                </div>
                <div class="summary-item">
                    <label>Status:</label>
                    @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                </div>
            </div>
        </div>

        <div class="ai-analysis-section">
            <h3 class="panel-section-heading panel-section-heading--tight">Suggestions (from title and text)</h3>

            <div class="analysis-block">
                <h4>Words we noticed</h4>
                @if(!empty($detectedKeywords))
                    <div class="keywords-list">
                        @foreach($detectedKeywords as $keyword)
                            <span class="keyword-tag">{{ $keyword }}</span>
                        @endforeach
                    </div>
                    <p class="analysis-note">Words found: {{ implode(', ', $detectedKeywords) }}</p>
                @else
                    <p class="analysis-note">No keywords to show.</p>
                @endif
            </div>

            <div class="analysis-block">
                <h4>Suggested category</h4>
                <div class="category-match">
                    <div class="match-item">
                        <span class="match-label">Suggested category:</span>
                        <span class="match-value">{{ $detectedCategory }}</span>
                        <span class="confidence">How sure we are: {{ $confidence }}</span>
                    </div>
                </div>
            </div>

            <div class="analysis-block">
                <h4>Similar complaints</h4>
                @if($duplicateComplaints->isNotEmpty())
                    <div class="duplicate-warning">
                        <span class="warning-icon">⚠️</span>
                        <span>These complaints have a similar title.</span>
                    </div>
                    <div class="duplicate-list">
                        @foreach($duplicateComplaints as $duplicate)
                            <div class="duplicate-item">
                                <span>ID: #{{ $duplicate->complaint_id }}</span>
                                <span>{{ $duplicate->title }}</span>
                                <span class="similarity">Same title pattern</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-duplicate">
                        <span class="check-icon">✅</span>
                        <span>No similar complaints found.</span>
                    </div>
                @endif
            </div>

            <div class="analysis-block">
                <h4>Suggested priority</h4>
                <div class="priority-assessment">
                    <div class="priority-item">
                        <span class="priority-label">Suggested priority:</span>
                        <span class="priority-value priority-{{ $recommendedPriority }}">
                            {{ ucfirst($recommendedPriority) }}
                        </span>
                    </div>
                    <div class="priority-reason">
                        <span class="reason-label">Why:</span>
                        <span class="reason-text">{{ $priorityReason }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignment Form -->
        <div class="assignment-form-section">
            <h3 class="panel-section-heading panel-section-heading--tight"><strong>Assign complaint</strong></h3>
            <form method="post" action="{{ route('admin.complaint.assign', $complaint->complaint_id) }}" class="assignment-form">
                @csrf
                
                <!-- Department Assignment -->
                <div class="form-group">
                    <label for="department">Department:</label>
                    <select name="department" id="department" required>
                        <option value="">Select Department</option>
                        <option value="facilities" {{ ($complaint->category == 'facility') ? 'selected' : '' }}>Facilities Management</option>
                        <option value="academic">Academic Affairs</option>
                        <option value="security">Campus Security</option>
                        <option value="it">IT Services</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="student_services">Student Services</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <!-- Staff Assignment -->
                <div class="form-group">
                    <label for="assigned_to"><strong>Staff member</strong></label>
                    <select name="assigned_to" id="assigned_to" required>
                        <option value="">Select staff</option>
                        @forelse($staffMembers ?? [] as $staffUser)
                            <option value="{{ $staffUser->id }}" {{ (string) old('assigned_to', $complaint->assigned_to) === (string) $staffUser->id ? 'selected' : '' }}>
                                {{ $staffUser->staff_assign_option_label }}
                            </option>
                        @empty
                            <option value="" disabled>No staff yet. Add people under Manage Staff.</option>
                        @endforelse
                    </select>
                    @error('assigned_to')
                        <p style="margin: 0.35rem 0 0; color: #dc2626; font-size: 0.85rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Priority Override -->
                <div class="form-group">
                    <label for="priority">Priority:</label>
                    <select name="priority" id="priority" required>
                        <option value="low" {{ ($complaint->priority == 'low') ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ ($complaint->priority == 'medium' || !$complaint->priority) ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ ($complaint->priority == 'high') ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <!-- Status Update -->
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select name="status" id="status" required>
                        <option value="pending" {{ ($complaint->status == 'pending') ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ ($complaint->status == 'in_progress') ? 'selected' : '' }}>In progress</option>
                        <option value="resolved" {{ ($complaint->status == 'resolved') ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ ($complaint->status == 'closed') ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <!-- Assignment Notes -->
                <div class="form-group">
                    <label for="assignment_notes">Notes for staff:</label>
                    <textarea name="assignment_notes" id="assignment_notes" rows="4" placeholder="Add any notes the staff should see..."></textarea>
                </div>

                <!-- Auto-assignment Options -->
                <div class="auto-assignment-section">
                    <h4>Options</h4>
                    <div class="auto-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="auto_assign" value="1" checked>
                            <span>Use suggestions above as a guide only</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="notify_staff" value="1" checked>
                            <span>Notify the staff member</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <button type="submit" name="action" value="assign" class="btn-success">Assign Complaint</button>
                    <button type="submit" name="action" value="reject" class="btn-danger">Close as invalid</button>
                    <a href="{{ route('admin.complaint.detail', $complaint->complaint_id) }}" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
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

        .complaint-summary,
        .ai-analysis-section,
        .assignment-form-section {
            margin-bottom: 30px;
            padding: 20px;
            background: var(--dashboard-alt);
            border-radius: 6px;
            border: 1px solid var(--dashboard-border);
        }

        .complaint-summary h3,
        .ai-analysis-section h3,
        .assignment-form-section h3 {
            margin-bottom: 15px;
            color: var(--form-label);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .summary-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .summary-item label {
            font-weight: 600;
            color: var(--form-label);
            font-size: 0.9em;
        }

        .summary-item span {
            color: var(--dashboard-text);
            font-size: 1em;
        }

        .category-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: 600;
            width: fit-content;
            background: #6c757d;
            color: white;
        }

        .analysis-block {
            margin-bottom: 20px;
            padding: 15px;
            background: var(--form-input-bg);
            border-radius: 4px;
            border: 1px solid var(--form-input-border);
        }

        .analysis-block h4 {
            margin-bottom: 10px;
            color: var(--form-label);
            font-size: 1em;
        }

        .keywords-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .keyword-tag {
            background: var(--mc-purple);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .analysis-note {
            color: var(--color-accent-light);
            font-size: 0.9em;
            margin: 0;
        }

        .category-match,
        .priority-assessment {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .match-item,
        .priority-item {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .match-label,
        .priority-label,
        .reason-label {
            font-weight: 600;
            color: var(--form-label);
            font-size: 0.9em;
        }

        .match-value,
        .priority-value {
            font-weight: 600;
            color: var(--color-text-light);
        }

        .confidence {
            color: var(--color-accent-light);
            font-size: 0.8em;
        }

        .priority-value.priority-low { color: #28a745; }
        .priority-value.priority-medium { color: #ffc107; }
        .priority-value.priority-high { color: #dc3545; }

        .duplicate-warning,
        .no-duplicate {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .duplicate-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .no-duplicate {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .duplicate-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .duplicate-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            background: var(--form-input-bg);
            border-radius: 4px;
            font-size: 0.9em;
            flex-wrap: wrap;
            gap: 10px;
        }

        .similarity {
            color: var(--color-accent-light);
            font-size: 0.8em;
        }

        .priority-reason {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .reason-text {
            color: var(--color-accent-light);
            font-size: 0.9em;
            line-height: 1.4;
        }

        .assignment-form {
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
        .form-group textarea {
            padding: 10px 12px;
            background: var(--form-input-bg);
            border: 1px solid var(--form-input-border);
            border-radius: 4px;
            color: var(--color-text-light);
            font-family: inherit;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--form-input-focus);
            outline: none;
        }

        .auto-assignment-section {
            padding: 15px;
            background: var(--form-input-bg);
            border-radius: 4px;
            border: 1px solid var(--form-input-border);
        }

        .auto-assignment-section h4 {
            margin-bottom: 15px;
            color: var(--form-label);
        }

        .auto-options {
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

        .btn-success,
        .btn-danger,
        .btn-cancel {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 1em;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }

        .btn-success:hover { background: #218838; }
        .btn-danger:hover { background: #c82333; }
        .btn-cancel:hover { background: #d1d5db; }

        @media (max-width: 768px) {
            .detail-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .duplicate-item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
@endpush 