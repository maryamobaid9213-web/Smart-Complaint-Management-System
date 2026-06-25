<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\CourierController;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {

    // Health check endpoint
    Route::get('/health', function () {
        return response()->json([
            'status' => 'OK',
            'message' => 'Complaint System API is running',
            'timestamp' => now(),
            'version' => '1.0.0'
        ]);
    });

    // Public endpoints
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/token', [AuthController::class, 'generateToken']);
    
    // Session-based token generation (no password required)
    Route::middleware('auth:web')->post('/auth/session-token', [AuthController::class, 'generateSessionToken']);
    // Health check and version endpoints removed - SystemController not implemented

    // Need authentication endpoints
    Route::middleware('auth:sanctum')->group(function () {

        // Notification endpoints
        Route::prefix('notifications')->group(function () {
            Route::get('/settings', [\App\Http\Controllers\Api\NotificationController::class, 'getSettings']);
            Route::put('/settings', [\App\Http\Controllers\Api\NotificationController::class, 'updateSettings']);
            Route::post('/test', [\App\Http\Controllers\Api\NotificationController::class, 'sendTestNotification']);
            Route::get('/history', [\App\Http\Controllers\Api\NotificationController::class, 'getNotificationHistory']);
            Route::get('/stats', [\App\Http\Controllers\Api\NotificationController::class, 'getNotificationStats']);
        });

        // User profile endpoints - UserController not implemented

        // Admin endpoints - UserController not implemented

        // Webhook endpoints - WebhookController not implemented

        // Courier API integration endpoints
        Route::prefix('courier')->group(function () {
            Route::get('/channels', [CourierController::class, 'getAvailableChannels']);
            Route::post('/send', [CourierController::class, 'sendNotification']);
            Route::get('/status/{messageId}', [CourierController::class, 'getDeliveryStatus']);
            Route::get('/test-connection', [CourierController::class, 'testConnection']);
        });
    });
});