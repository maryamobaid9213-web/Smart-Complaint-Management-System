<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ValidRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function registrations()
    {
        $registrations = ValidRegistration::latest()->get();

        return view('admin.registrations', compact('registrations'));
    }

    public function addRegistration(Request $request)
    {
        $request->validate([
            'registration_number' => 'required|string|max:255|unique:valid_registrations,registration_number',
        ]);

        ValidRegistration::create([
            'registration_number' => trim($request->registration_number),
        ]);

        return back()->with('success', 'The registration number was added.');
    }

    public function staff()
    {
        $staff = User::where('user_type', 'staff')->latest()->get();

        return view('admin.manage_staff', compact('staff'));
    }

    public function editStaff(User $user)
    {
        abort_unless($user->user_type === 'staff', 403);

        return view('admin.edit_staff', ['staff' => $user]);
    }

    public function addStaff(Request $request)
    {
        $departmentKeys = array_keys(User::staffDepartmentOptions());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:32',
            'position' => 'nullable|string|max:255',
            'department' => ['nullable', 'string', 'max:255', Rule::in($departmentKeys)],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->filled('phone') ? trim($request->phone) : null,
            'position' => $request->filled('position') ? trim($request->position) : null,
            'department' => $request->filled('department') ? $request->department : null,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'user_type' => 'staff',
        ]);

        return back()->with('success', 'The staff member was added.');
    }

    public function updateStaff(Request $request, User $user)
    {
        abort_unless($user->user_type === 'staff', 403);

        if ($request->input('password') === '') {
            $request->merge(['password' => null]);
        }

        $departmentKeys = array_keys(User::staffDepartmentOptions());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:32',
            'position' => 'nullable|string|max:255',
            'department' => ['nullable', 'string', 'max:255', Rule::in($departmentKeys)],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->filled('phone') ? trim($request->phone) : null,
            'position' => $request->filled('position') ? trim($request->position) : null,
            'department' => $request->filled('department') ? $request->department : null,
            'gender' => $request->gender,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.staff')->with('success', 'The staff member was updated.');
    }

    public function deleteStaff(User $user)
    {
        abort_unless($user->user_type === 'staff', 403);
        $user->delete();

        return back()->with('success', 'The staff member was removed.');
    }
}
