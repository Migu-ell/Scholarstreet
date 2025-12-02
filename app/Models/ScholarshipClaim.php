<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ScholarshipClaim extends Model
{
    use LogsActivity;

    protected $fillable = [
        'student_id',
        'scholarship_id',
        'claim_status',
        'amount_received',
        'semester',
        'year',
    ];

    protected $casts = [
        'amount_received' => 'decimal:2',
        'semester' => 'integer',
        'year' => 'integer',
    ];

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['claim_status', 'amount_received', 'semester', 'year'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function(string $eventName) {
                $scholarName = $this->getScholarName();
                $scholarshipName = $this->getScholarshipName();
                
                if ($eventName === 'created') {
                    return "Claim created for {$scholarName} ({$scholarshipName})";
                } elseif ($eventName === 'updated') {
                    $status = $this->claim_status ?? 'updated';
                    return "{$scholarName} marked as {$status} for {$scholarshipName}";
                } elseif ($eventName === 'deleted') {
                    return "Claim deleted for {$scholarName} ({$scholarshipName})";
                }
                return "Scholarship claim was {$eventName}";
            });
    }
    
    /**
     * Get scholar name safely
     */
    protected function getScholarName(): string
    {
        try {
            // Prefer scholar record full_name, then user name
            if ($this->student?->scholar?->full_name) {
                return $this->student->scholar->full_name;
            }
            // Fallback to user name (not email)
            if ($this->student?->name && !str_contains($this->student->name, '@')) {
                return $this->student->name;
            }
            return 'Scholar';
        } catch (\Exception $e) {
            return 'Scholar';
        }
    }
    
    /**
     * Get scholarship name from scholar record
     */
    protected function getScholarshipName(): string
    {
        try {
            // Get from student's scholar record
            $scholarshipType = $this->student?->scholar?->scholarship_type;
            if ($scholarshipType) {
                return $scholarshipType;
            }
            return 'Scholarship';
        } catch (\Exception $e) {
            return 'Scholarship';
        }
    }

    /**
     * Get the student associated with this claim.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get scholarship type name from static config
     * Note: We don't use a database table for scholarship types
     */
    public function getScholarshipTypeAttribute(): ?string
    {
        return $this->student?->scholar?->scholarship_type;
    }

    /**
     * Scope: Filter claims for a specific student.
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope: Filter claims by year.
     */
    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * Scope: Filter claims by semester.
     */
    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    /**
     * Scope: Filter claimed scholarships.
     */
    public function scopeClaimed($query)
    {
        return $query->where('claim_status', 'claimed');
    }
}
