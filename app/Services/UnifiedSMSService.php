<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class UnifiedSMSService
{
    private $provider;
    private $moviderService;
    private $androidService;
    private $semaphoreService;

    public function __construct()
    {
        $this->provider = env('SMS_PROVIDER', 'movider');
        $this->moviderService = new MoviderSMSService();
        $this->androidService = new AndroidSMSGatewayService();
        $this->semaphoreService = new SemaphoreSMSService();

        Log::info('UnifiedSMSService initialized', [
            'provider' => $this->provider
        ]);
    }

    /**
     * Send SMS using configured provider with automatic fallback
     * 
     * @param string $phoneNumber
     * @param string $message
     * @return array
     */
    public function sendSMS($phoneNumber, $message)
    {
        switch ($this->provider) {
            case 'movider':
                return $this->sendViaMovider($phoneNumber, $message);

            case 'android':
                return $this->sendViaAndroid($phoneNumber, $message);

            case 'semaphore':
                return $this->sendViaSemaphore($phoneNumber, $message);

            case 'both':
                // Try Semaphore first, fallback to Movider if it fails
                $result = $this->sendViaSemaphore($phoneNumber, $message);
                
                if (!$result['success']) {
                    Log::warning('Semaphore SMS failed, falling back to Movider', [
                        'phone' => $phoneNumber,
                        'error' => $result['message']
                    ]);
                    
                    return $this->sendViaMovider($phoneNumber, $message);
                }
                
                return $result;

            default:
                Log::error('Invalid SMS provider configured', [
                    'provider' => $this->provider
                ]);
                
                return [
                    'success' => false,
                    'message' => 'Invalid SMS provider configured',
                    'provider' => 'none'
                ];
        }
    }

    /**
     * Send SMS via Movider
     * 
     * @param string $phoneNumber
     * @param string $message
     * @return array
     */
    private function sendViaMovider($phoneNumber, $message)
    {
        try {
            return $this->moviderService->sendSMS($phoneNumber, $message);
        } catch (\Exception $e) {
            Log::error('Movider SMS exception', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'provider' => 'movider'
            ];
        }
    }

    /**
     * Send SMS via Android Gateway
     * 
     * @param string $phoneNumber
     * @param string $message
     * @return array
     */
    private function sendViaAndroid($phoneNumber, $message)
    {
        try {
            if (!$this->androidService->isAvailable()) {
                return [
                    'success' => false,
                    'message' => 'Android SMS Gateway not configured',
                    'provider' => 'android'
                ];
            }

            return $this->androidService->sendSMS($phoneNumber, $message);
        } catch (\Exception $e) {
            Log::error('Android SMS exception', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'provider' => 'android'
            ];
        }
    }

    /**
     * Send SMS via Semaphore
     * 
     * @param string $phoneNumber
     * @param string $message
     * @return array
     */
    private function sendViaSemaphore($phoneNumber, $message)
    {
        try {
            $result = $this->semaphoreService->sendSMS($phoneNumber, $message);
            
            return [
                'success' => $result['success'],
                'message' => $result['message'],
                'message_id' => $result['message_id'] ?? null,
                'provider' => 'semaphore'
            ];
        } catch (\Exception $e) {
            Log::error('Semaphore SMS exception', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'provider' => 'semaphore'
            ];
        }
    }

    /**
     * Get current SMS provider
     * 
     * @return string
     */
    public function getProvider()
    {
        return $this->provider;
    }

    /**
     * Check message status
     * 
     * @param string $messageId
     * @param string $provider
     * @return array
     */
    public function getMessageStatus($messageId, $provider = null)
    {
        $provider = $provider ?? $this->provider;

        switch ($provider) {
            case 'android':
                return $this->androidService->getMessageStatus($messageId);
            
            case 'semaphore':
                // Semaphore doesn't have status checking in current implementation
                return [
                    'success' => true,
                    'status' => 'unknown',
                    'message' => 'Semaphore does not support status checking'
                ];
            
            default:
                return [
                    'success' => false,
                    'status' => 'unknown',
                    'message' => 'Invalid provider'
                ];
        }
    }

    /**
     * Test SMS sending capability
     * 
     * @param string $phoneNumber
     * @return array
     */
    public function testSMS($phoneNumber)
    {
        $testMessage = "Test SMS from ScholarStreet at " . now()->format('Y-m-d H:i:s');
        
        Log::info('Testing SMS capability', [
            'provider' => $this->provider,
            'phone' => $phoneNumber
        ]);

        $result = $this->sendSMS($phoneNumber, $testMessage);
        
        Log::info('SMS test result', [
            'success' => $result['success'],
            'provider' => $result['provider']
        ]);

        return $result;
    }
}
