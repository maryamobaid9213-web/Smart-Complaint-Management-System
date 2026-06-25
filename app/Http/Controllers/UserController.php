<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function updatePassword(Request $request)
    {
        abort_unless(auth()->check(), 403);

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (! Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Your password was updated.');
    }

    /**
     * Persist theme from the header toggle (JSON or form).
     */
    public function updateTheme(Request $request)
    {
        abort_unless(auth()->check(), 403);

        $validated = $request->validate([
            'theme_mode' => 'required|in:light,dark',
        ]);

        auth()->user()->update([
            'theme_mode' => $validated['theme_mode'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

}
