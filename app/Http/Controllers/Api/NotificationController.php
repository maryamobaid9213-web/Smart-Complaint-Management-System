<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\CourierService;

class NotificationController extends Controller
{
    public function __construct()
    {
        // Use web authentication for simplicity
        $this->middleware('auth');
    }

    public function getSettings(Request $request)
    {
        try {
            $user = Auth::user();
            $settings = $user->notification_settings ?? $this->getDefaultSettings();

            return response()->json([
                'success' => true,
                'settings' => $settings,
                'available_channels' => ['email', 'sms', 'push', 'slack', 'teams']
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get notification settings: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function updateSettings(Request $request)
    {
        try {
            $validated = $request->validate([
                'status_based' => 'sometimes|array',
                'status_based.notify_pending' => 'sometimes|boolean',
                'status_based.notify_in_progress' => 'sometimes|boolean',
                'status_based.notify_resolved' => 'sometimes|boolean',
                'status_based.notify_closed' => 'sometimes|boolean',
                'delayed_alerts' => 'sometimes|array',
                'delayed_alerts.notify_delayed_24h' => 'sometimes|boolean',
                'delayed_alerts.notify_delayed_48h' => 'sometimes|boolean',
                'delayed_alerts.notify_delayed_72h' => 'sometimes|boolean',
                'delayed_alerts.custom_threshold' => 'sometimes|integer|min:1|max:168',
                'priority_based' => 'sometimes|array',
                'priority_based.notify_urgent' => 'sometimes|boolean',
                'priority_based.notify_high' => 'sometimes|boolean',
                'priority_based.notify_medium' => 'sometimes|boolean',
                'priority_based.notify_low' => 'sometimes|boolean',
                'department_filtering' => 'sometimes|array',
                'department_filtering.all_departments' => 'sometimes|boolean',
                'department_filtering.dept_student_affairs' => 'sometimes|boolean',
                'department_filtering.dept_academic' => 'sometimes|boolean',
                'department_filtering.dept_it' => 'sometimes|boolean',
                'department_filtering.dept_facilities' => 'sometimes|boolean',
                'notification_schedule' => 'sometimes|array',
                'notification_schedule.notify_business_hours' => 'sometimes|boolean',
                'notification_schedule.timezone' => 'sometimes|string',
                'notification_schedule.dnd_start' => 'sometimes|string',
                'notification_schedule.dnd_end' => 'sometimes|string',
                'courier_api' => 'sometimes|array',
                'courier_api.default_channel' => 'sometimes|string|in:email,sms,push,slack,teams',
                'courier_api.fallback_channel' => 'sometimes|string|in:email,sms,push,slack,teams,',
                'courier_api.retry_failed' => 'sometimes|boolean',
                'notification_templates' => 'sometimes|array',
                'notification_templates.urgent_template' => 'sometimes|string',
                'notification_templates.regular_template' => 'sometimes|string',
                'notification_templates.include_attachments' => 'sometimes|boolean',
                'advanced_features' => 'sometimes|array',
                'advanced_features.escalation_enabled' => 'sometimes|boolean',
                'advanced_features.escalation_time' => 'sometimes|integer',
                'advanced_features.digest_enabled' => 'sometimes|boolean',
                'advanced_features.digest_time' => 'sometimes|string'
            ]);

            $user = Auth::user();
            
            // Merge with existing settings to preserve data not being updated
            $currentSettings = $user->notification_settings ?? $this->getDefaultSettings();
            $newSettings = array_merge_recursive($currentSettings, $validated);
            
            $user->notification_settings = $newSettings;
            $user->save();

            // Log the successful update
            Log::info('Notification settings updated for user: ' . $user->id, [
                'user_id' => $user->id,
                'updated_settings' => $validated
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Your action was successful.',
                'settings' => $user->fresh()->notification_settings
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please check the form and try again.',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Failed to update notification settings: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'Something went wrong. Please try again.'
            ], 500);
        }
    }

    public function sendTestNotification(Request $request)
    {
        try {
            $validated = $request->validate([
                'channel' => 'required|in:email,sms,push,slack,teams',
                'message' => 'required|string|max:1000'
            ]);

            // For now, simulate sending test notification
            $result = [
                'message_id' => 'test_' . uniqid(),
                'channel' => $validated['channel'],
                'status' => 'sent',
                'timestamp' => now()->toISOString()
            ];

            // You can implement actual Courier service here later
            // $courierService = app(CourierService::class);
            // $result = $courierService->sendTestNotification($validated);

            return response()->json([
                'success' => true,
                'message' => 'Your action was successful.',
                'channel' => $validated['channel'],
                'result' => $result
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send test notification: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getNotificationHistory(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Mock data for now - implement actual notification history later
            $history = [
                [
                    'id' => 1,
                    'type' => 'status_change',
                    'message' => 'Complaint #123 is now in progress.',
                    'timestamp' => now()->subHours(2)->toISOString(),
                    'read' => true
                ],
                [
                    'id' => 2,
                    'type' => 'delayed_alert',
                    'message' => 'Complaint #456 has been open for 48 hours.',
                    'timestamp' => now()->subHours(1)->toISOString(),
                    'read' => false
                ],
                [
                    'id' => 3,
                    'type' => 'priority_alert',
                    'message' => 'New urgent complaint #789 was assigned.',
                    'timestamp' => now()->subMinutes(30)->toISOString(),
                    'read' => false
                ]
            ];

            return response()->json([
                'success' => true,
                'history' => $history
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get notification history: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getNotificationStats(Request $request)
    {
        try {
            // Mock stats - implement actual statistics later
            $stats = [
                'total_notifications' => 156,
                'unread_notifications' => 23,
                'urgent_notifications' => 12,
                'delayed_alerts' => 8,
                'success_rate' => 95.2,
                'last_notification' => now()->subHours(2)->toISOString()
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get notification stats: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    private function getDefaultSettings()
    {
        return [
            'status_based' => [
                'notify_pending' => true,
                'notify_in_progress' => true,
                'notify_resolved' => true,
                'notify_closed' => false
            ],
            'delayed_alerts' => [
                'notify_delayed_24h' => false,
                'notify_delayed_48h' => true,
                'notify_delayed_72h' => true,
                'custom_threshold' => 24
            ],
            'priority_based' => [
                'notify_urgent' => true,
                'notify_high' => true,
                'notify_medium' => false,
                'notify_low' => false
            ],
            'department_filtering' => [
                'all_departments' => true,
                'dept_student_affairs' => false,
                'dept_academic' => false,
                'dept_it' => false,
                'dept_facilities' => false
            ],
            'notification_schedule' => [
                'notify_business_hours' => false,
                'timezone' => 'UTC+8',
                'dnd_start' => '22:00',
                'dnd_end' => '07:00'
            ],
            'courier_api' => [
                'default_channel' => 'email',
                'fallback_channel' => 'sms',
                'retry_failed' => true
            ],
            'notification_templates' => [
                'urgent_template' => 'default',
                'regular_template' => 'default',
                'include_attachments' => true
            ],
            'advanced_features' => [
                'escalation_enabled' => true,
                'escalation_time' => 4,
                'digest_enabled' => true,
                'digest_time' => '18:00'
            ]
        ];
    }
}