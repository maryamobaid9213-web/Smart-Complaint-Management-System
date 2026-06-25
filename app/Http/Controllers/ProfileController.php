<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->fresh();

        if ($user->isStaff()) {
            return view('staff.profile', compact('user'));
        }

        if ($user->isAdmin()) {
            return view('admin.profile', compact('user'));
        }

        $student = Student::where('email', $user->email)->first();

        if (! $student) {
            return redirect()->route('dashboard')->with('error', 'We could not find your student profile.');
        }

        return view('student.profile', compact('student', 'user'));
    }

    public function updatePicture(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = Auth::user();
        $oldPath = $user->profile_picture ?: $user->avatar;

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
            $user->avatar = $path;
            $user->save();
        }

        if ($oldPath && $oldPath !== $user->profile_picture && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        if ($request->expectsJson() || $request->ajax()) {
            $fresh = $user->fresh();

            return new JsonResponse([
                'success' => true,
                'message' => 'Your profile photo was updated.',
                'url' => $fresh->profile_image_url,
                'initials' => $fresh->initials,
            ]);
        }

        return back()->with('success', 'Your profile photo was updated.');
    }

    public function deletePicture(Request $request)
    {
        $user = Auth::user();
        $path = $user->profile_picture ?: $user->avatar;

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $user->profile_picture = null;
        $user->avatar = null;
        $user->save();

        $fresh = $user->fresh();

        if ($request->expectsJson() || $request->ajax()) {
            return new JsonResponse([
                'success' => true,
                'message' => 'Your profile photo was removed.',
                'url' => null,
                'initials' => $fresh->initials,
            ]);
        }

        return back()->with('success', 'Your profile photo was removed.');
    }
}
