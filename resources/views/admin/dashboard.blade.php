@extends('layouts.app-sidebar')

@section('title', 'Dashboard')

@push('styles')
    @include('admin.partials._admin_metric_cards_styles')
    <style>
        body.sidebar-shell .app-main .form-container.admin-overview {
            max-width: min(100%, 76rem);
            margin-left: auto;
            margin-right: auto;
        }

        .admin-overview__intro {
            margin-bottom: 1rem;
        }

        .admin-overview__analytics {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .dashboard-panel {
            border-radius: 14px;
            border: 1px solid #dbe3ef;
            background: #fff;
            padding: 1rem;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        }

        .dashboard-panel__title {
            margin: 0 0 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        .dashboard-panel__chart {
            position: relative;
            min-height: 260px;
            width: 100%;
        }

        .dashboard-panel__chart canvas {
            max-width: 100%;
        }

        @media (max-width: 640px) {
            .dashboard-panel__chart {
                min-height: 220px;
            }
        }

        .admin-overview__bottom {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .admin-recent-table-wrap {
           overflow-x: visible;
           width: 100%;
        }

        .admin-recent-table {
           width: 100%;
           table-layout: fixed;    
           border-collapse: collapse;
        }

        .admin-recent-table th,
        .admin-recent-table td {
          padding: 0.6rem 0.6rem;
          border-bottom: 1px solid #e5e7eb;
          text-align: left;
          font-size: 0.8rem;
          white-space: normal;
          word-break: break-word;
        }

        .admin-recent-table th:nth-child(1) { width: 10%; }  /* Ticket */
        .admin-recent-table th:nth-child(2) { width: 25%; }  /* Title */
        .admin-recent-table th:nth-child(3) { width: 12%; }  /* Category */
        .admin-recent-table th:nth-child(4) { width: 10%; }  /* Priority */
        .admin-recent-table th:nth-child(5) { width: 10%; }  /* Status */
        .admin-recent-table th:nth-child(6) { width: 13%; }  /* Created */
       
        .admin-recent-table th:nth-child(4) {
          white-space: nowrap;
}

       .admin-recent-table td:last-child,
       .admin-recent-table th:last-child {
          text-align: right;
         padding-right: 1rem;
}

        
        .admin-recent-table th {
            color: #475569;
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .admin-notifications {
            display: grid;
            gap: 0.55rem;
        }

        .notification-item {
            padding: 0.65rem 0.72rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 0.86rem;
            color: #334155;
            line-height: 1.4;
        }

        .notification-item--link {
            display: block;
            color: #0d47a1;
            text-decoration: none;
            transition: color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .notification-item--link:hover {
            color: #0a3d86;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 71, 161, 0.18);
            text-decoration: none;
        }

        .notification-item--unread {
            background: #eff6ff;
            border-color: #bfdbfe;
            font-weight: 600;
        }

        .admin-overview__footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        html.theme-dark .dashboard-panel,
        html[data-theme="dark"] .dashboard-panel {
            background: #111827;
            border-color: #374151;
        }

        html.theme-dark .admin-recent-table th,
        html[data-theme="dark"] .admin-recent-table th {
            color: #9ca3af;
        }

        html.theme-dark .admin-recent-table td,
        html[data-theme="dark"] .admin-recent-table td {
            color: #e5e7eb;
            border-bottom-color: #374151;
        }

        html.theme-dark .notification-item,
        html[data-theme="dark"] .notification-item {
            background: #1f2937;
            border-color: #374151;
            color: #e5e7eb;
        }

        html.theme-dark .notification-item--link,
        html[data-theme="dark"] .notification-item--link {
            color: #93c5fd;
        }

        html.theme-dark .notification-item--link:hover,
        html[data-theme="dark"] .notification-item--link:hover {
            color: #bfdbfe;
            box-shadow: 0 4px 12px rgba(148, 163, 184, 0.2);
        }

        @media (max-width: 1120px) {
            .admin-overview__analytics,
            .admin-overview__bottom {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="form-container admin-overview">
        <p class="admin-page-intro admin-overview__intro">See open complaints, recent activity, and simple charts.</p>

        <div class="admin-overview__cards" role="region" aria-label="Dashboard totals">
            <article class="admin-card admin-card--total">
                <span class="admin-card__icon admin-card__icon--total" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></span>
                <div>
                    <p class="admin-card__label">Total Complaints</p>
                    <p class="admin-card__value">{{ $totalComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--pending">
                <span class="admin-card__icon admin-card__icon--pending" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></span>
                <div>
                    <p class="admin-card__label">Pending for review</p>
                    <p class="admin-card__value">{{ $pendingComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--resolved">
                <span class="admin-card__icon admin-card__icon--resolved" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></span>
                <div>
                    <p class="admin-card__label">Resolved</p>
                    <p class="admin-card__value">{{ $resolvedComplaints ?? 0 }}</p>
                </div>
            </article>
            <article class="admin-card admin-card--high">
                <span class="admin-card__icon admin-card__icon--high" aria-hidden="true"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <div>
                    <p class="admin-card__label">High Priority</p>
                    <p class="admin-card__value">{{ $highPriorityComplaints ?? 0 }}</p>
                </div>
            </article>
        </div>

        <section class="admin-overview__analytics" aria-label="Complaint analytics charts">
            <article class="dashboard-panel">
                <h3 class="dashboard-panel__title panel-section-heading"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Status Overview</h3>
                <div class="dashboard-panel__chart">
                    <canvas id="complaintStatusChart" aria-label="Complaint status trend chart"></canvas>
                </div>
            </article>

            <article class="dashboard-panel">
                <h3 class="dashboard-panel__title panel-section-heading"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> Priority Split</h3>
                <div class="dashboard-panel__chart">
                    <canvas id="complaintPriorityChart" aria-label="Complaint priority doughnut chart"></canvas>
                </div>
            </article>
        </section>

        <section class="admin-overview__bottom" aria-label="Recent complaints and notifications">
            <article class="dashboard-panel">
                <h3 class="dashboard-panel__title panel-section-heading"><i class="fa-solid fa-list-check" aria-hidden="true"></i> Recent Complaints</h3>
                <div class="admin-recent-table-wrap">
                    <table class="admin-recent-table">
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($recentComplaints ?? collect()) as $complaint)
                                <tr>
                                    <td>
                                        <a class="admin-muted-link" href="{{ route('admin.complaint.detail', $complaint->complaint_id) }}">
                                            {{ $complaint->ticket_number ?? ('#'.$complaint->complaint_id) }}
                                        </a>
                                    </td>
                                    <td title="{{ $complaint->title }}">{{ \Illuminate\Support\Str::limit((string) $complaint->title, 40) }}</td>
                                    <td>{{ $complaint->category ?? 'General' }}</td>
                                    <td>
                                        @include('partials.complaint-priority-badge', ['priority' => $complaint->priority ?? 'medium'])
                                    </td>
                                    <td>
                                        @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                                    </td>
                                    <td>{{ $complaint->created_at?->format('Y-m-d') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No complaints found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="dashboard-panel">
                <h3 class="dashboard-panel__title panel-section-heading"><i class="fa-solid fa-bell" aria-hidden="true"></i> Notifications</h3>
                <div class="admin-notifications">
                    @forelse(($notifications ?? collect())->take(5) as $note)
                        @php
                            $message = (string) ($note->message ?? '');
                            $complaintId = $note->resolved_complaint_id ?? $note->complaint_id ?? null;
                        @endphp

                        @if($complaintId !== null)
                            <a href="{{ route('admin.complaint.detail', ['complaint' => $complaintId]) }}"
                               class="notification-item notification-item--link {{ $note->is_read ? '' : 'notification-item--unread' }}">
                                {{ $message }}
                            </a>
                        @else
                            <div class="notification-item {{ $note->is_read ? '' : 'notification-item--unread' }}">
                                {{ $message }}
                            </div>
                        @endif
                    @empty
                        <p class="notification-item">No new notifications</p>
                    @endforelse
                </div>
            </article>
        </section>

        <div class="admin-overview__footer">
            <a href="{{ route('admin.manage') }}" class="admin-muted-link">Go to Manage Complaints &rarr;</a>
            <a href="{{ route('admin.reports') }}" class="admin-muted-link">Open Reports &rarr;</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusCtx = document.getElementById('complaintStatusChart');
            const priorityCtx = document.getElementById('complaintPriorityChart');

            if (!statusCtx || !priorityCtx || typeof Chart === 'undefined') {
                return;
            }

            const chartAnimation = {
                duration: 1500,
                easing: 'easeInOutQuart'
            };

            if (window.adminDashboardStatusChart) {
                window.adminDashboardStatusChart.destroy();
                window.adminDashboardStatusChart = null;
            }
            if (window.adminDashboardPriorityChart) {
                window.adminDashboardPriorityChart.destroy();
                window.adminDashboardPriorityChart = null;
            }

            const statusData = @json($statusChartData ?? []);
            const priorityData = @json($priorityChartData ?? []);
            const darkMode = document.documentElement.getAttribute('data-theme') === 'dark'
                || document.documentElement.classList.contains('theme-dark');
            const axisColor = darkMode ? '#cbd5e1' : '#64748b';
            const gridColor = darkMode ? 'rgba(148, 163, 184, 0.2)' : 'rgba(100, 116, 139, 0.15)';
            const doughnutBorder = darkMode ? '#1e293b' : '#ffffff';

            const adminStatusColors = ['#ef4444', '#6366f1', '#22c55e', '#94a3b8'];
            const adminPriorityColors = ['#ef4444', '#6366f1', '#22c55e'];

            const statusLabels = Object.keys(statusData);
            const statusValues = Object.values(statusData);

            const statusGradient = (context) => {
                const chart = context.chart;
                const { ctx, chartArea } = chart;
                if (!chartArea) {
                    return null;
                }
                const g = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                g.addColorStop(0, 'rgba(99, 102, 241, 0.32)');
                g.addColorStop(0.55, 'rgba(99, 102, 241, 0.08)');
                g.addColorStop(1, 'rgba(99, 102, 241, 0)');
                return g;
            };

            window.adminDashboardStatusChart = new Chart(statusCtx, {
                type: 'line',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        label: 'Complaints',
                        data: statusValues,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: statusGradient,
                        borderColor: '#6366f1',
                        borderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 11,
                        pointBackgroundColor: adminStatusColors,
                        pointBorderColor: doughnutBorder,
                        pointBorderWidth: 2,
                        pointHoverBorderWidth: 3,
                        pointHoverBackgroundColor: adminStatusColors,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: chartAnimation,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: darkMode ? '#334155' : '#ffffff',
                            titleColor: axisColor,
                            bodyColor: darkMode ? '#f1f5f9' : '#0f172a',
                            borderColor: gridColor,
                            borderWidth: 1,
                            padding: 12,
                            displayColors: true,
                            callbacks: {
                                label: (ctx) => {
                                    const v = ctx.parsed.y;
                                    const n = typeof v === 'number' ? v : 0;
                                    return ` ${ctx.dataset.label}: ${n}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: axisColor },
                            grid: { color: gridColor }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: axisColor, precision: 0 },
                            grid: { color: gridColor }
                        }
                    }
                }
            });

            window.adminDashboardPriorityChart = new Chart(priorityCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(priorityData),
                    datasets: [{
                        data: Object.values(priorityData),
                        backgroundColor: adminPriorityColors,
                        borderColor: doughnutBorder,
                        borderWidth: 3,
                        borderRadius: 12,
                        spacing: 6,
                        hoverOffset: 10,
                        hoverBorderWidth: 4,
                        hoverBorderColor: ['#fca5a5', '#a5b4fc', '#86efac']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    animation: chartAnimation,
                    elements: {
                        arc: {
                            borderAlign: 'center'
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: axisColor,
                                padding: 16,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            backgroundColor: darkMode ? '#334155' : '#ffffff',
                            titleColor: axisColor,
                            bodyColor: darkMode ? '#f1f5f9' : '#0f172a',
                            borderColor: gridColor,
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: (ctx) => {
                                    const label = ctx.label || '';
                                    const raw = ctx.dataset.data[ctx.dataIndex];
                                    const n = typeof raw === 'number' ? raw : 0;
                                    return ` ${label}: ${n}`;
                                }
                            }
                        }
                    }
                }
            });

        });
    </script>
@endpush
