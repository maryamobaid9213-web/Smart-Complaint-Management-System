<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'avatar',
        'profile_picture',
        'email',
        'phone',
        'position',
        'department',
        'gender',
        'registration_number',
        'password',
        'user_type',
        'notification_settings',
        'theme_mode',
        'email_notifications',
        'system_notifications',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'notification_settings' => 'array',
        'email_notifications' => 'boolean',
        'system_notifications' => 'boolean',
    ];

    /**
     * Check if user is a student
     */
    public function isStudent()
    {
        return $this->user_type === 'student';
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    /**
     * Check if user is staff (non-admin staff account).
     */
    public function isStaff()
    {
        return $this->user_type === 'staff';
    }

    /**
     * Check if user is a regular admin
     */
    public function isRegularAdmin()
    {
        return $this->isAdmin();
    }

    /**
     * Get the student profile for this user
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'email', 'email');
    }

    /**
     * Get the admin profile for this user
     */
    public function admin()
    {
        return $this->hasOne(Admin::class, 'email', 'email');
    }

    /**
     * Get the profile based on user type
     */
    public function profile()
    {
        if ($this->isStudent()) {
            return $this->student;
        }
        
        if ($this->isAdmin()) {
            return $this->admin;
        }

        return null;
    }

    /**
     * Email channel for complaint / system messages (JSON student_preferences or admin_preferences, then column).
     */
    public function prefersEmailNotifications(): bool
    {
        $settings = $this->notification_settings;
        if (is_array($settings)) {
            foreach (['student_preferences', 'admin_preferences'] as $key) {
                if (! isset($settings[$key]) || ! is_array($settings[$key])) {
                    continue;
                }
                if (array_key_exists('email_notifications', $settings[$key])) {
                    return (bool) $settings[$key]['email_notifications'];
                }
            }
        }

        if (array_key_exists('email_notifications', $this->attributes)) {
            return (bool) $this->email_notifications;
        }

        return true;
    }

    /**
     * In-app / database notifications for this account.
     */
    public function prefersSystemNotifications(): bool
    {
        $settings = $this->notification_settings;
        if (is_array($settings)) {
            foreach (['student_preferences', 'admin_preferences'] as $key) {
                if (! isset($settings[$key]) || ! is_array($settings[$key])) {
                    continue;
                }
                if (array_key_exists('system_notifications', $settings[$key])) {
                    return (bool) $settings[$key]['system_notifications'];
                }
            }
        }

        if (array_key_exists('system_notifications', $this->attributes)) {
            return (bool) $this->system_notifications;
        }

        return true;
    }

    /**
     * Get the user's name from their profile
     */
    public function getNameAttribute()
    {
        if ($this->isStaff()) {
            return $this->attributes['name'] ?? null;
        }

        if ($this->isStudent() && $this->student) {
            return $this->student->name;
        }
        
        if ($this->isAdmin() && $this->admin) {
            return $this->admin->name;
        }

        return $this->attributes['name'] ?? null;
    }

    /**
     * Student identifier from the linked `students` row (matches `complaints.student_id`).
     * For new accounts this matches `users.registration_number`.
     */
    public function getStudentIdAttribute()
    {
        if (! $this->isStudent()) {
            return null;
        }

        return $this->loadMissing('student')->student?->student_id;
    }

    /**
     * Unified profile image path (new column first, then legacy avatar).
     */
    public function getProfileImagePathAttribute(): ?string
    {
        return $this->profile_picture ?: $this->avatar;
    }

    /**
     * Public URL for profile image if available.
     */
    public function getProfileImageUrlAttribute(): ?string
    {
        $path = $this->profile_image_path;

        return $path ? asset('storage/' . ltrim($path, '/')) : null;
    }

    /**
     * Fallback initials for default avatar.
     */
    public function getInitialsAttribute(): string
    {
        $name = trim((string) ($this->name ?? 'U'));
        $parts = preg_split('/\s+/', $name) ?: [];
        $initials = '';

        foreach ($parts as $part) {
            if ($part !== '') {
                $initials .= strtoupper(substr($part, 0, 1));
            }
            if (strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'U';
    }

    /**
     * Work-unit options for staff (Manage Staff / Assign Complaint).
     *
     * @return array<string, string>
     */
   public static function staffDepartmentOptions(): array
{
   return [
    'General' => 'General',
    'Maintenance' => 'Maintenance',
    'Customer Campus Security' => 'Customer Campus Security',
    'IT' => 'IT',
    'Facilities Management' => 'Facilities Management',
    'Student Services' => 'Student Services',
    'Academic Affairs' => 'Academic Affairs',
    'Library' => 'Library Affairs',
    'Food Services' => 'Food Services',    
    'Transport' => 'Transport',  
   ];          
}

    /**
     * Label for admin "Assign to staff" dropdown: "Name — Position".
     */
    public function getStaffAssignOptionLabelAttribute(): string
    {
        $name = trim((string) ($this->name ?: 'Staff'));
        $position = trim((string) ($this->position ?? ''));

        if ($position === '') {
            $position = 'Staff Member';
        }

        return $name . ' — ' . $position;
    }
}
