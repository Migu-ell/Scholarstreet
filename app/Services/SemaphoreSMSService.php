<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SemaphoreSMSService
{
    private $apiKey;
    private $senderName;
    private $baseUrl = 'https://api.semaphore.co/api/v4/messages';

    public function __construct()
    {
        $this->apiKey = config('services.sms.semaphore.api_key');
        $this->senderName = config('services.sms.semaphore.sender_name');
    }

    /**
     * Send SMS to a single recipient
     */
    public function sendSMS($phoneNumber, $message)
    {
        try {
            // Clean and format phone number
            $phoneNumber = $this->formatPhoneNumber($phoneNumber);
            
            $response = Http::post($this->baseUrl, [
                'apikey' => $this->apiKey,
                'number' => $phoneNumber,
                'message' => $message,
                'sendername' => $this->senderName
            ]);
            $rawBody = $response->body();
            $json = null;
            try { $json = $response->json(); } catch (\Throwable $t) { /* ignore parsing issues */ }

            if ($response->successful()) {
                $result = is_array($json) ? $json : [];
                Log::info("SMS sent successfully to {$phoneNumber}", [
                    'response' => $result,
                    'http_status' => $response->status(),
                ]);
                return [
                    'success' => true,
                    'provider' => 'Semaphore',
                    'message' => 'SMS sent successfully',
                    'message_id' => $result[0]['message_id'] ?? null,
                    'status' => $result[0]['status'] ?? 'sent',
                    'raw' => $result,
                ];
            }

            // Failure branch
            $errorMessage = 'Unknown error';
            if (is_array($json)) {
                $errorMessage = $json['message'] ?? $json['error'] ?? $errorMessage;
            } elseif ($rawBody) {
                $errorMessage = substr($rawBody, 0, 300);
            }

            Log::error("SMS failed to {$phoneNumber}", [
                'http_status' => $response->status(),
                'parsed' => $json,
                'raw' => $rawBody,
            ]);

            return [
                'success' => false,
                'provider' => 'Semaphore',
                'message' => $errorMessage,
                'error' => $errorMessage,
                'raw' => $json ?? $rawBody,
            ];
        } catch (\Exception $e) {
            Log::error('SMS Exception', [
                'message' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ]);
            return [
                'success' => false,
                'provider' => 'Semaphore',
                'message' => 'SMS service error: ' . $e->getMessage(),
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send SMS to multiple recipients
     */
    public function sendBulkSMS($phoneNumbers, $message)
    {
        $results = [];
        $successCount = 0;
        $failedCount = 0;

        foreach ($phoneNumbers as $phoneNumber) {
            $result = $this->sendSMS($phoneNumber, $message);
            $results[] = [
                'phone' => $phoneNumber,
                'result' => $result
            ];

            if ($result['success']) {
                $successCount++;
            } else {
                $failedCount++;
            }

            // Add small delay to avoid rate limiting
            usleep(100000); // 0.1 second delay
        }

        return [
            'total' => count($phoneNumbers),
            'success' => $successCount,
            'failed' => $failedCount,
            'details' => $results
        ];
    }

    /**
     * Format Philippine phone number
     */
    private function formatPhoneNumber($phoneNumber)
    {
        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Convert to Philippine format
        if (strlen($phone) == 11 && substr($phone, 0, 1) == '0') {
            // 09xxxxxxxxx -> 639xxxxxxxxx
            $phone = '63' . substr($phone, 1);
        } elseif (strlen($phone) == 10) {
            // 9xxxxxxxxx -> 639xxxxxxxxx
            $phone = '63' . $phone;
        } elseif (strlen($phone) == 12 && substr($phone, 0, 2) == '63') {
            // Already in correct format
            $phone = $phone;
        }

        return $phone;
    }

    /**
     * Check SMS balance
     */
    public function checkBalance()
    {
        try {
            $response = Http::get('https://api.semaphore.co/api/v4/account', [
                'apikey' => $this->apiKey
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return ['error' => 'Failed to check balance'];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get message status
     */
    public function getMessageStatus($messageId)
    {
        try {
            $response = Http::get("https://api.semaphore.co/api/v4/messages/{$messageId}", [
                'apikey' => $this->apiKey
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return ['error' => 'Failed to get message status'];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}