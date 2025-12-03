<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Notification extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'type',
        'subject', 
        'message',
        'recipients',
        'status',
        'sent_at',
        'error_message',
        'success_count',
        'failed_count'
    ];

    protected $casts = [
        'recipients' => 'array',
        'sent_at' => 'datetime'
    ];

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['type', 'subject', 'status', 'success_count', 'failed_count'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function(string $eventName) {
                $subject = $this->subject ?: 'Untitled';
                $type = $this->type ? strtoupper($this->type) : '';
                $recipientCount = is_array($this->recipients) ? count($this->recipients) : 0;
                
                if ($eventName === 'created') {
                    return "{$type} notification \"{$subject}\" sent to {$recipientCount} recipient(s)";
                } elseif ($eventName === 'deleted') {
                    return "Notification \"{$subject}\" was deleted";
                }
                return "Notification \"{$subject}\" was {$eventName}";
            });
    }

    // Ensure the logged-in user is always captured as the causer
    public function tapActivity(\Spatie\Activitylog\Models\Activity $activity, string $eventName)
    {
        // If no causer is set but we have an authenticated user, set it
        if (!$activity->causer_id && auth()->check()) {
            $activity->causer_id = auth()->id();
            $activity->causer_type = get_class(auth()->user());
        }
    }

    // Remove scholar relationship since notifications are now bulk, not per-scholar

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSending($query)
    {
        return $query->where('status', 'sending');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // Methods
    public function markAsSent($successCount = 0, $failedCount = 0)
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'success_count' => $successCount,
            'failed_count' => $failedCount
        ]);
    }

    public function markAsFailed($errorMessage = null)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage
        ]);
    }

    // Get scholars who received this notification
    public function getScholarsAttribute()
    {
        if (empty($this->recipients)) {
            return collect();
        }
        
        return Scholar::whereIn('id', $this->recipients)->get();
    }
}
