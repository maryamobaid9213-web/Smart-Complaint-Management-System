@extends('layouts.app-sidebar')

@section('title', 'Reports')

@push('styles')
    @include('admin.partials._admin_metric_cards_styles')
    <style>
        body.sidebar-shell .app-main .form-container.admin-reports {
            max-width: min(100%, 64rem);
            margin-left: auto;
            margin-right: auto;
        }

        body.sidebar-shell .app-main .form-container.admin-reports > .admin-page-intro,
        body.sidebar-shell .app-main .form-container.admin-reports > .admin-reports__lede {
            text-align: center;
        }

        .admin-reports__lede {
            margin: -0.25rem 0 1.25rem;
            line-height: 1.45;
            text-align: center;
        }

        .admin-reports__footer {
            text-align: center;
            margin-top: 0.25rem;
        }
    </style>
@endpush

@section('content')
    <div class="form-container admin-reports">
        <p class="admin-page-intro">High-level complaint counts. Use Manage Complaints for filtered lists and per-complaint actions.</p>
        <h3 class="admin-reports__lede panel-section-heading">Detailed complaint statistics</h3>

        <div class="admin-reports__grid" role="region" aria-label="Complaint statistics">
            <article class="admin-card admin-card--total">
                <span class="admin-card__icon admin-card__icon--total" aria-hidden="true"><i class="fa-solid fa-chart-column"></i></span>
                <div>
                    <p class="admin-card__label">Total complaints</p>
                    <p class="admin-card__value">{{ $totalComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--pending">
                <span class="admin-card__icon admin-card__icon--pending" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></span>
                <div>
                    <p class="admin-card__label">Pending</p>
                    <p class="admin-card__value">{{ $pendingComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--in-progress">
                <span class="admin-card__icon admin-card__icon--in-progress" aria-hidden="true"><i class="fa-solid fa-spinner"></i></span>
                <div>
                    <p class="admin-card__label">In progress</p>
                    <p class="admin-card__value">{{ $inProgressComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--resolved">
                <span class="admin-card__icon admin-card__icon--resolved" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></span>
                <div>
                    <p class="admin-card__label">Resolved</p>
                    <p class="admin-card__value">{{ $resolvedComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--closed">
                <span class="admin-card__icon admin-card__icon--closed" aria-hidden="true"><i class="fa-solid fa-lock"></i></span>
                <div>
                    <p class="admin-card__label">Closed</p>
                    <p class="admin-card__value">{{ $closedComplaints ?? 0 }}</p>
                </div>
            </article>
        </div>

        <p class="admin-reports__footer">
            <a href="{{ route('admin.manage') }}" class="admin-muted-link">Open Manage Complaints &rarr;</a>
        </p>
    </div>
@endsection
