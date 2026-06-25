<?php
// Developed by Maryam

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_WAITING = 'waiting';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_DONE = 'done';

    public const TICKET_PREFIX = 'CMP-';

    protected $table = 'complaints';

    protected $primaryKey = 'complaint_id';

    protected $fillable = [
        'student_id',
        'title',
        'description',
        'category',
        'photo',
        'status',
        'priority',
        'department',
        'assigned_to',
        'assigned_at',
        'resolved_at',
        'resolution',
        'actions_taken',
        'notify_student',
        'time_spent',
        'cost_incurred',
        'follow_up_required',
        'follow_up_date',
        'internal_notes',
        'image_path',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Complaint $complaint) {
            $existing = trim((string) ($complaint->ticket_number ?? ''));
            if ($existing === '') {
                $complaint->ticket_number = static::generateNextTicketNumber();
            }
            $complaint->status = static::normalizeStatus($complaint->status);
        });

        static::retrieved(function (Complaint $complaint) {
            $complaint->status = static::normalizeStatus($complaint->status);
        });

        static::saving(function (Complaint $complaint) {
            $complaint->status = static::normalizeStatus($complaint->status);
        });
    }

    /**
     * Next ticket CMP-001, CMP-002, … (numeric part at least 3 digits).
     */
    public static function generateNextTicketNumber(): string
    {
        $prefix = static::TICKET_PREFIX;
        $last = static::query()
            ->whereNotNull('ticket_number')
            ->where('ticket_number', 'like', $prefix . '%')
            ->orderByDesc('ticket_number')
            ->value('ticket_number');

        $next = 1;
        if ($last && preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', (string) $last, $m)) {
            $next = (int) $m[1] + 1;
        }

        $width = max(3, strlen((string) $next));

        return $prefix . str_pad((string) $next, $width, '0', STR_PAD_LEFT);
    }

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    /**
     * Staff user when `assigned_to` stores the staff user's id as a string.
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to', 'id');
    }

    public function scopeStatus($query, string $status)
    {
        return $query->whereIn('status', static::normalizeStatusVariants($status));
    }

    public function scopeStatusIn($query, array $statuses)
    {
        $variants = [];
        foreach ($statuses as $status) {
            $variants = array_merge($variants, static::normalizeStatusVariants($status));
        }
        return $query->whereIn('status', array_values(array_unique($variants)));
    }

    public static function normalizeStatusVariants(string $status): array
    {
        $normalized = static::normalizeStatus($status);
        switch ($normalized) {
            case self::STATUS_PENDING:
                return [self::STATUS_PENDING, self::STATUS_WAITING];
            case self::STATUS_IN_PROGRESS:
                return [self::STATUS_IN_PROGRESS, 'in progress'];
            case self::STATUS_RESOLVED:
                return [self::STATUS_RESOLVED, self::STATUS_COMPLETED, self::STATUS_DONE];
            case self::STATUS_CLOSED:
                return [self::STATUS_CLOSED];
            default:
                return [$normalized];
        }
    }

    public static function normalizeStatus($status): string
    {
        $normalized = strtolower(trim((string) ($status ?? '')));
        if ($normalized === '' || $normalized === self::STATUS_WAITING) {
            return self::STATUS_PENDING;
        }
        if ($normalized === 'in progress') {
            return self::STATUS_IN_PROGRESS;
        }
        if ($normalized === self::STATUS_COMPLETED || $normalized === self::STATUS_DONE) {
            return self::STATUS_RESOLVED;
        }
        if (in_array($normalized, [self::STATUS_PENDING, self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED, self::STATUS_CLOSED], true)) {
            return $normalized;
        }
        return str_replace(' ', '_', $normalized);
    }

    // Casts for proper data types
    protected $casts = [
        'student_id' => 'string',
        'assigned_to' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
        'follow_up_date' => 'date',
        'notify_student' => 'boolean',
        'time_spent' => 'float',
        'cost_incurred' => 'float',
    ];
}

