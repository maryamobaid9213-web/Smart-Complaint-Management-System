{{-- Developed by Maryam --}}
@extends('layouts.app-sidebar')

@section('title', 'Complaint Details')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/student/student-shared.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student/complaint-detail.css') }}">
@endpush

@section('content')
    <div class="form-container">
        <!-- Timeline bar without container box -->
        <div class="timeline-header">
            <h3 class="timeline-title panel-section-heading panel-section-heading--tight">Complaint status</h3>
        </div>
        <div class="timeline-container">
            <!-- Progress line -->
            <div class="timeline-line">
                <div class="timeline-progress" style="width: {{ $progressWidth ?? 33 }}%;"></div>
            </div>
            <!-- Step 1: Pending -->
            <div class="timeline-step">
                <div class="step-circle {{ $complaint->status == 'pending' ? 'current' : 'completed' }}">
                    {{ $complaint->status == 'pending' ? '' : '✓' }}
                </div>
                <div class="step-label {{ $complaint->status == 'pending' ? 'current' : 'completed' }}">Pending</div>
                <div class="step-date">{{ $complaint->created_at->format('M d, Y') }}</div>
            </div>
            <!-- Step 2: In Progress -->
            <div class="timeline-step">
                <div class="step-circle {{ $complaint->status == 'in_progress' ? 'current' : (($progressWidth ?? 33) >= 50 ? 'completed' : '') }}">
                    @if($complaint->status == 'in_progress')
                    @elseif(($progressWidth ?? 33) >= 50)
                        ✓
                    @else
                    @endif
                </div>
                <div class="step-label {{ $complaint->status == 'in_progress' ? 'current' : (($progressWidth ?? 33) >= 50 ? 'completed' : '') }}">In progress</div>
                <div class="step-date">
                    @if($complaint->status == 'in_progress' || $complaint->status == 'resolved')
                        {{ $complaint->updated_at->format('M d, Y') }}
                    @endif
                </div>
            </div>
            <!-- Step 3: Resolved -->
            <div class="timeline-step">
                <div class="step-circle {{ $complaint->status == 'resolved' ? 'completed' : '' }}">
                    {{ $complaint->status == 'resolved' ? '✓' : '' }}
                </div>
                <div class="step-label {{ $complaint->status == 'resolved' ? 'completed' : '' }}">Resolved</div>
                <div class="step-date">
                    @if($complaint->status == 'resolved')
                        {{ $complaint->resolved_at ? $complaint->resolved_at->format('M d, Y') : $complaint->updated_at->format('M d, Y') }}
                    @endif
                </div>
            </div>
        </div>

        @if(!empty($complaint->ticket_number))
            <p class="complaint-ticket-line"><strong>Ticket:</strong> <span class="ticket-number">{{ $complaint->ticket_number }}</span></p>
        @endif
        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif
        
        <!-- Main Complaint Content -->
        <div class="complaint-content">
            <!-- User Info -->
            <div class="complaint-author">
                <i class="fas fa-graduation-cap"></i>
                <span class="author-name">{{ $complaint->student_name ?? $complaint->student->name ?? 'Student' }}</span>
                <span class="submission-date">• {{ $complaint->created_at->format('M d, Y \a\t g:i A') }}</span>
            </div>
            
            <h3 class="complaint-title">{{ $complaint->title }}</h3>
            
            <div class="complaint-tags">
                @php $prio = strtolower($complaint->priority ?? 'medium'); @endphp
                <div class="priority-tag priority-{{ in_array($prio, ['low', 'medium', 'high']) ? $prio : 'medium' }}">
                    {{ ucfirst($complaint->priority ?? 'medium') }}
                </div>
                <div class="category-tag">
                    @php
                        // Get category icon
                        $categoryIcon = '';
                        switch(strtolower($complaint->category)) {
                            case 'facilities':
                            case 'facility':
                                $categoryIcon = 'fas fa-building';
                                break;
                            case 'academic':
                                $categoryIcon = 'fas fa-book';
                                break;
                            case 'it':
                            case 'technology':
                            case 'it services':
                                $categoryIcon = 'fas fa-laptop';
                                break;
                            case 'security':
                                $categoryIcon = 'fas fa-shield-alt';
                                break;
                            case 'food services':
                            case 'food':
                                $categoryIcon = 'fas fa-utensils';
                                break;
                            case 'maintenance':
                                $categoryIcon = 'fas fa-tools';
                                break;
                            default:
                                $categoryIcon = 'fas fa-file-alt';
                        }
                    @endphp
                    <i class="{{ $categoryIcon }}"></i> {{ ucfirst($complaint->category) }}
                </div>
            </div>
            
            <div class="complaint-description">
                <p>{{ $complaint->description }}</p>
            </div>
        </div>
        
        <!-- Reference Information Card -->
        <div class="info-card">
            <h4 class="card-title">Reference Information</h4>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Complaint ID</span>
                    <span class="info-value">{{ $complaint->complaint_id }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Student ID</span>
                    <span class="info-value">{{ $complaint->student_id }}</span>
                </div>
            </div>
        </div>
        
        <!-- Timeline Information Card -->
        <div class="info-card">
            <h4 class="card-title">Timeline</h4>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Date sent</span>
                    <span class="info-value">{{ $complaint->created_at->format('M d, Y H:i') }}</span>
                </div>
                @if($complaint->updated_at != $complaint->created_at)
                <div class="info-item">
                    <span class="info-label">Last Updated</span>
                    <span class="info-value">{{ $complaint->updated_at->format('M d, Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
        
        @if($complaint->photo)
        <div class="details-photo">
            <span class="details-label">Photo</span>
            <img src="{{ asset('storage/' . $complaint->photo) }}" alt="Complaint Photo">
        </div>
        @endif
        
        <!-- Action Controls Section -->
        <div class="action-controls">
            <div class="navigation-actions">
                <a href="{{ route('complaints.index', array_filter(['student_id' => $studentId ?? null])) }}" class="back-button">
                    <i class="fas fa-arrow-left"></i> Back to My Complaints
                </a>
            </div>
            
            @if($complaint->status === 'pending' && ($complaint->student_id == $studentId || (auth()->check() && auth()->user()->id == $complaint->student_id)))
                <div class="complaint-actions">
                    <a href="{{ route('complaints.edit', ['complaint' => $complaint->complaint_id, 'student_id' => $studentId]) }}" class="edit-button">
                        <i class="fas fa-edit"></i> Edit Complaint
                    </a>
                    
                    <a href="#" class="delete-button" onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this complaint?')) { document.getElementById('delete-form-{{ $complaint->complaint_id }}').submit(); }">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                    
                    <form id="delete-form-{{ $complaint->complaint_id }}" method="POST" action="{{ route('complaints.destroy', $complaint->complaint_id) }}" style="display: none;">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="student_id" value="{{ $studentId }}">
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const successMessage = document.querySelector('.success-message');
            if (successMessage) {
                setTimeout(function () {
                    successMessage.style.transition = 'opacity 0.5s ease-out';
                    successMessage.style.opacity = '0';
                    setTimeout(function () {
                        successMessage.style.display = 'none';
                    }, 500);
                }, 3000);
            }

            const editButton = document.querySelector('.action-buttons a[href*="edit"]');
            const tooltip = document.querySelector('.edit-tooltip');

            if (editButton && tooltip) {
                editButton.addEventListener('mouseenter', function () {
                    tooltip.style.opacity = '1';
                    tooltip.style.visibility = 'visible';
                });

                editButton.addEventListener('mouseleave', function () {
                    tooltip.style.opacity = '0';
                    tooltip.style.visibility = 'hidden';
                });
            }
        });
    </script>
@endpush