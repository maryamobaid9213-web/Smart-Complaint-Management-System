@php
    $raw = strtolower(trim((string) ($status ?? 'pending')));
    $statusClass = match ($raw) {
        'pending' => 'status-pending',
        'in_progress' => 'status-progress',
        'resolved' => 'status-resolved',
        'closed' => 'status-closed',
        default => 'status-default',
    };
    $display = $label ?? match ($raw) {
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
        default => ucfirst(str_replace('_', ' ', $raw)),
    };
@endphp
<span class="status-badge {{ $statusClass }}">{{ $display }}</span>
