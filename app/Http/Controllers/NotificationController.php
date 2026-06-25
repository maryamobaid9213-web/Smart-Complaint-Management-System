<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function open($id)
    {
        $notification = Notification::findOrFail($id);

        // Role-safe access: students can open their own student_id notifications,
        // staff can open their own user_id notifications, admins can open admin broadcast ones.
        $user = Auth::user();
        $allowed = false;

        if ($user->isStudent()) {
            $allowed = (string) $notification->student_id === (string) ($user->student_id ?? '');
        } elseif ($user->isStaff()) {
            $allowed = (int) $notification->user_id === (int) $user->id;
        } elseif ($user->isAdmin()) {
            $allowed = $notification->student_id === null && $notification->user_id === null;
        }

        abort_unless($allowed, 403);

        // Mark as read, but never disable re-opening.
        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        $complaint = $this->resolveComplaintForNotification($notification, $user);
        if ($complaint) {
            if ($user->isAdmin()) {
                return redirect()->route('admin.complaint.detail', $complaint->complaint_id);
            }
            if ($user->isStaff()) {
                if ((string) $complaint->assigned_to === (string) $user->id) {
                    return redirect()->route('staff.complaints.view', $complaint->complaint_id);
                }

                return redirect()->route('staff.dashboard')->with('error', 'This complaint is not assigned to you.');
            }

            if ($user->isStudent()) {
                if ((string) $complaint->student_id === (string) ($user->student_id ?? '')) {
                    return redirect()->route('complaints.show', ['complaint' => $complaint->complaint_id]);
                }

                return redirect()->route('dashboard')->with('error', 'This complaint is not linked to your account.');
            }
        }

        // Fallback (still reusable/clickable every time).
        if ($user->isAdmin()) {
            return redirect()->route('admin.notifications');
        }
        if ($user->isStaff()) {
            return redirect()->route('staff.notifications');
        }

        return redirect()->route('student.notifications');
    }

    private function resolveComplaintForNotification(Notification $notification, $user): ?Complaint
    {
        // Preferred path if complaint_id exists on this runtime model/row.
        $complaintId = $notification->getAttribute('complaint_id');
        if ($complaintId !== null && $complaintId !== '') {
            $byId = Complaint::query()->where('complaint_id', $complaintId)->first();
            if ($byId) {
                return $byId;
            }
        }

        // Fallback: resolve by ticket number in message, e.g. "Ticket: CMP-001".
        if (preg_match('/(CMP-\d+)/i', (string) $notification->message, $match)) {
            $ticket = strtoupper($match[1]);
            $byTicket = Complaint::query()->where('ticket_number', $ticket)->first();
            if ($byTicket) {
                return $byTicket;
            }
        }

        // Last resort for staff assignment notifications without ticket text (supports older message text).
        $msg = (string) $notification->message;
        if ($user->isStaff() && (stripos($msg, 'new complaint to work on') !== false || stripos($msg, 'new complaint assigned to you') !== false)) {
            return Complaint::query()
                ->where('assigned_to', (string) $user->id)
                ->latest('assigned_at')
                ->latest('updated_at')
                ->first();
        }

        return null;
    }
}

