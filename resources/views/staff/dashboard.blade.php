@extends('layouts.app-sidebar')

@section('title', 'Staff Dashboard')

@push('styles')
    <style>
        .staff-dashboard {
            max-width: min(100%, 76rem);
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.35rem;
        }

        .staff-dash-welcome {
            border-radius: 16px;
            padding: 1.45rem 1.6rem;
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 38%, #f8fafc 100%);
            border: 1px solid #bfdbfe;
            box-shadow: 0 12px 32px rgba(13, 71, 161, 0.1);
        }

        .staff-dash-welcome__title {
            margin: 0 0 0.5rem;
            font-size: 1.4rem;
            font-weight: 700;
            color: #0c1929;
            letter-spacing: -0.02em;
        }

        .staff-dash-welcome__text {
            margin: 0;
            font-size: 0.98rem;
            line-height: 1.55;
            color: #475569;
            max-width: 40rem;
        }

        .staff-dash-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .staff-stat-card {
            border-radius: 14px;
            padding: 1rem 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .staff-stat-card--total {
            background: linear-gradient(160deg, #f0f7ff 0%, #ffffff 70%);
            border-color: #dbeafe;
        }

        .staff-stat-card--pending {
            background: linear-gradient(160deg, #fffbeb 0%, #ffffff 70%);
            border-color: #fde68a;
        }

        .staff-stat-card--progress {
            background: linear-gradient(160deg, #eff6ff 0%, #ffffff 70%);
            border-color: #bfdbfe;
        }

        .staff-stat-card--resolved {
            background: linear-gradient(160deg, #f0fdf4 0%, #ffffff 70%);
            border-color: #bbf7d0;
        }

        .staff-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.1);
            border-color: #cbd5e1;
        }

        .staff-stat-card__icon {
            width: 2.65rem;
            height: 2.65rem;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .staff-stat-card__icon--total { background: #0d47a1; }
        .staff-stat-card__icon--pending { background: #ca8a04; }
        .staff-stat-card__icon--progress { background: #1565c0; }
        .staff-stat-card__icon--resolved { background: #15803d; }

        .staff-stat-card__label {
            margin: 0;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: none;
            letter-spacing: 0;
            line-height: 1.3;
            color: #64748b;
        }

        .staff-stat-card__value {
            margin: 0.2rem 0 0;
            font-size: 1.65rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }

        .staff-dash-charts {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            gap: 1rem;
        }

        .staff-dash-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 1.1rem 1.15rem;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }

        .staff-dash-panel__title {
            margin: 0 0 0.85rem;
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .staff-dash-panel__title i {
            color: #0d47a1;
        }

        .staff-dash-panel__chart {
            position: relative;
            min-height: 260px;
        }

        .staff-dash-section-title {
            margin: 0 0 0.65rem;
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .staff-dash-section-title i {
            color: #0d47a1;
        }

        .staff-notif-grid {
            display: grid;
            gap: 0.65rem;
        }

        .staff-notif-card {
            display: flex;
            gap: 0.85rem;
            align-items: flex-start;
            padding: 0.85rem 1rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .staff-notif-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .staff-notif-card:hover {
            border-color: #bfdbfe;
            box-shadow: 0 4px 14px rgba(13, 71, 161, 0.1);
        }

        .staff-notif-card--unread {
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
            border-color: #93c5fd;
        }

        .staff-notif-card__icon {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 10px;
            background: #0d47a1;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.95rem;
        }

        .staff-notif-card--unread .staff-notif-card__icon {
            background: #1d4ed8;
        }

        .staff-notif-card__body {
            flex: 1;
            min-width: 0;
        }

        .staff-notif-card__msg {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.45;
            color: #334155;
        }

        .staff-notif-link .staff-notif-card__msg {
            color: #0d47a1;
            transition: color 0.2s ease;
        }

        .staff-notif-link:hover .staff-notif-card__msg {
            color: #0a3d86;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .staff-notif-card__time {
            display: block;
            margin-top: 0.4rem;
            font-size: 0.78rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .staff-notif-card__time i {
            margin-right: 0.35rem;
            opacity: 0.85;
        }

        .staff-dash-alert {
            margin: 0 0 0.5rem;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .staff-dash-alert--success {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #86efac;
        }

        .staff-dash-alert--error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        html.theme-dark .staff-dash-welcome,
        html[data-theme="dark"] .staff-dash-welcome {
            background: linear-gradient(125deg, #1e293b 0%, #172554 100%);
            border-color: #334155;
        }

        html.theme-dark .staff-dash-welcome__title,
        html[data-theme="dark"] .staff-dash-welcome__title {
            color: #f1f5f9;
        }

        html.theme-dark .staff-dash-welcome__text,
        html[data-theme="dark"] .staff-dash-welcome__text {
            color: #cbd5e1;
        }

        html.theme-dark .staff-stat-card,
        html.theme-dark .staff-dash-panel,
        html[data-theme="dark"] .staff-stat-card,
        html[data-theme="dark"] .staff-dash-panel {
            background: #111827;
            border-color: #374151;
        }

        html.theme-dark .staff-stat-card--total,
        html.theme-dark .staff-stat-card--pending,
        html.theme-dark .staff-stat-card--progress,
        html.theme-dark .staff-stat-card--resolved,
        html[data-theme="dark"] .staff-stat-card--total,
        html[data-theme="dark"] .staff-stat-card--pending,
        html[data-theme="dark"] .staff-stat-card--progress,
        html[data-theme="dark"] .staff-stat-card--resolved {
            background: #111827;
            border-color: #374151;
        }

        html.theme-dark .staff-stat-card__value,
        html.theme-dark .staff-dash-panel__title,
        html.theme-dark .staff-dash-section-title,
        html[data-theme="dark"] .staff-stat-card__value,
        html[data-theme="dark"] .staff-dash-panel__title,
        html[data-theme="dark"] .staff-dash-section-title {
            color: #f9fafb;
        }

        html.theme-dark .staff-stat-card__label,
        html[data-theme="dark"] .staff-stat-card__label {
            color: #9ca3af;
        }

        html.theme-dark .staff-notif-card,
        html[data-theme="dark"] .staff-notif-card {
            background: #1f2937;
            border-color: #374151;
        }

        html.theme-dark .staff-notif-card__msg,
        html[data-theme="dark"] .staff-notif-card__msg {
            color: #e2e8f0;
        }

        html.theme-dark .staff-notif-link .staff-notif-card__msg,
        html[data-theme="dark"] .staff-notif-link .staff-notif-card__msg {
            color: #93c5fd;
        }

        html.theme-dark .staff-notif-link:hover .staff-notif-card__msg,
        html[data-theme="dark"] .staff-notif-link:hover .staff-notif-card__msg {
            color: #bfdbfe;
        }

        html.theme-dark .staff-notif-card--unread,
        html[data-theme="dark"] .staff-notif-card--unread {
            background: linear-gradient(135deg, #1e3a5f 0%, #1f2937 100%);
            border-color: #3b82f6;
        }

        html.theme-dark .staff-notif-card--latest,
        html[data-theme="dark"] .staff-notif-card--latest {
            box-shadow:
                0 0 0 2px rgba(59, 130, 246, 0.35),
                0 10px 28px rgba(0, 0, 0, 0.35);
            border-color: #60a5fa;
        }

        html.theme-dark .staff-notif-card__latest-badge,
        html[data-theme="dark"] .staff-notif-card__latest-badge {
            color: #bfdbfe;
            background: rgba(30, 58, 138, 0.85);
        }

        @media (max-width: 1100px) {
            .staff-dash-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .staff-dash-charts {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .staff-dash-stats {
                grid-template-columns: 1fr;
            }

            .staff-dash-panel__chart {
                min-height: 220px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="staff-dashboard">
        <header class="staff-dash-welcome">
            <h1 class="staff-dash-welcome__title">
                Welcome back, {{ Auth::user()->name }}
            </h1>
            <p class="staff-dash-welcome__text">
                Here are your assigned complaints and updates
            </p>
        </header>

        @if (session('success'))
            <p class="staff-dash-alert staff-dash-alert--success" role="status">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="staff-dash-alert staff-dash-alert--error" role="alert">{{ session('error') }}</p>
        @endif

        <section class="staff-dash-stats" aria-label="Assigned complaint totals">
            <article class="staff-stat-card staff-stat-card--total">
                <span class="staff-stat-card__icon staff-stat-card__icon--total" aria-hidden="true"><i class="fa-solid fa-clipboard-list"></i></span>
                <div>
                    <p class="staff-stat-card__label">Total assigned complaints</p>
                    <p class="staff-stat-card__value">{{ $totalAssigned ?? 0 }}</p>
                </div>
            </article>
            <article class="staff-stat-card staff-stat-card--pending">
                <span class="staff-stat-card__icon staff-stat-card__icon--pending" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></span>
                <div>
                    <p class="staff-stat-card__label">Pending</p>
                    <p class="staff-stat-card__value">{{ $pendingAssigned ?? 0 }}</p>
                </div>
            </article>
            <article class="staff-stat-card staff-stat-card--progress">
                <span class="staff-stat-card__icon staff-stat-card__icon--progress" aria-hidden="true"><i class="fa-solid fa-spinner"></i></span>
                <div>
                    <p class="staff-stat-card__label">In progress complaints</p>
                    <p class="staff-stat-card__value">{{ $inProgressAssigned ?? 0 }}</p>
                </div>
            </article>
            <article class="staff-stat-card staff-stat-card--resolved">
                <span class="staff-stat-card__icon staff-stat-card__icon--resolved" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></span>
                <div>
                    <p class="staff-stat-card__label">Resolved</p>
                    <p class="staff-stat-card__value">{{ $resolvedAssigned ?? 0 }}</p>
                </div>
            </article>
        </section>

        <section class="staff-dash-charts" aria-label="Charts">
            <article class="staff-dash-panel">
                <h2 class="staff-dash-panel__title"><i class="fa-solid fa-chart-column" aria-hidden="true"></i> Complaints per month</h2>
                <div class="staff-dash-panel__chart">
                    <canvas id="staffComplaintsPerMonthChart" aria-label="Assigned complaints per month"></canvas>
                </div>
            </article>
            <article class="staff-dash-panel">
                <h2 class="staff-dash-panel__title"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> Status distribution</h2>
                <div class="staff-dash-panel__chart">
                    <canvas id="staffStatusDonutChart" aria-label="Status distribution"></canvas>
                </div>
            </article>
        </section>

        <section class="staff-dash-panel" aria-labelledby="staff-notif-heading">
            <h2 id="staff-notif-heading" class="staff-dash-section-title"><i class="fa-solid fa-bell" aria-hidden="true"></i> Latest notifications</h2>
            @if (($notifications ?? collect())->isEmpty())
                <p style="margin:0;color:#64748b;font-size:0.9rem;">No notifications yet.</p>
            @else
                <div class="staff-notif-grid">
                    @foreach ($notifications as $n)
                        @php
                            $noteMessage = (string) ($n->message ?? '');
                            $resolvedComplaintId = null;

                            if (preg_match('/(CMP-\d+)/i', $noteMessage, $matches)) {
                                $ticket = strtoupper($matches[1]);
                                $resolvedComplaintId = \App\Models\Complaint::query()
                                    ->where('ticket_number', $ticket)
                                    ->value('complaint_id');
                            }
                        @endphp

                        @if ($resolvedComplaintId)
                            <a href="{{ route('staff.complaints.view', $resolvedComplaintId) }}" class="staff-notif-link">
                                <div class="staff-notif-card {{ $n->is_read ? '' : 'staff-notif-card--unread' }} {{ $loop->first ? 'staff-notif-card--latest' : '' }}">
                                    <span class="staff-notif-card__icon" aria-hidden="true"><i class="fa-solid fa-bell"></i></span>
                                    <div class="staff-notif-card__body">
                                        @if ($loop->first)
                                            <span class="staff-notif-card__latest-badge"><i class="fa-solid fa-bolt" aria-hidden="true"></i> Latest</span>
                                        @endif
                                        <p class="staff-notif-card__msg">{{ $noteMessage }}</p>
                                        <span class="staff-notif-card__time"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $n->created_at?->format('M j, Y · g:i A') }}</span>
                                    </div>
                                </div>
                            </a>
                        @else
                            <div class="staff-notif-card {{ $n->is_read ? '' : 'staff-notif-card--unread' }} {{ $loop->first ? 'staff-notif-card--latest' : '' }}">
                                <span class="staff-notif-card__icon" aria-hidden="true"><i class="fa-solid fa-bell"></i></span>
                                <div class="staff-notif-card__body">
                                    @if ($loop->first)
                                        <span class="staff-notif-card__latest-badge"><i class="fa-solid fa-bolt" aria-hidden="true"></i> Latest</span>
                                    @endif
                                    <p class="staff-notif-card__msg">{{ $noteMessage }}</p>
                                    <span class="staff-notif-card__time"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $n->created_at?->format('M j, Y · g:i A') }}</span>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>

        <section class="staff-dash-panel" aria-labelledby="staff-assigned-heading">
            <h2 id="staff-assigned-heading" class="staff-dash-section-title"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Assigned complaints</h2>
            @include('staff.partials.assigned-complaints-table', ['complaints' => $complaints ?? collect()])
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (() => {
            const monthlyCtx = document.getElementById('staffComplaintsPerMonthChart');
            const donutCtx = document.getElementById('staffStatusDonutChart');
            if (!monthlyCtx || !donutCtx || typeof Chart === 'undefined') {
                return;
            }

            const monthlyLabels = @json($monthlyComplaintLabels ?? []);
            const monthlyCounts = @json($monthlyComplaintCounts ?? []);
            const statusDistribution = @json($statusDistributionData ?? []);

            const darkMode = document.documentElement.getAttribute('data-theme') === 'dark'
                || document.documentElement.classList.contains('theme-dark');
            const axisColor = darkMode ? '#cbd5e1' : '#64748b';
            const gridColor = darkMode ? 'rgba(148, 163, 184, 0.2)' : 'rgba(100, 116, 139, 0.15)';
            const donutBorder = darkMode ? '#111827' : '#ffffff';

            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Assigned',
                        data: monthlyCounts,
                        borderRadius: 8,
                        backgroundColor: '#0d47a1',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label(ctx) {
                                    const v = ctx.parsed?.y;
                                    return ` ${v} ticket${v === 1 ? '' : 's'}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: axisColor, maxRotation: 45, minRotation: 0 },
                            grid: { color: gridColor }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: axisColor },
                            grid: { color: gridColor }
                        }
                    }
                }
            });

            new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusDistribution),
                    datasets: [{
                        data: Object.values(statusDistribution),
                        backgroundColor: ['#eab308', '#0d47a1', '#16a34a'],
                        borderWidth: 2,
                        borderColor: donutBorder,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '58%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: axisColor,
                                padding: 14,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label(ctx) {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0) || 1;
                                    const val = ctx.raw;
                                    const pct = Math.round((val / total) * 100);
                                    return ` ${ctx.label}: ${val} (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });
        })();

        document.querySelectorAll('.staff-complaint-row[data-href]').forEach((row) => {
            row.addEventListener('click', (event) => {
                if (event.target.closest('a, button, input, select, textarea, label')) {
                    return;
                }
                const href = row.getAttribute('data-href');
                if (href) {
                    window.location.href = href;
                }
            });
        });
    </script>
@endpush
