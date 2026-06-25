<?php
// Developed by Maryam

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\AssignComplaintMail;
use App\Mail\AdminComplaintResolutionMail;
use App\Mail\NewComplaintMail;
use App\Mail\StatusUpdateMail;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\User;
use App\Contracts\ComplaintServiceInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;


class ComplaintController extends Controller
{
    protected ComplaintServiceInterface $complaintService;

    public function __construct(ComplaintServiceInterface $complaintService)
    {
        $this->complaintService = $complaintService;
    }

    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->isStudent()) {
            return $this->dashboard($request);
        }

        $studentId = $request->query('student_id');
        if ($studentId) {
            return $this->dashboard($request);
        }

        return redirect()->route('login');
    }

    /**
     * Student home: complaint counts for the logged-in user only.
     */
    public function home(Request $request)
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::check() && Auth::user()->isStaff()) {
            return redirect()->route('staff.dashboard');
        }

        $totalComplaints = 0;
        $pendingComplaints = 0;
        $resolvedComplaints = 0;
        $notifications = collect();
        $studentUnreadCount = 0;
        $dashboardMetrics = StudentController::complaintDashboardMetrics(null);

        if (Auth::check() && auth()->user()->isStudent()) {
            $studentId = auth()->user()->student_id;

            if ($studentId !== null && $studentId !== '') {
                $studentId = (string) $studentId;

                $dashboardMetrics = StudentController::complaintDashboardMetrics($studentId);
                $totalComplaints = $dashboardMetrics['total'];
                $pendingComplaints = $dashboardMetrics['pending'];
                $resolvedComplaints = $dashboardMetrics['resolved'];

                $studentUnreadCount = Notification::where('student_id', $studentId)
                    ->where('is_read', false)
                    ->count();

                $notifications = Notification::where('student_id', $studentId)
                    ->latest()
                    ->take(5)
                    ->get();

                // Mark as read only when student intentionally opens notifications section.
                if ($request->boolean('notifications')) {
                    Notification::where('student_id', $studentId)
                        ->where('is_read', false)
                        ->update(['is_read' => true]);
                    $studentUnreadCount = 0;
                }
            }
        }

        return view('home', [
            'dashboardMetrics' => $dashboardMetrics,
            'totalComplaints' => $totalComplaints,
            'pendingComplaints' => $pendingComplaints,
            'resolvedComplaints' => $resolvedComplaints,
            'total' => $totalComplaints,
            'pending' => $pendingComplaints,
            'resolved' => $resolvedComplaints,
            'notifications' => $notifications,
            'studentUnreadCount' => $studentUnreadCount,
        ]);
    }

    /**
     * Student: full notifications list (no dashboard widgets).
     */
    public function studentNotifications()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! auth()->user()->isStudent()) {
            if (auth()->user()->isAdmin()) {
                return redirect()->route('admin.notifications');
            }

            if (auth()->user()->isStaff()) {
                return redirect()->route('staff.notifications');
            }

            return redirect()->route('login');
        }

        $studentId = auth()->user()->student_id;

        if ($studentId === null || $studentId === '') {
            return view('student.notifications', [
                'notifications' => collect(),
            ])->withErrors([
                'student' => 'Your account is not linked to a student profile. Contact support.',
            ]);
        }

        $studentId = (string) $studentId;

        Notification::where('student_id', $studentId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $notifications = Notification::where('student_id', $studentId)
            ->latest()
            ->get();

        return view('student.notifications', compact('notifications'));
    }

    public function dashboard(Request $request)
    {
        if (Auth::check() && Auth::user()->isStudent()) {
            $user = Auth::user();
            $studentId = $user->student_id;

            if ($studentId === null || $studentId === '') {
                return view('student.complaint_dashboard', [
                    'complaints' => $this->complaintService->getStudentComplaints('', []),
                    'studentId' => null,
                ])->withErrors([
                    'student' => 'Your account is not linked to a student profile. Contact support or finish registration.',
                ]);
            }

           // Get filters from request
            $filters = $request->only([
             'status',
             'category',
             'priority',
             'date_from',
             'date_to'
        ]);

             $complaints = $this->complaintService->getStudentComplaints($studentId, $filters);
            return view('student.complaint_dashboard', compact('complaints', 'studentId'));
        }
        
        // For backward compatibility with old URLs
        $studentId = $request->query('student_id'); 
        $complaints = collect(); // Empty collection for non-authenticated users
        
        if ($studentId) {
            // Get filters from request
            $filters = $request->only(['status', 'category', 'priority', 'date_from', 'date_to']);
            
            // Use facade to get complaints
            $complaints = $this->complaintService->getStudentComplaints($studentId, $filters);
        }
        
        return view('student.complaint_dashboard', compact('complaints', 'studentId'));
    }

    // Show form to create a new complaint
    public function create(Request $request)
    {
        if (Auth::check() && Auth::user()->isStaff()) {
            return redirect()->route('staff.dashboard')->with('error', 'Staff cannot submit complaints here. Use your staff dashboard.');
        }

        // Check if user is authenticated
        if (Auth::check() && Auth::user()->isStudent()) {
            $user = Auth::user();
            $studentId = $user->student_id;
            return view('student.complaint_create', compact('studentId'));
        }
        
        // For backward compatibility with old URLs
        $studentId = $request->query('student_id');
        return view('student.complaint_create', compact('studentId'));
    }

    // Store a newly created complaint in the database
    public function store(Request $request)
    {
        if (Auth::check() && Auth::user()->isStudent()) {
            $studentId = Auth::user()->student_id;
            if ($studentId === null || $studentId === '') {
                return back()
                    ->withErrors(['student' => 'Your account is not linked to a student profile. Sign out and register again, or contact support.'])
                    ->withInput();
            }
        } else {
            $request->validate([
                'student_id' => 'required|string|max:20',
            ]);
            $studentId = $request->input('student_id');
        }

        // Validate here so ValidationException is not swallowed by the generic catch below.
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:50',
            'priority' => 'required|in:low,medium,high',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ], [
            'photo.max' => 'Photos must be 5 MB or smaller.',
        ]);

        $validated['student_id'] = $studentId;

        try {
            $complaint = $this->complaintService->createComplaint($validated);
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput();
        }

        $submitterName = Auth::check() && auth()->user() ? auth()->user()->name : 'Student';
        Notification::create([
            'message' => 'New complaint from ' . $submitterName . ' (Ticket: ' . $complaint->ticket_number . ')',
            'student_id' => null,
        ]);

        $this->notifyAdminsAboutNewComplaint($complaint);

        if (Auth::check()) {
            return redirect()->route('complaints.index')
                ->with('success', 'Your complaint has been submitted.');
        }

        return redirect()->route('complaints.index', ['student_id' => $studentId])
            ->with('success', 'Your complaint has been submitted.');
    }

    // Show a single complaint by ID 
    public function show(Request $request, $complaint)
    {
        // Get student_id from authenticated user or query param
        $studentId = null;
        if (Auth::check() && Auth::user()->isStudent()) {
            $studentId = Auth::user()->student_id;
        } else {
            $studentId = $request->query('student_id');
        }

        // Find complaint details
        $complaint = Complaint::findOrFail($complaint);

        // Calculate progress width based on status
        $progressWidth = 33; 
        switch($complaint->status) {
            case 'pending':
                $progressWidth = 33;
                break;
            case 'in_progress':
                $progressWidth = 66;
                break;
            case 'resolved':
                $progressWidth = 100;
                break;
            default:
                $progressWidth = 33;
        }

        return view('student.complaint_detail', compact('complaint', 'studentId', 'progressWidth'));
    }

    // Show form to edit a complaint
    public function edit(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->isStudent()) {
            $studentId = Auth::user()->student_id;
        } else {
            $studentId = $request->query('student_id');
        }

        $complaint = Complaint::where('student_id', $studentId)->findOrFail($id);

        return view('student.complaint_edit', compact('complaint', 'studentId'));
    }

    // Update a complaint
    public function update(Request $request, $id)
    {
        $studentId = $request->input('student_id');

        $complaint = Complaint::where('student_id', $studentId)->findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ], [
            'photo.max' => 'Photos must be 5 MB or smaller.',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('complaint_photos', 'public');
            $complaint->photo = $photoPath;
        }

        $complaint->title = $validated['title'];
        $complaint->description = $validated['description'];
        $complaint->category = $validated['category'];
        $complaint->save();

        return redirect()->route('complaints.show', ['complaint' => $complaint->complaint_id, 'student_id' => $studentId])
            ->with('success', 'Your complaint was updated.');
    }

    // Delete a complaint
    public function destroy(Request $request, $id)
    {
        $studentId = $request->input('student_id');
        
        // Find the complaint
        $complaint = Complaint::findOrFail($id);
        
        // Check if user is authorized to delete this complaint
        // Either the student_id matches or the authenticated user owns it
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isStudent() && (string) $user->student_id !== (string) $complaint->student_id) {
                abort(403, 'You can only delete your own complaints.');
            }
        } else {
            // For non-authenticated users, check student_id parameter
            if ($studentId != $complaint->student_id) {
                abort(403, 'You can only delete your own complaints.');
            }
        }
        
        // Additional check: Only allow deletion of pending complaints
        if ($complaint->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'You can only delete complaints that are still pending.');
        }
        
        $complaint->delete();

        return redirect()->route('complaints.index', ['student_id' => $studentId])
            ->with('success', 'Your complaint was deleted.');
    }

    // Admin dashboard (summary counts only)
    public function adminDashboard(Request $request)
    {
        $totalComplaints = Complaint::count();
        $pendingComplaints = Complaint::whereIn('status', Complaint::normalizeStatusVariants('pending'))->count();
        $inProgressComplaints = Complaint::where('status', 'in_progress')->count();
        $resolvedComplaints = Complaint::whereIn('status', Complaint::normalizeStatusVariants('resolved'))->count();
        $highPriorityComplaints = Complaint::where('priority', 'high')->count();

        $statusChartData = [
            'Pending' => $pendingComplaints,
            'In progress' => $inProgressComplaints,
            'Resolved' => $resolvedComplaints,
            'Closed' => Complaint::where('status', 'closed')->count(),
        ];

        $priorityChartData = [
            'High' => $highPriorityComplaints,
            'Medium' => Complaint::where('priority', 'medium')->count(),
            'Low' => Complaint::where('priority', 'low')->count(),
        ];

        $recentComplaints = Complaint::query()
            ->latest('created_at')
            ->take(8)
            ->get();

        $notifications = Notification::whereNull('student_id')
            ->whereNull('user_id')
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Notification $notification) {
                $resolvedComplaintId = $notification->getAttribute('complaint_id');

                if (empty($resolvedComplaintId) && preg_match('/(CMP-\d+)/i', (string) $notification->message, $match)) {
                    $ticket = strtoupper($match[1]);
                    $resolvedComplaintId = Complaint::query()
                        ->where('ticket_number', $ticket)
                        ->value('complaint_id');
                }

                $notification->setAttribute('resolved_complaint_id', $resolvedComplaintId);

                return $notification;
            });
        $unreadCount = Notification::whereNull('student_id')->whereNull('user_id')->where('is_read', false)->count();

        return view('admin.dashboard', compact(
            'totalComplaints',
            'pendingComplaints',
            'inProgressComplaints',
            'resolvedComplaints',
            'highPriorityComplaints',
            'statusChartData',
            'priorityChartData',
            'recentComplaints',
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Admin: all notifications (marks unread as read when viewed).
     */
    public function adminNotifications()
    {
        $notifications = Notification::whereNull('student_id')->whereNull('user_id')->latest()->get();
        Notification::whereNull('student_id')->whereNull('user_id')->where('is_read', false)->update(['is_read' => true]);

        return view('admin.notifications', compact('notifications'));
    }

    /**
     * Admin: full complaints list with filters (moved from dashboard).
     */
    public function manage(Request $request)
    {
        $complaints = $this->getAdminFilteredComplaints($request, true);

        return view('admin.manage_complaints', compact('complaints'));
    }

    /**
     * Admin: choose a complaint to assign (links to existing assign flow).
     */
    public function assign(Request $request)
    {
        $complaints = $this->getAdminFilteredComplaints($request);

        return view('admin.assign_complaints', compact('complaints'));
    }

    /**
     * Admin: choose a complaint to update status (links to existing update flow).
     * Named updateComplaints because student-facing update() already exists on this controller.
     */
    public function updateComplaints(Request $request)
    {
        $complaints = $this->getAdminFilteredComplaints($request);

        return view('admin.update_complaints', compact('complaints'));
    }

    /**
     * Admin: simple reports overview.
     */
    public function reports(Request $request)
    {
        $totalComplaints = Complaint::count();
        $pendingComplaints = Complaint::whereIn('status', Complaint::normalizeStatusVariants('pending'))->count();
        $inProgressComplaints = Complaint::where('status', 'in_progress')->count();
        $resolvedComplaints = Complaint::whereIn('status', Complaint::normalizeStatusVariants('resolved'))->count();
        $closedComplaints = Complaint::where('status', 'closed')->count();

        return view('admin.reports', compact(
            'totalComplaints',
            'pendingComplaints',
            'inProgressComplaints',
            'resolvedComplaints',
            'closedComplaints'
        ));
    }

    /**
     * Admin: simple settings placeholder.
     */
    public function settings()
    {
        return view('admin.settings');
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Models\Complaint>|\Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    private function getAdminFilteredComplaints(Request $request, bool $paginate = false)
    {
        $filters = $request->only(['status', 'category', 'priority', 'q']);
        $query = Complaint::query()->with('student');

        if (! empty($filters['q'])) {
            $term = trim((string) $filters['q']);
            $query->where(function ($search) use ($term) {
                $search->where('title', 'like', '%' . $term . '%')
                    ->orWhere('student_id', 'like', '%' . $term . '%')
                    ->orWhere('ticket_number', 'like', '%' . $term . '%')
                    ->orWhereHas('student', function ($studentQuery) use ($term) {
                        $studentQuery->where('name', 'like', '%' . $term . '%')
                            ->orWhere('email', 'like', '%' . $term . '%');
                    });
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }
        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        $query->orderBy('created_at', 'desc');

        if ($paginate) {
            return $query->paginate(10)->withQueryString();
        }

        return $query->get();
    }

    // Admin complaint detail
    public function adminComplaintDetail(Request $request, $complaintId)
    {
        $complaint = Complaint::findOrFail($complaintId);
        return view('admin.complaint_detail', compact('complaint'));
    }

    // Admin assign complaint
    public function adminComplaintAssign(Request $request, $complaintId)
    {
        $complaint = Complaint::findOrFail($complaintId);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'department' => 'required|string|max:255',
                'assigned_to' => [
                    'required',
                    'string',
                    'max:32',
                    Rule::exists('users', 'id')->where('user_type', 'staff'),
                ],
                'priority' => 'required|string|in:low,medium,high',
                'status' => 'required|string|in:pending,in_progress,resolved,closed,waiting,completed',
                'assignment_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|string|in:assign,reject',
            ]);

            $previousStatus = $complaint->status;

            $complaint->department = $validated['department'];
            $complaint->assigned_to = (string) $validated['assigned_to'];
            $complaint->priority = $validated['priority'];
            $complaint->status = $validated['status'];
            $complaint->assigned_at = now();

            if ($validated['action'] === 'reject') {
                $complaint->status = 'closed';
                $complaint->resolution = $validated['assignment_notes'] ?? 'This complaint was closed as invalid.';
                $complaint->resolved_at = now();
            }

            if (!empty($validated['assignment_notes'])) {
                $complaint->resolution = $validated['assignment_notes'];
            }

            if ($complaint->status === 'resolved' && ! $complaint->resolved_at) {
                $complaint->resolved_at = now();
            }

            $complaint->save();

            if (($validated['action'] ?? 'assign') !== 'reject') {
                Notification::create([
                    'user_id' => (int) $validated['assigned_to'],
                    'message' => 'You have a new complaint to work on (Ticket: ' . $complaint->ticket_number . ')',
                    'student_id' => null,
                ]);

                $this->notifyAssignedStaffAboutComplaint($complaint);
            }

            $this->notifyStudentComplaintStatusIfApplicable($complaint, $previousStatus);

            return redirect()->route('admin.complaint.detail', $complaint->complaint_id)
                ->with('success', 'Your action was successful.');
        }

        $staffQuery = User::where('user_type', 'staff');
        if (Schema::hasColumn('users', 'position')) {
            $staffQuery->orderBy('position');
        } elseif (Schema::hasColumn('users', 'department')) {
            $staffQuery->orderBy('department');
        }
        $staffMembers = $staffQuery
            ->orderBy('name')
            ->orderBy('email')
            ->get();

        $analysis = $this->analyzeComplaint($complaint);

        return view('admin.complaint_assign', array_merge(
            compact('complaint', 'staffMembers'),
            [
                'detectedKeywords' => $analysis['keywords'],
                'detectedCategory' => $analysis['category'],
                'recommendedPriority' => $analysis['priority'],
                'duplicateComplaints' => $analysis['duplicates'],
                'confidence' => $analysis['confidence'],
                'priorityReason' => $analysis['priorityReason'],
            ]
        ));
    }

    /**
     * Rule-based analysis from title and description (assign page suggestions).
     *
     * @return array{keywords: array<int, string>, category: string, priority: string, duplicates: \Illuminate\Support\Collection, confidence: string, priorityReason: string}
     */
    private function analyzeComplaint(Complaint $complaint): array
    {
        $text = strtolower(trim((string) $complaint->title).' '.trim((string) ($complaint->description ?? '')));

        $categoryNeedles = [
            'Food Services' => ['food', 'canteen', 'meal'],
            'Facility' => ['water', 'washroom', 'toilet', 'dirty', 'clean'],
            'Academic' => ['teacher', 'sir', 'class', 'lecture', 'course'],
            'IT' => ['system', 'wifi', 'internet', 'portal'],
        ];

        $categoryOrder = ['Food Services', 'Facility', 'Academic', 'IT'];
        $scores = array_fill_keys($categoryOrder, 0);
        $keywords = [];
        $seen = [];

        foreach ($categoryNeedles as $categoryLabel => $needles) {
            foreach ($needles as $needle) {
                if (! Str::contains($text, $needle)) {
                    continue;
                }
                $scores[$categoryLabel]++;
                if (! isset($seen[$needle])) {
                    $seen[$needle] = true;
                    $keywords[] = $needle;
                }
            }
        }

        $bestScore = max($scores);
        $category = 'General';
        if ($bestScore > 0) {
            foreach ($categoryOrder as $label) {
                if ($scores[$label] === $bestScore) {
                    $category = $label;
                    break;
                }
            }
        }

        $priority = 'medium';
        $priorityReason = 'No urgent words found. Default priority applies.';

        if (Str::contains($text, 'urgent') || Str::contains($text, 'emergency')) {
            $priority = 'high';
            $priorityReason = 'Urgent words were found in the complaint.';
        } elseif (Str::contains($text, 'delay') || Str::contains($text, 'late') || Str::contains($text, 'slow')) {
            $priority = 'low';
            $priorityReason = 'Words about delays were found. A lower priority is suggested.';
        }

        $title = trim((string) $complaint->title);
        $duplicates = collect();

        if ($title !== '') {
            $like = '%'.addcslashes($title, '%_\\').'%';
            $duplicates = Complaint::query()
                ->where('complaint_id', '!=', $complaint->complaint_id)
                ->where('title', 'LIKE', $like)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return [
            'keywords' => $keywords,
            'category' => $category,
            'priority' => $priority,
            'duplicates' => $duplicates,
            'confidence' => '80%',
            'priorityReason' => $priorityReason,
        ];
    }

    // Admin update complaint status
    public function adminComplaintUpdate(Request $request, $complaintId)
    {
        $complaint = Complaint::findOrFail($complaintId);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'new_status' => 'required|string|in:pending,in_progress,resolved,closed,waiting,completed',
                'resolution' => 'nullable|string|max:2000',
                'actions_taken' => 'nullable|string|max:1000',
                'time_spent' => 'nullable|numeric|min:0',
                'cost_incurred' => 'nullable|numeric|min:0',
                'follow_up_required' => 'nullable|string|in:no,yes,monitoring',
                'follow_up_date' => 'nullable|date',
                'internal_notes' => 'nullable|string|max:1000',
                'notify_admin' => 'nullable|boolean',
            ]);

            $previousStatus = $complaint->status;

            $complaint->status = $validated['new_status'];
            $complaint->resolution = $validated['resolution'] ?? null;
            $complaint->actions_taken = $validated['actions_taken'] ?? null;
            $complaint->time_spent = $validated['time_spent'] ?? null;
            $complaint->cost_incurred = $validated['cost_incurred'] ?? null;
            $complaint->follow_up_required = $validated['follow_up_required'] ?? null;
            $complaint->follow_up_date = $validated['follow_up_date'] ?? null;
            $complaint->internal_notes = $validated['internal_notes'] ?? null;
            $complaint->notify_student = $request->boolean('notify_student');
            $notifyAdmin = $request->boolean('notify_admin');

            if ($complaint->status === 'resolved' && ! $complaint->resolved_at) {
                $complaint->resolved_at = now();
            }

            $complaint->save();

            if ($request->user()?->isStaff()
                && $previousStatus !== 'resolved'
                && $complaint->status === 'resolved'
                && $notifyAdmin
            ) {
                $this->notifyAdminsWhenStaffResolvesComplaint($complaint, $request->user());
            }

            if ($complaint->student_id && $previousStatus !== $complaint->status) {
                $complaint->loadMissing('student');
                $studentProfile = $complaint->student;
                $recipient = $studentProfile
                    ? User::where('email', $studentProfile->email)->first()
                    : null;

                $allowInApp = $recipient === null || $recipient->prefersSystemNotifications();

                if ($allowInApp) {
                    Notification::create([
                        'message' => $this->studentComplaintStatusNotice($complaint),
                        'student_id' => (string) $complaint->student_id,
                    ]);
                }
            }

            $this->notifyStudentComplaintStatusIfApplicable(
                $complaint,
                $previousStatus,
                $complaint->notify_student
            );

            return redirect()->route('admin.complaint.detail', $complaint->complaint_id)
                ->with('success', 'Your action was successful.');
        }

        $statusHistory = [];

        return view('admin.complaint_update', compact('complaint', 'statusHistory'));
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

    private function notifyAdminsAboutNewComplaint(Complaint $complaint): void
    {
        $admins = User::query()
            ->where('user_type', 'admin')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        if ($admins->isEmpty()) {
            return;
        }

        foreach ($admins as $admin) {
            if (! $admin->prefersEmailNotifications()) {
                continue;
            }

            try {
                Mail::to($admin->email)->send(new NewComplaintMail($complaint));
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    private function notifyAdminsWhenStaffResolvesComplaint(Complaint $complaint, User $staff): void
    {
        $admins = User::query()
            ->where('user_type', 'admin')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        if ($admins->isEmpty()) {
            return;
        }

        foreach ($admins as $admin) {
            if (! $admin->prefersEmailNotifications()) {
                continue;
            }

            try {
                Mail::to($admin->email)->send(new AdminComplaintResolutionMail($complaint, $staff));
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    private function notifyAssignedStaffAboutComplaint(Complaint $complaint): void
    {
        if (empty($complaint->assigned_to)) {
            return;
        }

        $assignedStaff = User::query()
            ->where('id', $complaint->assigned_to)
            ->where('user_type', 'staff')
            ->first();

        if ($assignedStaff === null || trim((string) $assignedStaff->email) === '') {
            return;
        }

        if (! $assignedStaff->prefersEmailNotifications()) {
            return;
        }

        try {
            Mail::to($assignedStaff->email)->send(new AssignComplaintMail($complaint, $assignedStaff));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function notifyStudentComplaintStatusIfApplicable(Complaint $complaint, string $previousStatus, bool $notifyStudent = true): void
    {
        $newStatus = $complaint->status;

        if (! $notifyStudent) {
            return;
        }

        if ($previousStatus === $newStatus) {
            return;
        }

        $complaint->loadMissing('student', 'assignedUser');
        $student = $complaint->student;

        if ($student === null || trim((string) $student->email) === '') {
            Log::warning('Complaint status email skipped: missing student or email.', [
                'complaint_id' => $complaint->complaint_id,
                'student_id' => $complaint->student_id,
            ]);

            return;
        }

        $recipientUser = User::where('email', $student->email)->first();
        if ($recipientUser && ! $recipientUser->prefersEmailNotifications()) {
            return;
        }

        try {
            Mail::to($student->email)->send(new StatusUpdateMail($complaint));
        } catch (\Throwable $e) {
            report($e);
        }
    }

}

