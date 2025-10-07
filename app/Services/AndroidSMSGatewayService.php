<?php

namespace App\Services;

use AndroidSmsGateway\Client;
use AndroidSmsGateway\Domain\MessageBuilder;
use Illuminate\Support\Facades\Log;

class AndroidSMSGatewayService
{
    private $client;
    private $simSlot;
    private $deviceId;

    public function __construct()
    {
        $username = env('ANDROID_SMS_GATEWAY_USERNAME');
        $password = env('ANDROID_SMS_GATEWAY_PASSWORD');
        $serverUrl = env('ANDROID_SMS_GATEWAY_URL');
        $this->deviceId = env('ANDROID_SMS_GATEWAY_DEVICE_ID');
        $this->simSlot = env('ANDROID_SMS_GATEWAY_SIM_SLOT', 1);

        // Initialize client with credentials and server URL
        $this->client = new Client($username, $password, $serverUrl);
    }

    /**
     * Send SMS via Android Gateway
     * 
     * @param string $phoneNumber Phone number in 09XXXXXXXXX format
     * @param string $message Message content
     * @return array ['success' => bool, 'message' => string, 'message_id' => string|null]
     */
    public function sendSMS($phoneNumber, $message)
    {
        try {
            // Format phone number to international format
            $formattedNumber = $this->formatPhoneNumber($phoneNumber);

            Log::info('Android SMS Gateway - Sending SMS', [
                'phone' => $formattedNumber,
                'message' => $message,
                'sim_slot' => $this->simSlot
            ]);

            // Build message using the gateway's builder
            $smsMessage = (new MessageBuilder($message, [$formattedNumber]))
                ->setTtl(3600)                      // 1 hour expiry
                ->setSimNumber($this->simSlot)      // SIM slot from config
                ->setWithDeliveryReport(true)       // Request delivery confirmation
                ->setPriority(100)                  // High priority
                ->build();

            // Send message (Cloud mode - device ID is handled by authentication)
            $messageState = $this->client->SendMessage($smsMessage);
            $messageId = $messageState->ID();

            Log::info('Android SMS Gateway - Message sent successfully', [
                'message_id' => $messageId,
                'phone' => $formattedNumber
            ]);

            return [
                'success' => true,
                'message' => 'SMS sent successfully via Android Gateway',
                'message_id' => $messageId,
                'provider' => 'android'
            ];

        } catch (\Exception $e) {
            Log::error('Android SMS Gateway - Send failed', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send SMS: ' . $e->getMessage(),
                'message_id' => null,
                'provider' => 'android'
            ];
        }
    }

    /**
     * Format phone number to international format (+63XXXXXXXXXX)
     * 
     * @param string $phoneNumber
     * @return string
     */
    private function formatPhoneNumber($phoneNumber)
    {
        // Remove spaces, dashes, and parentheses
        $cleaned = preg_replace('/[\s\-\(\)]/', '', $phoneNumber);

        // Convert 09XXXXXXXXX to +639XXXXXXXXX
        if (preg_match('/^09\d{9}$/', $cleaned)) {
            return '+63' . substr($cleaned, 1);
        }

        // Already in +639XXXXXXXXX format
        if (preg_match('/^\+639\d{9}$/', $cleaned)) {
            return $cleaned;
        }

        // Already in 639XXXXXXXXX format
        if (preg_match('/^639\d{9}$/', $cleaned)) {
            return '+' . $cleaned;
        }

        // Return as-is if format is unrecognized
        return $cleaned;
    }

    /**
     * Get message status by ID
     * 
     * @param string $messageId
     * @return array
     */
    public function getMessageStatus($messageId)
    {
        try {
            $messageState = $this->client->GetMessageState($messageId);
            
            return [
                'success' => true,
                'status' => $messageState->State(),
                'message_id' => $messageId
            ];
        } catch (\Exception $e) {
            Log::error('Android SMS Gateway - Status check failed', [
                'message_id' => $messageId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'status' => 'unknown',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if Android Gateway is available
     * 
     * @return bool
     */
    public function isAvailable()
    {
        try {
            return !empty(env('ANDROID_SMS_GATEWAY_USERNAME')) && 
                   !empty(env('ANDROID_SMS_GATEWAY_PASSWORD'));
        } catch (\Exception $e) {
            return false;
        }
    }
}
