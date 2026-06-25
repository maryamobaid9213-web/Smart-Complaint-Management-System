<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;

class ForgotPasswordController extends Controller
{
    /**
     * Send a reset link to the given user (blocked for staff accounts).
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->isStaff()) {
            return back()->withErrors([
                'email' => 'Password reset is not allowed for staff. Please contact admin.',
            ])->withInput($request->only('email'));
        }

        $table = config('auth.passwords.users.table', 'password_resets');
        if (! Schema::hasTable($table)) {
            return back()->withErrors([
                'email' => 'Password reset by email is not configured. Please use the reset password page or contact support.',
            ])->withInput($request->only('email'));
        }

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)])->withInput($request->only('email'));
    }
}
