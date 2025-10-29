<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\UnifiedSMSService;
use Illuminate\Support\Facades\Log;

class SendOtpSMS implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3; // Retry 3 times if fails
    public $timeout = 30; // 30 second timeout

    protected $phone;
    protected $message;

    /**
     * Create a new job instance.
     */
    public function __construct($phone, $message)
    {
        $this->phone = $phone;
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(UnifiedSMSService $smsService)
    {
        Log::info('SendOtpSMS job started', [
            'phone' => $this->phone,
            'attempt' => $this->attempts()
        ]);

        $result = $smsService->sendSMS($this->phone, $this->message);

        if ($result['success']) {
            Log::info('SMS sent successfully in queue', [
                'phone' => $this->phone,
                'provider' => $result['provider']
            ]);
        } else {
            Log::error('SMS failed in queue', [
                'phone' => $this->phone,
                'error' => $result['message']
            ]);

            // If it fails, throw exception to trigger retry
            throw new \Exception('SMS sending failed: ' . $result['message']);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error('SendOtpSMS job failed after all retries', [
            'phone' => $this->phone,
            'error' => $exception->getMessage()
        ]);
    }
}
