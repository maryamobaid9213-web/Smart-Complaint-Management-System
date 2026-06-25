{{-- Student home dashboard: summary cards + charts (included from home) --}}
@php
    $m = $dashboardMetrics ?? [
        'total' => 0,
        'pending' => 0,
        'in_progress' => 0,
        'resolved' => 0,
        'trend_labels' => [],
        'trend_counts' => [],
    ];
@endphp

<section class="student-dash-overview" aria-label="Complaint statistics">
    <div class="student-dash-cards">
        <article class="student-dash-card student-dash-card--total">
            <div class="student-dash-card__icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div class="student-dash-card__body">
                <span class="student-dash-card__label">Total Complaints</span>
                <span class="student-dash-card__value">{{ number_format($m['total']) }}</span>
            </div>
        </article>
        <article class="student-dash-card student-dash-card--pending">
            <div class="student-dash-card__icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="student-dash-card__body">
                <span class="student-dash-card__label">Pending</span>
                <span class="student-dash-card__value">{{ number_format($m['pending']) }}</span>
            </div>
        </article>
        <article class="student-dash-card student-dash-card--progress">
            <div class="student-dash-card__icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="student-dash-card__body">
                <span class="student-dash-card__label">In Progress</span>
                <span class="student-dash-card__value">{{ number_format($m['in_progress']) }}</span>
            </div>
        </article>
        <article class="student-dash-card student-dash-card--resolved">
            <div class="student-dash-card__icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="student-dash-card__body">
                <span class="student-dash-card__label">Resolved</span>
                <span class="student-dash-card__value">{{ number_format($m['resolved']) }}</span>
            </div>
        </article>
    </div>

    <div class="student-dash-charts">
        <div class="student-dash-chart-panel student-dash-chart-panel--status">
            <h3 class="student-dash-chart-panel__title">Status Distribution</h3>
            <p class="student-dash-chart-panel__hint">Pending, in progress, and resolved (includes closed)</p>
            <div class="student-dash-chart-panel__canvas-wrap student-dash-chart-panel__canvas-wrap--semi-doughnut">
                <canvas id="studentDashStatusDoughnut" role="img" aria-label="Complaint status semi-circle doughnut chart"></canvas>
            </div>
        </div>
        <div class="student-dash-chart-panel">
            <h3 class="student-dash-chart-panel__title">Complaints in Last 7 Days</h3>
            <p class="student-dash-chart-panel__hint">New complaints filed per day</p>
            <div class="student-dash-chart-panel__canvas-wrap student-dash-chart-panel__canvas-wrap--line">
                <canvas id="studentDashLineChart" role="img" aria-label="Complaints trend line chart"></canvas>
            </div>
        </div>
    </div>
</section>

@push('scripts')
{{-- UMD build: guarantees global `Chart` (avoids empty charts when ESM bundle is resolved) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
(function () {
    var basePieLabels = ['Pending', 'In progress', 'Resolved'];
    var basePieData = [
        {{ (int) $m['pending'] }},
        {{ (int) $m['in_progress'] }},
        {{ (int) $m['resolved'] }}
    ];
    var baseLineLabels = @json($m['trend_labels'] ?? []);
    var baseLineData = @json($m['trend_counts'] ?? []);

    /** Fallback for empty/missing trend arrays so the line chart always renders. */
    function fallbackWeekLine() {
        var labels = [];
        var counts = [];
        var d = new Date();
        for (var i = 6; i >= 0; i--) {
            var x = new Date(d);
            x.setDate(x.getDate() - i);
            labels.push(x.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' }));
            counts.push(0);
        }
        return { labels: labels, counts: counts };
    }

    window.initialChartData = {
        pieLabels: basePieLabels,
        pieData: basePieData,
        lineLabels: baseLineLabels && baseLineLabels.length ? baseLineLabels : fallbackWeekLine().labels,
        lineData: baseLineData && baseLineData.length ? baseLineData : fallbackWeekLine().counts,
        totalComplaintsCenter: {{ (int) $m['total'] }}
    };

    function isDarkTheme() {
        var html = document.documentElement;
        return html.classList.contains('theme-dark') || html.getAttribute('data-theme') === 'dark';
    }

    function chartColors() {
        var dark = isDarkTheme();
        return {
            text: dark ? '#e2e8f0' : '#334155',
            mutedText: dark ? '#94a3b8' : '#64748b',
            grid: dark ? 'rgba(148, 163, 184, 0.2)' : 'rgba(148, 163, 184, 0.35)',
            studentStatus: ['#f59e0b', '#3b82f6', '#10b981'],
            doughnutBorder: dark ? '#1e293b' : '#ffffff',
            lineFill: dark ? 'rgba(13, 71, 161, 0.25)' : 'rgba(13, 71, 161, 0.12)',
            lineStroke: '#0d47a1',
        };
    }

    function renderCharts(data) {
        if (typeof Chart === 'undefined') {
            return;
        }

        var payload = data || window.initialChartData || {};
        var pieLabels = Array.isArray(payload.pieLabels) && payload.pieLabels.length ? payload.pieLabels : basePieLabels;
        var pieData = Array.isArray(payload.pieData) && payload.pieData.length ? payload.pieData : basePieData;
        var lineLabels = Array.isArray(payload.lineLabels) && payload.lineLabels.length
            ? payload.lineLabels
            : (baseLineLabels && baseLineLabels.length ? baseLineLabels : fallbackWeekLine().labels);
        var lineData = Array.isArray(payload.lineData) && payload.lineData.length
            ? payload.lineData
            : (baseLineData && baseLineData.length ? baseLineData : fallbackWeekLine().counts);
        if (!lineLabels.length || !lineData.length || lineLabels.length !== lineData.length) {
            var fb = fallbackWeekLine();
            lineLabels = fb.labels;
            lineData = fb.counts;
        }
        var totalComplaintsCenter = Number.isFinite(Number(payload.totalComplaintsCenter))
            ? Number(payload.totalComplaintsCenter)
            : {{ (int) $m['total'] }};

        var C = chartColors();
        var doughnutCtx = document.getElementById('studentDashStatusDoughnut');
        var lineCtx = document.getElementById('studentDashLineChart');
        if (!doughnutCtx || !lineCtx) return;

        // Destroy any existing chart instance (tracked or left on canvas by a prior render).
        try {
            var exD = Chart.getChart(doughnutCtx);
            if (exD) exD.destroy();
        } catch (e) {}
        try {
            var exL = Chart.getChart(lineCtx);
            if (exL) exL.destroy();
        } catch (e) {}
        if (window.studentDashStatusChart) {
            try { window.studentDashStatusChart.destroy(); } catch (e) {}
            window.studentDashStatusChart = null;
        }
        if (window.studentDashLineChart) {
            try { window.studentDashLineChart.destroy(); } catch (e) {}
            window.studentDashLineChart = null;
        }
        window.statusChart = null;
        window.lineChart = null;

        var pieSum = pieData.reduce(function (a, b) { return a + b; }, 0);
        var chartAnimation = {
            duration: 1500,
            easing: 'easeInOutQuart'
        };

        var statusDoughnutOptions = {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 1.85,
            rotation: -90,
            circumference: 180,
            cutout: '62%',
            spacing: 6,
            layout: {
                padding: { top: 4, bottom: 8, left: 4, right: 4 }
            },
            animation: {
                duration: 1500,
                easing: 'easeInOutQuart',
                animateRotate: true,
                animateScale: true
            },
            elements: {
                arc: {
                    borderWidth: 3,
                    borderAlign: 'center'
                }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: C.text,
                        padding: 16,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 12, weight: '500' }
                    }
                }
            }
        };

        var centerTotalPlugin = {
            id: 'studentDashStatusCenterTotal',
            afterDatasetsDraw: function (chart) {
                if (chart.canvas.id !== 'studentDashStatusDoughnut') return;
                var area = chart.chartArea;
                if (!area || area.width <= 0) return;
                var ctx = chart.ctx;
                var cx = area.left + area.width / 2;
                var cy = area.top + area.height * 0.62;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = C.mutedText;
                ctx.font = '600 11px system-ui, -apple-system, Segoe UI, sans-serif';
                ctx.fillText('Total Complaints', cx, cy - 14);
                ctx.fillStyle = C.text;
                ctx.font = '700 1.75rem system-ui, -apple-system, Segoe UI, sans-serif';
                ctx.fillText(String(totalComplaintsCenter), cx, cy + 12);
                ctx.restore();
            }
        };

        var doughnutConfig = pieSum === 0 ? {
            type: 'doughnut',
            plugins: [centerTotalPlugin],
            data: {
                labels: ['No complaints yet'],
                datasets: [{
                    data: [1],
                    backgroundColor: ['rgba(148, 163, 184, 0.35)'],
                    borderColor: C.doughnutBorder,
                    borderRadius: 12,
                    hoverBorderColor: '#f1f5f9',
                    hoverBorderWidth: 4,
                    hoverOffset: 10
                }]
            },
            options: Object.assign({}, statusDoughnutOptions, {
                plugins: Object.assign({}, statusDoughnutOptions.plugins, {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function () {
                                return 'No complaints to display';
                            }
                        }
                    }
                })
            })
        } : {
            type: 'doughnut',
            plugins: [centerTotalPlugin],
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: C.studentStatus,
                    borderColor: C.doughnutBorder,
                    borderRadius: 12,
                    hoverBorderColor: ['#fbbf24', '#93c5fd', '#6ee7b7'],
                    hoverBorderWidth: 4,
                    hoverOffset: 16
                }]
            },
            options: Object.assign({}, statusDoughnutOptions, {
                plugins: Object.assign({}, statusDoughnutOptions.plugins, {
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var v = pieData[ctx.dataIndex];
                                var pct = pieSum ? Math.round((v / pieSum) * 100) : 0;
                                return ctx.label + ': ' + v + ' (' + pct + '%)';
                            }
                        }
                    }
                })
            })
        };

        try {
            window.studentDashStatusChart = window.statusChart = new Chart(doughnutCtx, doughnutConfig);
        } catch (err) {
            console.error('[Student dashboard] Doughnut chart failed:', err);
            return;
        }

        try {
            window.studentDashLineChart = window.lineChart = new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: lineLabels,
                datasets: [{
                    label: 'Complaints filed',
                    data: lineData,
                    fill: true,
                    backgroundColor: C.lineFill,
                    borderColor: C.lineStroke,
                    borderWidth: 2,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: C.lineStroke,
                    pointBorderColor: C.doughnutBorder,
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: chartAnimation,
                scales: {
                    x: {
                        ticks: { color: C.text, maxRotation: 45, minRotation: 0 },
                        grid: { color: C.grid }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: C.text,
                            precision: 0
                        },
                        grid: { color: C.grid }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
        } catch (err) {
            console.error('[Student dashboard] Line chart failed:', err);
        }
    }

    // Expose for dynamic data updates and component-driven re-renders.
    window.renderCharts = renderCharts;
    window.studentDashboardRenderCharts = renderCharts;

    function bootCharts() {
        renderCharts(window.initialChartData);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootCharts);
    } else {
        bootCharts();
    }
})();
</script>
@endpush
