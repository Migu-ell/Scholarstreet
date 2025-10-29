<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Notification;
use App\Models\Scholar;
use App\Services\UnifiedSMSService;
use App\Services\SendGridEmailService;
use Illuminate\Support\Facades\Log;

class SendBulkNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300; // 5 minutes for bulk sending

    protected $notificationId;
    protected $type;

    /**
     * Create a new job instance.
     */
    public function __construct($notificationId, $type)
    {
        $this->notificationId = $notificationId;
        $this->type = $type;
    }

    /**
     * Execute the job.
     */
    public function handle(UnifiedSMSService $smsService, SendGridEmailService $emailService)
    {
        $notification = Notification::find($this->notificationId);

        if (!$notification) {
            Log::error('Notification not found for bulk sending', ['id' => $this->notificationId]);
            return;
        }

        $scholars = Scholar::whereIn('id', $notification->recipients)->get();

        $successCount = 0;
        $failCount = 0;

        if ($this->type === 'email' || $this->type === 'both') {
            $htmlContent = view('emails.notification', [
                'subject' => $notification->subject,
                'message' => $notification->message,
                'app_name' => config('app.name')
            ])->render();

            foreach ($scholars as $scholar) {
                if ($scholar->email) {
                    $result = $emailService->sendEmail($scholar->email, $notification->subject, $htmlContent);
                    $result['success'] ? $successCount++ : $failCount++;
                }
            }
        }

        if ($this->type === 'sms' || $this->type === 'both') {
            $smsMessage = $notification->subject . "\n\n" . $notification->message . "\n\n- ScholarStreet";

            foreach ($scholars as $scholar) {
                $phone = $scholar->contact_number ?: $scholar->phone;
                if ($phone) {
                    $result = $smsService->sendSMS($phone, $smsMessage);
                    $result['success'] ? $successCount++ : $failCount++;
                }
            }
        }

        // Update notification status
        $notification->update([
            'status' => $successCount > 0 ? 'sent' : 'failed',
            'sent_at' => now(),
            'success_count' => $successCount,
            'failed_count' => $failCount
        ]);

        Log::info('Bulk notification processed', [
            'notification_id' => $this->notificationId,
            'success' => $successCount,
            'failed' => $failCount
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        $notification = Notification::find($this->notificationId);
        if ($notification) {
            $notification->update(['status' => 'failed']);
        }

        Log::error('Bulk notification job failed', [
            'notification_id' => $this->notificationId,
            'error' => $exception->getMessage()
        ]);
    }
}

