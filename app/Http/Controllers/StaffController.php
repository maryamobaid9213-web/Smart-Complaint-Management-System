<?php

namespace App\Http\Controllers;

use App\Mail\StatusUpdateMail;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class StaffController extends Controller
{
    public function profile()
    {
        $user = Auth::user();

        return view('staff.profile', compact('user'));
    }

    public function dashboard()
    {
        $complaints = $this->assignedComplaintsQuery()->get();
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $assignedBase = $this->assignedComplaintsQuery();
        $totalAssigned = (clone $assignedBase)->count();
        $pendingAssigned = (clone $assignedBase)->whereIn('status', Complaint::normalizeStatusVariants('pending'))->count();
        $inProgressAssigned = (clone $assignedBase)->where('status', 'in_progress')->count();
        $resolvedAssigned = (clone $assignedBase)->whereIn('status', Complaint::normalizeStatusVariants('resolved'))->count();

        $monthStartBoundary = now()->subMonths(11)->startOfMonth();
        $countsByYm = (clone $assignedBase)
            ->where('created_at', '>=', $monthStartBoundary)
            ->get()
            ->groupBy(function (Complaint $c) {
                return $c->created_at->format('Y-m');
            })
            ->map(function ($group) {
                return $group->count();
            });

        $monthlyComplaintLabels = [];
        $monthlyComplaintCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $d = now()->subMonths($i)->startOfMonth();
            $ym = $d->format('Y-m');
            $monthlyComplaintLabels[] = $d->format('M Y');
            $monthlyComplaintCounts[] = (int) ($countsByYm[$ym] ?? 0);
        }

        $statusDistributionData = [
            'Pending' => $pendingAssigned,
            'In Progress' => $inProgressAssigned,
            'Resolved' => $resolvedAssigned,
        ];

        return view('staff.dashboard', compact(
            'complaints',
            'notifications',
            'totalAssigned',
            'pendingAssigned',
            'inProgressAssigned',
            'resolvedAssigned',
            'monthlyComplaintLabels',
            'monthlyComplaintCounts',
            'statusDistributionData'
        ));
    }

    public function assignedComplaints()
    {
        $complaints = $this->assignedComplaintsQuery()->get();

        return view('staff.assigned', compact('complaints'));
    }

    public function notifications()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('staff.notifications', compact('notifications'));
    }

    public function updateStatusPage()
    {
        $complaints = Complaint::query()
            ->where('assigned_to', (string) Auth::id())
            ->latest()
            ->get();

        return view('staff.update_status', compact('complaints'));
    }

    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'complaint_id' => 'required|exists:complaints,complaint_id',
            'status' => 'required|string|in:pending,in_progress,resolved,closed,waiting,completed',
        ]);

        $complaint = Complaint::query()->where('complaint_id', $validated['complaint_id'])->firstOrFail();

        if ((string) $complaint->assigned_to !== (string) Auth::id()) {
            abort(403, 'You are not assigned to this complaint.');
        }

        $complaint->status = $validated['status'];
        if ($complaint->status === 'resolved' && ! $complaint->resolved_at) {
            $complaint->resolved_at = now();
        }
        $complaint->save();

        return back()->with('success', 'Your action was successful.');
    }

    public function viewComplaint($id)
    {
        $complaint = Complaint::query()
            ->where('complaint_id', $id)
            ->where('assigned_to', (string) Auth::id())
            ->firstOrFail();

        return view('staff.view_complaint', compact('complaint'));
    }

    public function editComplaint($id)
    {
        $complaint = Complaint::query()->where('complaint_id', $id)->firstOrFail();

        abort_unless((string) $complaint->assigned_to === (string) Auth::id(), 403);

        return view('staff.edit_complaint', compact('complaint'));
    }

    public function updateComplaint(Request $request, $id)
    {
        $complaint = Complaint::query()->where('complaint_id', $id)->firstOrFail();

        abort_unless((string) $complaint->assigned_to === (string) Auth::id(), 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved,closed,waiting,completed',
            'resolution' => 'nullable|string|max:2000',
            'actions_taken' => 'nullable|string|max:1000',
            'time_spent' => 'nullable|numeric|min:0',
            'follow_up_required' => 'nullable|string|in:no,yes,monitoring',
            'follow_up_date' => 'nullable|date',
            'internal_notes' => 'nullable|string|max:1000',
            'remarks' => 'nullable|string|max:1000',
            'notify_student' => 'nullable|boolean',
            'notify_admin' => 'nullable|boolean',
            'show_resolution_summary' => 'nullable|boolean',
        ]);

        $complaint->status = $validated['status'];
        $complaint->resolution = $validated['resolution'] ?? null;
        $complaint->actions_taken = $validated['actions_taken'] ?? null;
        $complaint->time_spent = $validated['time_spent'] ?? null;
        $complaint->follow_up_required = $validated['follow_up_required'] ?? null;
        $complaint->follow_up_date = $validated['follow_up_date'] ?? null;
        // Keep DB schema intact: prefer internal_notes field; fall back to remarks for backwards compatibility
        $complaint->internal_notes = $validated['internal_notes'] ?? $validated['remarks'] ?? null;
        if ($complaint->status === 'resolved' && ! $complaint->resolved_at) {
            $complaint->resolved_at = now();
        }
        $complaint->save();

        $notifyAdmin = $request->boolean('notify_admin');

        if ($complaint->student_id !== null && $complaint->student_id !== '') {
            $complaint->loadMissing('student');
            $studentProfile = $complaint->student;
            $recipient = $studentProfile
                ? User::where('email', $studentProfile->email)->first()
                : null;
            $allowInApp = $recipient === null || $recipient->prefersSystemNotifications();

            if ($allowInApp) {
                Notification::create([
                    'student_id' => (string) $complaint->student_id,
                    'message' => $this->studentComplaintStatusNotice($complaint),
                    'user_id' => null,
                ]);
            }

            if ($recipient && trim((string) $recipient->email) !== '' && $recipient->prefersEmailNotifications()) {
                try {
                    $complaint->loadMissing('assignedUser');
                    Mail::to($recipient->email)->send(new StatusUpdateMail($complaint));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        // Notify admins when staff resolves and requested
        if ($request->user()?->isStaff()
            && $complaint->status === 'resolved'
            && $notifyAdmin
        ) {
            $admins = User::query()
                ->where('user_type', 'admin')
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();

            foreach ($admins as $admin) {
                if (! $admin->prefersEmailNotifications()) {
                    continue;
                }

                try {
                    Mail::to($admin->email)->send(new \App\Mail\AdminComplaintResolutionMail($complaint, $request->user()));
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            // Create a single in-app/database notification for admins (broadcast) if any admin prefers system notifications
            $hasAdminInApp = $admins->contains(function ($a) {
                return method_exists($a, 'prefersSystemNotifications') ? $a->prefersSystemNotifications() : true;
            });

            if ($hasAdminInApp) {
                $ticket = $complaint->ticket_number ?? ('#' . $complaint->complaint_id);
                $status = ucfirst(str_replace('_', ' ', $complaint->status));
                $staffName = method_exists($request->user(), 'getNameAttribute') ? $request->user()->getNameAttribute() ?? $request->user()->name : $request->user()->name;
                $time = now()->format('Y-m-d H:i');

                $message = "Complaint {$ticket} status changed to {$status} by {$staffName} at {$time}.";

                try {
                    Notification::create([
                        'message' => $message,
                        'student_id' => null,
                        'user_id' => null,
                    ]);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        return redirect()->route('staff.dashboard')->with('success', 'Your action was successful.');
    }

    /**
     * Plain-language in-app notice for students when complaint status changes.
     */
    private function studentComplaintStatusNotice(Complaint $complaint): string
    {
        $ticket = $complaint->ticket_number ?? ('#' . $complaint->complaint_id);

        return match ($complaint->status) {
            'pending' => "Your complaint ({$ticket}) is pending review.",
            'in_progress' => "Your complaint ({$ticket}) is in progress.",
            'resolved' => "Your complaint ({$ticket}) has been resolved.",
            'closed' => "Your complaint ({$ticket}) is closed.",
            default => "Your complaint ({$ticket}) was updated.",
        };
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function assignedComplaintsQuery()
    {
        return Complaint::query()
            ->where('assigned_to', (string) Auth::id())
            ->orderByDesc('created_at');
    }
}
