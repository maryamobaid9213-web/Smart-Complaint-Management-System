<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CourierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourierController extends Controller
{
    protected $courierService;

    public function __construct(CourierService $courierService)
    {
        $this->courierService = $courierService;
    }

    /**
     * Get available Courier channels
     */
    public function getAvailableChannels(): JsonResponse
    {
        try {
            $channels = $this->courierService->getAvailableChannels();
            
            return response()->json([
                'success' => true,
                'channels' => $channels
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get Courier channels: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Send notification via Courier
     */
    public function sendNotification(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipient' => 'required|string',
            'channel' => 'required|string',
            'template' => 'required|string',
            'data' => 'array',
            'preferences' => 'array'
        ]);

        try {
            $messageId = $this->courierService->sendNotification(
                $validated['recipient'],
                $validated['channel'],
                $validated['template'],
                $validated['data'] ?? [],
                $validated['preferences'] ?? []
            );

            return response()->json([
                'success' => true,
                'message_id' => $messageId,
                'message' => 'Your action was successful.'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send notification via Courier: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get delivery status for a message
     */
    public function getDeliveryStatus(string $messageId): JsonResponse
    {
        try {
            $status = $this->courierService->getDeliveryStatus($messageId);
            
            return response()->json([
                'success' => true,
                'status' => $status
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get delivery status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Test Courier API connection
     */
    public function testConnection(): JsonResponse
    {
        try {
            $isConnected = $this->courierService->testConnection();
            
            if ($isConnected) {
                return response()->json([
                    'success' => true,
                    'message' => 'The messaging service is connected.'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'The messaging service could not connect.'
            ], 500);
        } catch (\Exception $e) {
            Log::error('Courier API connection test failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}