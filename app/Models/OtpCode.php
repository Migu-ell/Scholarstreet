<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\RateLimiter;
use Carbon\Carbon;

class OtpCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'purpose',
        'expires_at',
        'used_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired()
    {
        return Carbon::now()->isAfter($this->expires_at);
    }

    public function isUsed()
    {
        return !is_null($this->used_at);
    }

    public function isValid()
    {
        return !$this->isExpired() && !$this->isUsed();
    }

    public function markAsUsed()
    {
        $this->update(['used_at' => Carbon::now()]);
    }

    public static function generateCode()
    {
        return sprintf('%06d', random_int(100000, 999999));
    }

    public static function createForUser($userId, $purpose)
    {
        // Laravel's built-in rate limiting (industry standard)
        // Key format: otp-request:{userId}:{purpose}
        $rateLimitKey = "otp-request:{$userId}:{$purpose}";
        
        // Check if too many attempts (max 1 per minute)
        if (RateLimiter::tooManyAttempts($rateLimitKey, 1)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            throw new \Exception("Too many OTP requests. Please wait {$seconds} seconds before trying again.");
        }

        // Increment rate limiter
        RateLimiter::hit($rateLimitKey, 60); // 60 seconds = 1 minute cooldown

        // Clean up old unused OTP codes for this user and purpose
        self::where('user_id', $userId)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->delete();

        return self::create([
            'user_id' => $userId,
            'code' => self::generateCode(),
            'purpose' => $purpose,
            'expires_at' => Carbon::now()->addMinutes(5)
        ]);
    }
}
