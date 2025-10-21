<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MoviderSMSService
{
    private $apiKey;
    private $apiSecret;
    private $baseUrl = 'https://api.movider.co/v1/sms';

    public function __construct()
    {
        $this->apiKey = config('services.movider.api_key', env('MOVIDER_API_KEY'));
        $this->apiSecret = config('services.movider.api_secret', env('MOVIDER_API_SECRET'));
    }

    /**
     * Send SMS via Movider API
     * 
     * @param string $to Phone number in E.164 format (e.g., 639171234567)
     * @param string $message SMS message content
     * @return array
     */
    public function sendSMS($to, $message)
    {
        // Ensure phone number starts with 63 (Philippines country code)
        $to = $this->formatPhoneNumber($to);

        try {
            $response = Http::asForm()->post($this->baseUrl, [
                'api_key' => $this->apiKey,
                'api_secret' => $this->apiSecret,
                'to' => $to,
                'text' => $message,
            ]);

            $statusCode = $response->status();
            $body = $response->json();

            if ($statusCode === 200) {
                Log::info('Movider SMS sent successfully', [
                    'to' => $to,
                    'status_code' => $statusCode,
                    'response' => $body
                ]);

                return [
                    'success' => true,
                    'provider' => 'Movider',
                    'message' => 'SMS sent successfully',
                    'response' => $body
                ];
            } else {
                Log::error('Movider SMS failed', [
                    'to' => $to,
                    'status_code' => $statusCode,
                    'response' => $body
                ]);

                return [
                    'success' => false,
                    'provider' => 'Movider',
                    'message' => 'Failed to send SMS',
                    'error' => $body['message'] ?? 'Unknown error',
                    'status_code' => $statusCode
                ];
            }
        } catch (\Exception $e) {
            Log::error('Movider SMS exception', [
                'to' => $to,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'provider' => 'Movider',
                'message' => 'SMS service error',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number to E.164 format (63XXXXXXXXXX)
     * 
     * @param string $phoneNumber
     * @return string
     */
    private function formatPhoneNumber($phoneNumber)
    {
        // Remove all non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // If starts with 0, replace with 63
        if (substr($phoneNumber, 0, 1) === '0') {
            $phoneNumber = '63' . substr($phoneNumber, 1);
        }

        // If doesn't start with 63, add it
        if (substr($phoneNumber, 0, 2) !== '63') {
            $phoneNumber = '63' . $phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Check SMS balance/credits (if Movider provides this endpoint)
     * 
     * @return array
     */
    public function checkBalance()
    {
        // Movider might have a balance check endpoint
        // For now, return a placeholder
        return [
            'success' => true,
            'provider' => 'Movider',
            'message' => 'Balance check not implemented yet',
            'balance' => 'Check your Movider dashboard'
        ];
    }
}
