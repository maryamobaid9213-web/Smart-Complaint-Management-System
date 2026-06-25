<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Complaint counts and chart series for the student complaints dashboard.
     * Resolved bucket includes both `resolved` and `closed` statuses.
     */
    public static function complaintDashboardMetrics(?string $studentId): array
    {
        $trendLabels = [];
        $trendCounts = [];
        $start = Carbon::now()->startOfDay()->subDays(6);
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $trendLabels[] = $day->format('M j');
            $trendCounts[] = 0;
        }

        if ($studentId === null || $studentId === '') {
            return [
                'total' => 0,
                'pending' => 0,
                'in_progress' => 0,
                'resolved' => 0,
                'trend_labels' => $trendLabels,
                'trend_counts' => $trendCounts,
            ];
        }

        $studentId = (string) $studentId;

        $total = Complaint::where('student_id', $studentId)->count();
        $pending = Complaint::where('student_id', $studentId)
            ->whereIn('status', Complaint::normalizeStatusVariants('pending'))
            ->count();
        $inProgress = Complaint::where('student_id', $studentId)->where('status', 'in_progress')->count();
        $resolved = Complaint::where('student_id', $studentId)
            ->whereIn('status', Complaint::normalizeStatusVariants('resolved'))
            ->orWhere('status', 'closed')
            ->count();

        $trendCounts = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $trendCounts[] = Complaint::where('student_id', $studentId)
                ->whereDate('created_at', $day->toDateString())
                ->count();
        }

        return [
            'total' => $total,
            'pending' => $pending,
            'in_progress' => $inProgress,
            'resolved' => $resolved,
            'trend_labels' => $trendLabels,
            'trend_counts' => $trendCounts,
        ];
    }

    public function settings()
    {
        abort_unless(auth()->check() && auth()->user()->isStudent(), 403);

        return view('student.settings', [
            'user' => auth()->user()->fresh(),
        ]);
    }

    public function profile()
    {
        $user = Auth::user();

        if ($user->isStaff()) {
            return redirect()->route('staff.dashboard')->with('error', 'Staff accounts do not use the student profile page.');
        }

        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return redirect()->route('dashboard')->with('error', 'We could not find your student profile.');
        }
        
        return view('student.profile', compact('student'));
    }
    
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return redirect()->route('dashboard')->with('error', 'We could not find your student profile.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'course' => 'nullable|string|max:255',
            'year_level' => 'nullable|integer|min:1|max:8',
            'department' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ], [
            'profile_picture.max' => 'Photos must be 2 MB or smaller.',
            'profile_picture.mimes' => 'Use a JPEG, PNG, GIF, or WEBP image.',
            'bio.max' => 'Bio must be 1000 characters or fewer.',
            'year_level.min' => 'Semester must be at least 1.',
            'year_level.max' => 'Semester must be 8 or less.',
        ]);
        
        $data = $request->only(['name', 'course', 'year_level', 'department', 'bio']);
        
        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($student->profile_picture && Storage::disk('public')->exists($student->profile_picture)) {
                Storage::disk('public')->delete($student->profile_picture);
            }
            
            // Ensure directory exists
            if (!Storage::disk('public')->exists('profile_pictures')) {
                Storage::disk('public')->makeDirectory('profile_pictures');
            }
            
            // Store new profile picture
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $data['profile_picture'] = $path;
        }
        
        $student->update($data);
        
        return redirect()->route('profile')->with('success', 'Your profile was updated.');
    }
}
