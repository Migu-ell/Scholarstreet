<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\OtpCode;
use App\Jobs\SendOtpSMS;
use App\Jobs\SendOtpEmail;

class LoginOtpController extends Controller
{
    // Request an OTP for login (by username, email or phone)
    public function requestOtp(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string'
        ]);

        $identifier = $request->input('identifier');

        // Find user by username or email or phone
        $user = User::where('name', $identifier)
            ->orWhere('email', $identifier)
            ->orWhere('phone_number', $identifier)
            ->first();

        if (!$user) {
            return back()->withErrors(['identifier' => 'No user found with that username, email, or phone number.']);
        }

        // Create OTP record for guest login purpose
        try {
            $otp = OtpCode::createForUser($user->id, 'login');
        } catch (\Exception $e) {
            return back()->withErrors(['rate_limit' => $e->getMessage()]);
        }

        $message = "ScholarStreet Login Code: {$otp->code}. Valid for 5 minutes.";

        // Prefer SMS if phone available, else email
        if ($user->phone_number) {
            SendOtpSMS::dispatch($user->phone_number, $message);
        } else {
            $subject = 'ScholarStreet Login OTP';
            $content = view('emails.otp', ['code' => $otp->code, 'purpose' => 'login', 'name' => $user->name])->render();
            SendOtpEmail::dispatch($user->email, $subject, $content);
        }

        // Store the pending login user id and purpose
        Session::put('otp_login_user', $user->id);
        Session::put('otp_purpose', 'login');

        return redirect()->route('login.verify-otp')->with('success', 'OTP code sent. Please check your phone or email.');
    }

    public function showVerify()
    {
        if (!Session::has('otp_purpose') || Session::get('otp_purpose') !== 'login') {
            return redirect()->route('login')->withErrors(['error' => 'No pending login OTP found.']);
        }

        return view('auth.verify-login-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|string|size:6'
        ]);

        if (!Session::has('otp_login_user')) {
            return redirect()->route('login')->withErrors(['error' => 'No pending login OTP found.']);
        }

        $userId = Session::get('otp_login_user');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login')->withErrors(['error' => 'User not found.']);
        }

        $otpRecord = OtpCode::where('user_id', $user->id)
            ->where('purpose', 'login')
            ->where('code', $request->otp_code)
            ->whereNull('used_at')
            ->first();

        if (!$otpRecord || $otpRecord->isExpired()) {
            return back()->withErrors(['otp_code' => 'Invalid or expired OTP code.']);
        }

        $otpRecord->markAsUsed();

        // Log the user in
        Auth::loginUsingId($user->id);

        // Mark that user logged in via OTP for password change without current password
        Session::put('logged_in_via_otp', true);

        // Clear session markers
        Session::forget(['otp_login_user', 'otp_purpose']);

        // Redirect to settings so they can set a new password
        return redirect()->route('account.settings')
            ->with('warning', 'You logged in via OTP. Please set a new password.');
    }
}
