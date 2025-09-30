<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Scholar extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'phone',
        'course',
        'year_level',
        'scholarship_type',
        'scholarship_amount',
        'profile_picture',
        'status',
        'start_date',
        'end_date',
        'requirements_status',
        'notes'
    ];

    protected $casts = [
        'requirements_status' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'scholarship_amount' => 'decimal:2'
    ];

    // Relationships
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Accessors
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name)
        );
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeGraduated($query)
    {
        return $query->where('status', 'graduated');
    }

    public function scopeByScholarshipType($query, $type)
    {
        return $query->where('scholarship_type', $type);
    }

    // Methods
    public function getRequirementStatus($requirement)
    {
        $status = $this->requirements_status ?? [];
        return $status[$requirement] ?? 'pending';
    }

    public function updateRequirementStatus($requirement, $status)
    {
        $current = $this->requirements_status ?? [];
        $current[$requirement] = $status;
        $this->requirements_status = $current;
        $this->save();
    }

    public function markAsGraduated()
    {
        $this->status = 'graduated';
        $this->end_date = now();
        $this->save();
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}