@php
    $raw = strtolower(trim((string) ($priority ?? 'medium')));
    $priorityClass = match ($raw) {
        'low' => 'priority-low',
        'medium' => 'priority-medium',
        'high' => 'priority-high',
        'urgent' => 'priority-urgent',
        default => 'priority-default',
    };
    $display = $label ?? ucfirst($raw);
@endphp
<span class="priority-badge {{ $priorityClass }}">{{ $display }}</span>
