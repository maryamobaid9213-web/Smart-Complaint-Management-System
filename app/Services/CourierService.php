<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CourierService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.courier.api_key');
        $this->baseUrl = config('services.courier.base_url', 'https://api.courier.com');
    }

    public function sendNotification($recipient, $channel, $template, $data = [], $preferences = [])
    {
        try {
            $payload = [
                'message' => [
                    'to' => [
                        $channel => $recipient
                    ],
                    'template' => $template,
                    'data' => $data
                ]
            ];

            // Add preferences if provided
            if (!empty($preferences)) {
                $payload['message']['preferences'] = $preferences;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->post("{$this->baseUrl}/send", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Courier API error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Courier service error: ' . $e->getMessage());
            return null;
        }
    }

    public function getAvailableChannels()
    {
        return ['email', 'sms', 'push', 'slack', 'teams', 'whatsapp'];
    }

    public function getDeliveryStatus($messageId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json'
            ])->get("{$this->baseUrl}/messages/{$messageId}");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Courier API status error: ' . $response->body());
            return ['status' => 'unknown'];

        } catch (\Exception $e) {
            Log::error('Courier status check error: ' . $e->getMessage());
            return ['status' => 'error'];
        }
    }

    public function testConnection()
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json'
            ])->get("{$this->baseUrl}/channels");

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Courier API connection test failed: ' . $e->getMessage());
            return false;
        }
    }
}