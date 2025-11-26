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
        'contact_number',
        'address',
        'latitude',
        'longitude',
        'region',
        'city',
        'province',
        'course',
        'year_level',
        'scholarship_type',
        'scholarship_amount',
        'status',
        'start_date',
        'end_date',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'scholarship_amount' => 'decimal:2'
    ];

    // Append full_name to JSON serialization
    protected $appends = ['full_name'];

    // Accessors (removed notifications relationship since we now use bulk notifications)
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim($this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name)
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

    // Helper methods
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
