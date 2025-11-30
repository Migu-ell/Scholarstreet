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
            ->setDescriptionForEvent(fn(string $eventName) => "Scholarship claim was {$eventName}");
    }

    /**
     * Get the student associated with this claim.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the scholarship associated with this claim.
     */
    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(ScholarshipType::class, 'scholarship_id');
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
