<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

class UnifiedSMSService
{
    protected $iProgService;
    protected $moviderService;
    protected $provider;

    public function __construct()
    {
        $this->iProgService = new IProgSMSService();
        $this->moviderService = new MoviderSMSService();
        $this->provider = config('services.sms.provider', 'both');
    }

    public function sendSMS($phone, $message)
    {
        Log::info('UnifiedSMSService: Attempting to send SMS', [
            'phone' => $phone,
            'provider' => $this->provider
        ]);

        if ($this->provider === 'iprog' || $this->provider === 'both') {
            try {
                $result = $this->sendViaIProg($phone, $message);
                if ($result['success']) {
                    return $result;
                }
                Log::warning('iProg SMS failed, trying fallback', ['error' => $result['error'] ?? 'Unknown error']);
            } catch (Exception $e) {
                Log::error('iProg SMS exception: ' . $e->getMessage());
            }
        }

        if ($this->provider === 'movider' || $this->provider === 'both') {
            try {
                $result = $this->sendViaMovider($phone, $message);
                if ($result['success']) {
                    return $result;
                }
                Log::error('Movider SMS also failed', ['error' => $result['error'] ?? 'Unknown error']);
            } catch (Exception $e) {
                Log::error('Movider SMS exception: ' . $e->getMessage());
            }
        }

        return [
            'success' => false,
            'error' => 'All SMS providers failed'
        ];
    }

    protected function sendViaIProg($phone, $message)
    {
        try {
            $result = $this->iProgService->sendSMS($phone, $message);
            
            if ($result['success']) {
                Log::info('iProg SMS sent successfully', [
                    'phone' => $phone,
                    'message_id' => $result['message_id'] ?? null
                ]);
                
                return [
                    'success' => true,
                    'provider' => 'iprog',
                    'message_id' => $result['message_id'] ?? null,
                    'credits_used' => $result['credits_used'] ?? 1
                ];
            }

            return [
                'success' => false,
                'provider' => 'iprog',
                'error' => $result['error'] ?? 'Unknown iProg error'
            ];
        } catch (Exception $e) {
            Log::error('iProg SMS error: ' . $e->getMessage());
            return [
                'success' => false,
                'provider' => 'iprog',
                'error' => $e->getMessage()
            ];
        }
    }

    protected function sendViaMovider($phone, $message)
    {
        try {
            $result = $this->moviderService->sendSMS($phone, $message);
            
            if ($result['success']) {
                Log::info('Movider SMS sent successfully', [
                    'phone' => $phone
                ]);
                
                return [
                    'success' => true,
                    'provider' => 'movider',
                    'message_id' => $result['message_id'] ?? null
                ];
            }

            return [
                'success' => false,
                'provider' => 'movider',
                'error' => $result['error'] ?? 'Unknown Movider error'
            ];
        } catch (Exception $e) {
            Log::error('Movider SMS error: ' . $e->getMessage());
            return [
                'success' => false,
                'provider' => 'movider',
                'error' => $e->getMessage()
            ];
        }
    }

    public function getProvider()
    {
        return $this->provider;
    }

    public function checkBalance()
    {
        try {
            return $this->iProgService->checkCredits();
        } catch (Exception $e) {
            Log::error('Error checking SMS balance: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function getMessageStatus($messageId)
    {
        try {
            return $this->iProgService->checkSMSStatus($messageId);
        } catch (Exception $e) {
            Log::error('Error checking message status: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function testSMS($phone = null)
    {
        $testPhone = $phone ?? config('services.sms.provider', '09171234567');
        $message = 'Test SMS from ScholarStreet at ' . now()->format('Y-m-d H:i:s');
        
        return $this->sendSMS($testPhone, $message);
    }
}
