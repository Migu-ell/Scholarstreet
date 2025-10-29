<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IProgSMSService
{
    protected $apiToken;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiToken = env('IPROG_API_TOKEN');
        $this->baseUrl = 'https://sms.iprogtech.com/api/v1';
    }

    /**
     * Send SMS to single or multiple recipients
     */
    public function sendSMS($phoneNumber, $message)
    {
        try {
            // Format phone number (remove leading 0 if present, add 63)
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);

            Log::info('iProg SMS: Attempting to send SMS', [
                'phone' => $formattedPhone,
                'message_length' => strlen($message)
            ]);

            $response = Http::timeout(30)
                ->post("{$this->baseUrl}/sms_messages/send_bulk", [
                    'api_token' => $this->apiToken,
                    'phone_number' => $formattedPhone,
                    'message' => $message,
                ]);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status'] == 200) {
                Log::info('iProg SMS: Message sent successfully', [
                    'phone' => $formattedPhone,
                    'message_ids' => $result['message_ids'] ?? 'N/A'
                ]);

                return [
                    'success' => true,
                    'provider' => 'iProg',
                    'message' => $result['message'] ?? 'SMS sent successfully',
                    'message_id' => $result['message_ids'] ?? null
                ];
            }

            Log::warning('iProg SMS: Failed to send', [
                'phone' => $formattedPhone,
                'response' => $result
            ]);

            return [
                'success' => false,
                'provider' => 'iProg',
                'message' => $result['message'] ?? 'Failed to send SMS'
            ];

        } catch (\Exception $e) {
            Log::error('iProg SMS: Exception occurred', [
                'error' => $e->getMessage(),
                'phone' => $phoneNumber
            ]);

            return [
                'success' => false,
                'provider' => 'iProg',
                'message' => 'SMS service error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send OTP using iProg's dedicated OTP endpoint
     */
    public function sendOTP($phoneNumber, $customMessage = null)
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);

            Log::info('iProg OTP: Attempting to send OTP', [
                'phone' => $formattedPhone
            ]);

            $payload = [
                'api_token' => $this->apiToken,
                'phone_number' => $formattedPhone,
            ];

            // Add custom message if provided (must include :otp placeholder)
            if ($customMessage) {
                $payload['message'] = $customMessage;
            }

            $response = Http::timeout(30)
                ->post("{$this->baseUrl}/otp/send_otp", $payload);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status'] == 'success') {
                Log::info('iProg OTP: Sent successfully', [
                    'phone' => $formattedPhone,
                    'otp_code' => $result['data']['otp_code'] ?? 'N/A'
                ]);

                return [
                    'success' => true,
                    'provider' => 'iProg',
                    'otp_code' => $result['data']['otp_code'] ?? null,
                    'expires_at' => $result['data']['otp_code_expires_at'] ?? null,
                    'message' => $result['message'] ?? 'OTP sent successfully'
                ];
            }

            return [
                'success' => false,
                'provider' => 'iProg',
                'message' => $result['message'] ?? 'Failed to send OTP'
            ];

        } catch (\Exception $e) {
            Log::error('iProg OTP: Exception occurred', [
                'error' => $e->getMessage(),
                'phone' => $phoneNumber
            ]);

            return [
                'success' => false,
                'provider' => 'iProg',
                'message' => 'OTP service error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Verify OTP code
     */
    public function verifyOTP($phoneNumber, $otpCode)
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);

            $response = Http::timeout(30)
                ->post("{$this->baseUrl}/otp/verify_otp", [
                    'api_token' => $this->apiToken,
                    'phone_number' => $formattedPhone,
                    'otp' => $otpCode
                ]);

            $result = $response->json();

            return [
                'success' => $result['status'] === 'success',
                'message' => $result['message'] ?? 'Verification failed'
            ];

        } catch (\Exception $e) {
            Log::error('iProg OTP Verify: Exception occurred', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'OTP verification error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check SMS status
     */
    public function checkSMSStatus($messageId)
    {
        try {
            $response = Http::timeout(30)
                ->get("{$this->baseUrl}/sms_messages/status", [
                    'api_token' => $this->apiToken,
                    'message_id' => $messageId
                ]);

            $result = $response->json();

            return [
                'success' => $response->successful(),
                'status' => $result['message_status'] ?? 'unknown',
                'message' => $result
            ];

        } catch (\Exception $e) {
            Log::error('iProg Check Status: Exception occurred', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Check remaining credits
     */
    public function checkCredits()
    {
        try {
            $response = Http::timeout(30)
                ->get("{$this->baseUrl}/account/sms_credits", [
                    'api_token' => $this->apiToken
                ]);

            $result = $response->json();

            if ($response->successful() && isset($result['status']) && $result['status'] == 'success') {
                return [
                    'success' => true,
                    'credits' => $result['data']['load_balance'] ?? 0,
                    'message' => $result['message'] ?? 'Credits retrieved'
                ];
            }

            return [
                'success' => false,
                'credits' => 0,
                'message' => 'Failed to retrieve credits'
            ];

        } catch (\Exception $e) {
            Log::error('iProg Check Credits: Exception occurred', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'credits' => 0,
                'message' => 'Credits check error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number to international format (63XXXXXXXXXX)
     */
    protected function formatPhoneNumber($phoneNumber)
    {
        // Remove all non-numeric characters
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);

        // If starts with 0, replace with 63
        if (substr($cleaned, 0, 1) === '0') {
            return '63' . substr($cleaned, 1);
        }

        // If already starts with 63, return as is
        if (substr($cleaned, 0, 2) === '63') {
            return $cleaned;
        }

        // Otherwise, prepend 63
        return '63' . $cleaned;
    }

    /**
     * Get provider name for display
     */
    public function getProviderName()
    {
        return 'iProg SMS';
    }
}
