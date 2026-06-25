<style>
    .staff-table-card__scroll {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .staff-complaints-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .staff-complaints-table thead th {
        text-align: left;
        padding: 0.75rem 1rem;
        background: linear-gradient(180deg, #f1f5f9 0%, #e8eef5 100%);
        color: #334155;
        font-weight: 700;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e2e8f0;
    }

    .staff-complaints-table tbody td {
        padding: 0.72rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
        vertical-align: middle;
    }

    .staff-complaints-table tbody tr:nth-child(even) td {
        background: #f8fafc;
    }

    .staff-complaints-table tbody tr.staff-complaint-row:hover td {
        background: #eff6ff !important;
    }

    .staff-complaints-table .no-data {
        text-align: center;
        color: #64748b;
        padding: 1.5rem 1rem;
    }

    .staff-complaint-link {
        color: #0d47a1;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .staff-complaint-link:hover {
        color: #0a3d86;
        text-decoration: underline;
    }

    .staff-btn-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem 1rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        background: #0d47a1;
        color: #fff !important;
        border: none;
        box-shadow: 0 2px 8px rgba(13, 71, 161, 0.25);
        transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .staff-btn-view:hover {
        background: #0a3d86;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 71, 161, 0.35);
        text-decoration: none;
        color: #fff !important;
    }

    .staff-complaints-table .ticket-number {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 600;
        font-size: 0.85rem;
        color: #475569;
    }

    html.theme-dark .staff-table-card__scroll,
    html[data-theme="dark"] .staff-table-card__scroll {
        border-color: #374151;
    }

    html.theme-dark .staff-complaints-table thead th,
    html[data-theme="dark"] .staff-complaints-table thead th {
        background: #1f2937;
        color: #e2e8f0;
        border-bottom-color: #374151;
    }

    html.theme-dark .staff-complaints-table tbody td,
    html[data-theme="dark"] .staff-complaints-table tbody td {
        color: #e5e7eb;
        border-bottom-color: #374151;
    }

    html.theme-dark .staff-complaints-table tbody tr:nth-child(even) td,
    html[data-theme="dark"] .staff-complaints-table tbody tr:nth-child(even) td {
        background: #111827;
    }

    html.theme-dark .staff-complaints-table tbody tr.staff-complaint-row:hover td,
    html[data-theme="dark"] .staff-complaints-table tbody tr.staff-complaint-row:hover td {
        background: #172554 !important;
    }

    html.theme-dark .staff-complaint-link,
    html[data-theme="dark"] .staff-complaint-link {
        color: #93c5fd;
    }
</style>

<div class="staff-table-card__scroll">
    <table class="staff-complaints-table">
        <thead>
            <tr>
                <th>Ticket ID</th>
                <th>Title</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $complaint)
                <tr class="staff-complaint-row" data-href="{{ route('staff.complaints.view', $complaint->complaint_id) }}">
                    <td><span class="ticket-number">{{ $complaint->ticket_number ?? ('#' . $complaint->complaint_id) }}</span></td>
                    <td>
                        <a href="{{ route('staff.complaints.view', $complaint->complaint_id) }}" class="staff-complaint-link">
                            {{ $complaint->title }}
                        </a>
                    </td>
                    <td>
                        @include('partials.complaint-status-badge', ['status' => $complaint->status ?? 'pending'])
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('staff.complaints.view', $complaint->complaint_id) }}" class="staff-btn-view staff-view-btn">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="no-data">No complaints assigned to you yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
