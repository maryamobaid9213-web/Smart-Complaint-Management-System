<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Student or admin settings: theme, notification toggles (DB + notification_settings JSON).
     */
    public function updatePreferences(Request $request)
    {
        abort_unless($request->user(), 403);

        if ($request->routeIs('admin.settings.update')) {
            abort_unless($request->user()->isAdmin(), 403);
            $redirectRoute = 'admin.settings';
            $prefsKey = 'admin_preferences';
        } else {
            abort_unless($request->user()->isStudent(), 403);
            $redirectRoute = 'settings';
            $prefsKey = 'student_preferences';
        }

        $validated = $request->validate([
            'theme_mode' => 'required|in:light,dark',
        ]);

        $user = $request->user();
        $emailOn = $request->boolean('email_notifications');
        $systemOn = $request->boolean('system_notifications');

        $settings = is_array($user->notification_settings) ? $user->notification_settings : [];
        $settings[$prefsKey] = [
            'email_notifications' => $emailOn,
            'system_notifications' => $systemOn,
        ];

        $user->fill([
            'theme_mode' => $validated['theme_mode'],
            'email_notifications' => $emailOn,
            'system_notifications' => $systemOn,
            'notification_settings' => $settings,
        ]);
        $user->save();

        return redirect()->route($redirectRoute)
            ->with('success', 'Your settings were saved.');
    }
}
