<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\SendGridEmailService;
use Illuminate\Support\Facades\Log;

class SendOtpEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3; // Retry 3 times if fails
    public $timeout = 30; // 30 second timeout

    protected $email;
    protected $subject;
    protected $content;

    /**
     * Create a new job instance.
     */
    public function __construct($email, $subject, $content)
    {
        $this->email = $email;
        $this->subject = $subject;
        $this->content = $content;
    }

    /**
     * Execute the job.
     */
    public function handle(SendGridEmailService $emailService)
    {
        Log::info('SendOtpEmail job started', [
            'email' => $this->email,
            'attempt' => $this->attempts()
        ]);

        $result = $emailService->sendEmail($this->email, $this->subject, $this->content);

        if ($result['success']) {
            Log::info('Email sent successfully in queue', [
                'email' => $this->email
            ]);
        } else {
            Log::error('Email failed in queue', [
                'email' => $this->email,
                'error' => $result['message']
            ]);

            // If it fails, throw exception to trigger retry
            throw new \Exception('Email sending failed: ' . $result['message']);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error('SendOtpEmail job failed after all retries', [
            'email' => $this->email,
            'error' => $exception->getMessage()
        ]);
    }
}

