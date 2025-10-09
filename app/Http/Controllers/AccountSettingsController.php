<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\OtpCode;
use App\Services\UnifiedSMSService;

class AccountSettingsController extends Controller
{
    public function index()
    {
        // Get current admin user (in a real app, use Auth::user())
        $admin = User::first(); // For demo purposes
        
        return view('account.settings', compact('admin'));
    }

    public function requestUsernameChange(Request $request)
    {
        $request->validate([
            'new_username' => 'required|string|max:255|unique:users,name',
            'current_password' => 'required'
        ]);

        $admin = User::first();
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        if (!$admin->phone_number) {
            return back()->withErrors(['phone' => 'Please set up your phone number first to receive OTP codes.']);
        }

        // Generate and send OTP with rate limiting
        try {
            $otp = OtpCode::createForUser($admin->id, 'username_change');
        } catch (\Exception $e) {
            return back()->withErrors(['rate_limit' => $e->getMessage()]);
        }
        
        // Send SMS via Unified SMS Service
        $smsService = new UnifiedSMSService();
        $result = $smsService->sendSMS($admin->phone_number, "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.");

        if ($result['success']) {
            Session::put('pending_username_change', $request->new_username);
            Session::put('otp_purpose', 'username_change');
            
            return redirect()->route('account.verify-otp')->with('success', "OTP code sent to your phone via {$result['provider']}. Please verify to complete username change.");
        } else {
            return back()->withErrors(['sms' => 'Failed to send OTP. Please try again.']);
        }
    }

    public function requestPasswordChange(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed'
        ]);

        $admin = User::first();
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        if (!$admin->phone_number) {
            return back()->withErrors(['phone' => 'Please set up your phone number first to receive OTP codes.']);
        }

        // Generate and send OTP with rate limiting
        try {
            $otp = OtpCode::createForUser($admin->id, 'password_change');
        } catch (\Exception $e) {
            return back()->withErrors(['rate_limit' => $e->getMessage()]);
        }
        
        // Send SMS via Unified SMS Service
        $smsService = new UnifiedSMSService();
        $result = $smsService->sendSMS($admin->phone_number, "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.");

        if ($result['success']) {
            Session::put('pending_password_change', $request->new_password);
            Session::put('otp_purpose', 'password_change');
            
            return redirect()->route('account.verify-otp')->with('success', "OTP code sent to your phone via {$result['provider']}. Please verify to complete password change.");
        } else {
            return back()->withErrors(['sms' => 'Failed to send OTP. Please try again.']);
        }
    }

    public function showOtpVerification()
    {
        if (!Session::has('otp_purpose')) {
            return redirect()->route('account.settings')->withErrors(['error' => 'No pending verification found.']);
        }

        $purpose = Session::get('otp_purpose');
        return view('account.verify-otp', compact('purpose'));
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|string|size:6'
        ]);

        $purpose = Session::get('otp_purpose');
        if (!$purpose) {
            return back()->withErrors(['error' => 'No pending verification found.']);
        }

        $admin = User::first();
        
        // Find valid OTP code
        $otpRecord = OtpCode::where('user_id', $admin->id)
            ->where('purpose', $purpose)
            ->where('code', $request->otp_code)
            ->whereNull('used_at')
            ->first();

        if (!$otpRecord || $otpRecord->isExpired()) {
            return back()->withErrors(['otp_code' => 'Invalid or expired OTP code.']);
        }

        // Mark OTP as used
        $otpRecord->markAsUsed();

        // Process the change based on purpose
        if ($purpose === 'username_change') {
            $newUsername = Session::get('pending_username_change');
            $admin->update(['name' => $newUsername]);
            Session::forget(['pending_username_change', 'otp_purpose']);
            
            return redirect()->route('account.settings')->with('success', 'Username changed successfully!');
            
        } elseif ($purpose === 'password_change') {
            $newPassword = Session::get('pending_password_change');
            $admin->update(['password' => Hash::make($newPassword)]);
            Session::forget(['pending_password_change', 'otp_purpose']);
            
            return redirect()->route('account.settings')->with('success', 'Password changed successfully!');
            
        } elseif ($purpose === 'email_change') {
            $newEmail = Session::get('pending_email_change');
            $admin->update(['email' => $newEmail]);
            Session::forget(['pending_email_change', 'otp_purpose']);
            
            return redirect()->route('account.settings')->with('success', 'Email changed successfully!');
        }

        return back()->withErrors(['error' => 'Unknown verification purpose.']);
    }

    public function updatePhoneNumber(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|regex:/^09[0-9]{9}$/',
            'current_password' => 'required'
        ]);

        $admin = User::first();
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $admin->update(['phone_number' => $request->phone_number]);
        
        return back()->with('success', 'Phone number updated successfully!');
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'new_email' => 'required|email|unique:users,email',
            'current_password' => 'required'
        ]);

        $admin = User::first();
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        if (!$admin->email) {
            return back()->withErrors(['email' => 'Please set up your email first.']);
        }

        // Generate and send OTP to CURRENT email with rate limiting
        try {
            $otp = OtpCode::createForUser($admin->id, 'email_change');
        } catch (\Exception $e) {
            return back()->withErrors(['rate_limit' => $e->getMessage()]);
        }
        
        // Send OTP via email
        $emailService = new \App\Services\SendGridEmailService();
        $subject = "ScholarStreet - Email Change Verification";
        $content = view('emails.otp', [
            'code' => $otp->code,
            'purpose' => 'email change',
            'name' => $admin->name
        ])->render();
        
        $result = $emailService->sendEmail($admin->email, $subject, $content);

        if ($result['success']) {
            Session::put('pending_email_change', $request->new_email);
            Session::put('otp_purpose', 'email_change');
            
            return redirect()->route('account.verify-otp')->with('success', "OTP code sent to your current email ({$admin->email}). Please verify to complete email change.");
        } else {
            return back()->withErrors(['email' => 'Failed to send OTP. Please try again.']);
        }
    }
}