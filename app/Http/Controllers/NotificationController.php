<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Scholar;
use App\Services\IProgSMSService;
use App\Services\SendGridEmailService;
use App\Jobs\SendBulkNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    protected $smsService;
    protected $emailService;

    public function __construct(IProgSMSService $smsService, SendGridEmailService $emailService)
    {
        $this->smsService = $smsService;
        $this->emailService = $emailService;
    }

    /**
     * Display a listing of notifications
     */
    public function index(Request $request)
    {
        $query = Notification::orderBy('created_at', 'desc');
        
        // Filter by type (sms/email)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        // Filter by status (sent/failed/pending)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $notifications = $query->paginate(10)->withQueryString();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Show the form for creating a new notification
     */
    public function create()
    {
        $scholars = Scholar::where('status', 'active')->get();
        return view('notifications.create', compact('scholars'));
    }

    /**
     * Store a newly created notification and send it
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:email,sms,both',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'recipients' => 'required|array',
            'recipients.*' => 'exists:scholars,id',
            'send_immediately' => 'boolean'
        ]);

        // Check SMS credits before sending if type includes SMS
        if ($request->send_immediately && in_array($request->type, ['sms', 'both'])) {
            $recipientCount = count($request->recipients);
            $creditsResult = $this->smsService->checkCredits();
            
            if ($creditsResult['success']) {
                $availableCredits = $creditsResult['credits'] ?? 0;
                
                // 🧪 TESTING: Uncomment line below to simulate low credits (e.g., only 2 credits)
                 //$availableCredits = 2;
                
                if ($availableCredits < $recipientCount) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([
                            'credits' => "Insufficient SMS credits! You have {$availableCredits} credits but trying to send to {$recipientCount} recipients. Please reduce recipients or top up your credits."
                        ]);
                }
            }
        }

        $notification = Notification::create([
            'type' => $request->type,
            'subject' => $request->subject,
            'message' => $request->message,
            'recipients' => $request->recipients,
            'status' => $request->send_immediately ? 'queued' : 'draft'
        ]);

        if ($request->send_immediately) {
            // Queue bulk notification to send in background (instant response!)
            SendBulkNotification::dispatch($notification->id, $request->type);

            return redirect()->route('notifications.index')
                ->with('success', 'Notification is being sent to ' . count($request->recipients) . ' scholar(s). This may take a few moments.');
        }

        return redirect()->route('notifications.create')
            ->with('success', 'Notification saved as draft!');
    }

    /**
     * Send notification via SendGrid
     */
    public function sendNotification(Notification $notification)
    {
        try {
            $scholars = Scholar::whereIn('id', $notification->recipients)->get();
            $emailStats = ['success_count' => 0, 'failed_count' => 0];
            $smsStats = ['success_count' => 0, 'failed_count' => 0];

            if ($notification->type === 'email' || $notification->type === 'both') {
                $emailStats = $this->sendEmailNotification($notification, $scholars);
            }

            if ($notification->type === 'sms' || $notification->type === 'both') {
                $smsStats = $this->sendSMSNotification($notification, $scholars);
            }
            $totalSuccess = $emailStats['success_count'] + $smsStats['success_count'];
            $totalFailed  = $emailStats['failed_count'] + $smsStats['failed_count'];

            $finalStatus = $totalSuccess > 0 ? 'sent' : 'failed';

            $notification->update([
                'status' => $finalStatus,
                'sent_at' => now(),
                'success_count' => $totalSuccess,
                'failed_count' => $totalFailed
            ]);

        } catch (\Exception $e) {
            $notification->update(['status' => 'failed']);
            throw $e;
        }
    }

    /**
     * Send email via SendGrid
     */
    private function sendEmailNotification(Notification $notification, $scholars)
    {
        // Create HTML template
        $htmlContent = view('emails.notification', [
            'subject' => $notification->subject,
            'message' => $notification->message,
            'app_name' => config('app.name')
        ])->render();

        $successCount = 0;
        $failCount = 0;

        // Send to each scholar individually
        foreach ($scholars as $scholar) {
            if ($scholar->email) {
                $result = $this->emailService->sendEmail(
                    $scholar->email,
                    $notification->subject,
                    $htmlContent
                );

                if ($result['success']) {
                    $successCount++;
                } else {
                    $failCount++;
                }
            }
        }

        // Log results
        Log::info("Email notification processed", [
            'notification_id' => $notification->id,
            'success' => $successCount,
            'failed' => $failCount,
            'total' => count($scholars)
        ]);

        return [
            'success_count' => $successCount,
            'failed_count'  => $failCount,
        ];
    }

    /**
     * Send SMS notification via Unified SMS Service
     */
    private function sendSMSNotification(Notification $notification, $scholars)
    {
        $phoneNumbers = [];

        // Collect all valid phone numbers
        foreach ($scholars as $scholar) {
            if ($scholar->contact_number || $scholar->phone) {
                $phone = $scholar->contact_number ?: $scholar->phone;
                if ($phone) {
                    $phoneNumbers[] = $phone;
                }
            }
        }

        if (empty($phoneNumbers)) {
            Log::warning('SMS notification skipped - no valid phone numbers', [
                'notification_id' => $notification->id
            ]);
            return [
                'success_count' => 0,
                'failed_count' => 0,
            ];
        }

        // Create SMS message with subject
        $smsMessage = $notification->subject . "\n\n" . $notification->message . "\n\n- ScholarStreet";

        // Send SMS to each recipient individually
        $successCount = 0;
        $failCount = 0;

        foreach ($phoneNumbers as $phone) {
            $result = $this->smsService->sendSMS($phone, $smsMessage);
            if ($result['success']) {
                $successCount++;
            } else {
                $failCount++;
            }
        }

        // Log the results
        \Illuminate\Support\Facades\Log::info("SMS Notification Results", [
            'notification_id' => $notification->id,
            'total_recipients' => count($phoneNumbers),
            'successful' => $successCount,
            'failed' => $failCount,
            'provider' => $this->smsService->getProvider()
        ]);

        return [
            'success_count' => $successCount,
            'failed_count' => $failCount,
        ];
    }

    /**
     * Display the specified notification
     */
    public function show(Notification $notification)
    {
        return view('notifications.show', compact('notification'));
    }

    /**
     * Delete notification
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('notifications.index')
            ->with('success', 'Notification deleted successfully!');
    }

    /**
     * Bulk delete notifications
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|string'
        ]);

        $ids = explode(',', $request->notification_ids);
        $ids = array_map('intval', array_filter($ids));

        if (empty($ids)) {
            return redirect()->route('notifications.index')->with('error', 'No notifications selected.');
        }

        $count = Notification::whereIn('id', $ids)->delete();

        return redirect()->route('notifications.index')->with('success', "Successfully deleted {$count} notification(s)!");
    }

    /**
     * Send quick announcement to all active scholars
     */
    public function quickAnnouncement(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'in:email,sms',
            'recipients' => 'required|string',
            'scholar_ids' => 'nullable|array',
            'scholar_ids.*' => 'exists:scholars,id',
            'scholarship_types' => 'nullable|array',
            'scholarship_types.*' => 'string',
            'scholarship_status_filter' => 'nullable|in:active,graduated,inactive,all'
        ]);

        // Determine which scholars to send to based on recipient type
        $recipientIds = $this->getRecipientIds($request);

        if (empty($recipientIds)) {
            return back()->with('error', 'No scholars matched your selection criteria.');
        }

        $notification = Notification::create([
            'type' => $request->type ?? 'email',
            'subject' => $request->subject,
            'message' => $request->message,
            'recipients' => $recipientIds,
            'status' => 'queued'
        ]);

        // Queue bulk notification to send in background
        SendBulkNotification::dispatch($notification->id, $request->type ?? 'email');

        $count = count($recipientIds);
        return back()->with('success', "Announcement is being sent to {$count} scholar(s). This may take a few moments.");
    }

    /**
     * Get recipient IDs based on selection criteria
     */
    private function getRecipientIds(Request $request)
    {
        $recipientType = $request->input('recipients');

        switch ($recipientType) {
            case 'all_active':
                return Scholar::where('status', 'active')->pluck('id')->toArray();

            case 'all_graduated':
                return Scholar::where('status', 'graduated')->pluck('id')->toArray();

            case 'all_inactive':
                return Scholar::where('status', 'inactive')->pluck('id')->toArray();

            case 'all_scholars':
                return Scholar::pluck('id')->toArray();

            case 'by_scholarship':
                $types = $request->input('scholarship_types', []);
                $statusFilter = $request->input('scholarship_status_filter', 'active');

                $query = Scholar::whereIn('scholarship_type', $types);

                if ($statusFilter !== 'all') {
                    $query->where('status', $statusFilter);
                }

                return $query->pluck('id')->toArray();

            case 'specific':
                return $request->input('scholar_ids', []);

            default:
                // Default to all active scholars
                return Scholar::where('status', 'active')->pluck('id')->toArray();
        }
    }

    /**
     * Send SMS announcement specifically
     */
    public function quickSMSAnnouncement(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:100', // SMS subject should be shorter
            'message' => 'required|string|max:800', // SMS has character limits
            'recipients' => 'required|string',
            'scholar_ids' => 'nullable|array',
            'scholar_ids.*' => 'exists:scholars,id',
            'scholarship_types' => 'nullable|array',
            'scholarship_types.*' => 'string',
            'scholarship_status_filter' => 'nullable|in:active,graduated,inactive,all'
        ]);

        // Use the same recipient selection logic
        $recipientIds = $this->getRecipientIds($request);

        if (empty($recipientIds)) {
            return back()->with('error', 'No scholars matched your selection criteria.');
        }

        $notification = Notification::create([
            'type' => 'sms',
            'subject' => $request->subject,
            'message' => $request->message,
            'recipients' => $recipientIds,
            'status' => 'queued'
        ]);

        // Queue bulk SMS notification to send in background
        SendBulkNotification::dispatch($notification->id, 'sms');

        $count = count($recipientIds);
        return back()->with('success', "SMS announcement is being sent to {$count} scholar(s). This may take a few moments.");
    }

    /**
     * Check SMS balance from iProg API
     */
    public function checkSMSBalance()
    {
        try {
            $result = $this->smsService->checkCredits();
            
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'provider' => 'iProg SMS',
                    'credits' => $result['credits'] ?? 0,
                    'message' => "You have {$result['credits']} SMS credits remaining"
                ]);
            }
            
            return response()->json([
                'success' => false,
                'provider' => 'iProg SMS',
                'credits' => 0,
                'message' => $result['message'] ?? 'Failed to check balance'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'provider' => 'iProg SMS',
                'credits' => 0,
                'message' => 'Error checking balance: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get recipients for a notification
     */
    public function getRecipients(Notification $notification)
    {
        // Get the recipient IDs from the notification
        $recipientIds = $notification->recipients;

        if (empty($recipientIds) || !is_array($recipientIds)) {
            return response()->json([
                'recipients' => []
            ]);
        }

        // Fetch the scholars with their details
        $recipients = Scholar::whereIn('id', $recipientIds)
            ->get()
            ->map(function ($scholar) {
                return [
                    'id' => $scholar->id,
                    'name' => $scholar->first_name . ' ' . $scholar->last_name,
                    'email' => $scholar->email,
                    'phone' => $scholar->contact_number ?? $scholar->phone,
                    'student_id' => $scholar->student_id,
                    'status' => $scholar->status,
                    'scholarship_type' => $scholar->scholarship_type
                ];
            });

        return response()->json([
            'recipients' => $recipients
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }
}
