<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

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
