<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'google_id',
        'google_token',
        'user_type', // 'admin' or 'student'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function otpCodes()
    {
        return $this->hasMany(OtpCode::class);
    }

    /**
     * Get all scholarship claims for this student.
     */
    public function scholarshipClaims()
    {
        return $this->hasMany(ScholarshipClaim::class, 'student_id');
    }

    /**
     * Get the scholar record associated with this user (linked by email).
     */
    public function scholar()
    {
        return $this->hasOne(Scholar::class, 'email', 'email');
    }

    /**
     * Check if user is a student.
     */
    public function isStudent()
    {
        return $this->user_type === 'student';
    }

        /**
         * Check if user is an admin.
         */
        public function isAdmin()
        {
            return $this->user_type === 'admin';
        }
    }