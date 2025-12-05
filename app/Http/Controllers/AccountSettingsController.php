<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\OtpCode;
use App\Services\IProgSMSService;
use App\Services\SendGridEmailService;
use App\Jobs\SendOtpSMS;
use App\Jobs\SendOtpEmail;

class AccountSettingsController extends Controller

{
    protected $smsService;
    protected $emailService;

    public function __construct(IProgSMSService $smsService, SendGridEmailService $emailService)
    {
        $this->smsService = $smsService;
        $this->emailService = $emailService;
    }

    public function index()
    {
        $admin = Auth::user();

        return view('account.settings', compact('admin'));
    }

    public function requestUsernameChange(Request $request)
    {
        $request->validate([
            'new_username' => 'required|string|max:255|unique:users,name',
            'current_password' => 'required'
        ]);

        $admin = Auth::user();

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

        // Queue SMS to send in background 
        $message = "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.";
        SendOtpSMS::dispatch($admin->phone_number, $message);

        // Use request session to ensure data persists
        $request->session()->put('pending_username_change', $request->new_username);
        $request->session()->put('otp_purpose', 'username_change');
        $request->session()->save();

        return redirect()->route('account.verify-otp')
            ->with('success', "OTP code is being sent to your phone. Please wait a moment and check your messages.");
    }

    public function requestPasswordChange(Request $request)
    {
        $admin = Auth::user();
        $loggedInViaOtp = Session::get('logged_in_via_otp', false);

        // If logged in via OTP, current password is not required
        if ($loggedInViaOtp) {
            $request->validate([
                'new_password' => 'required|string|min:8|confirmed'
            ]);
        } else {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|string|min:8|confirmed'
            ]);

            if (!Hash::check($request->current_password, $admin->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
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

        // Queue SMS to send in background 
        $message = "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.";
        SendOtpSMS::dispatch($admin->phone_number, $message);

        // Use request session to ensure data persists
        $request->session()->put('pending_password_change', $request->new_password);
        $request->session()->put('otp_purpose', 'password_change');
        $request->session()->save();

        return redirect()->route('account.verify-otp')
            ->with('success', "OTP code is being sent to your phone. Please wait a moment and check your messages.");
    }

    public function showOtpVerification()
    {
        if (!Session::has('otp_purpose')) {
            return redirect()->route('account.settings')
                ->withErrors(['error' => 'No pending verification found. Please request a new OTP.']);
        }

        $purpose = Session::get('otp_purpose');

        // Prevent browser back button access - use no-cache headers
        return response()
            ->view('account.verify-otp', compact('purpose'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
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

        $admin = Auth::user();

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
            Session::forget(['pending_password_change', 'otp_purpose', 'logged_in_via_otp']);

            return redirect()->route('account.settings')->with('success', 'Password changed successfully!');

        } elseif ($purpose === 'email_change') {
            $newEmail = Session::get('pending_email_change');
            $admin->update(['email' => $newEmail]);
            Session::forget(['pending_email_change', 'otp_purpose']);

            return redirect()->route('account.settings')->with('success', 'Email changed successfully!');
        
        } elseif ($purpose === 'phone_change') {
            $newPhone = Session::get('pending_phone_change');
            $admin->update(['phone_number' => $newPhone]);
            Session::forget(['pending_phone_change', 'otp_purpose']);

            return redirect()->route('account.settings')->with('success', 'Phone number changed successfully!');
        }

        return back()->withErrors(['error' => 'Unknown verification purpose.']);
    }

    public function updatePhoneNumber(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|regex:/^09[0-9]{9}$/',
            'current_password' => 'required'
        ]);

        $admin = Auth::user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Check if phone number is the same
        if ($admin->phone_number === $request->phone_number) {
            return back()->withErrors(['phone_number' => 'This is already your current phone number.']);
        }

        // Generate OTP
        try {
            $otp = OtpCode::createForUser($admin->id, 'phone_change');
        } catch (\Exception $e) {
            return back()->withErrors(['rate_limit' => $e->getMessage()]);
        }

        $message = "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.";

        // If admin already has a num, send OTP to current phone to authorize change
        // If no phone yet (first-time setup), send OTP to new phone to verify ownership
        if ($admin->phone_number) {
            // Existing phone → OTP to current
            SendOtpSMS::dispatch($admin->phone_number, $message);
            $otpDestination = "your current phone number";
        } else {
            // No phone yet → OTP to new, first-time setup
            SendOtpSMS::dispatch($request->phone_number, $message);
            $otpDestination = $request->phone_number;
        }

        // Store pending phone change
        $request->session()->put('pending_phone_change', $request->phone_number);
        $request->session()->put('otp_purpose', 'phone_change');
        $request->session()->save();

        return redirect()->route('account.verify-otp')
            ->with('success', "OTP code is being sent to {$otpDestination}. Please verify to complete the change.");
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'new_email' => 'required|email|unique:users,email|confirmed',
            'current_password' => 'required'
        ]);

        $admin = Auth::user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        if (!$admin->email) {
            return back()->withErrors(['email' => 'Please set up your email first.']);
        }

        // Generate and send OTP to current email with rate limiting
        try {
            $otp = OtpCode::createForUser($admin->id, 'email_change');
        } catch (\Exception $e) {
            return back()->withErrors(['rate_limit' => $e->getMessage()]);
        }

        // Queue email to send in background
        $subject = "ScholarStreet - Email Change Verification";
        $content = view('emails.otp', [
            'code' => $otp->code,
            'purpose' => 'email change',
            'name' => $admin->name
        ])->render();

        SendOtpEmail::dispatch($admin->email, $subject, $content);

        Session::put('pending_email_change', $request->new_email);
        Session::put('otp_purpose', 'email_change');

        return redirect()->route('account.verify-otp')
            ->with('success', "OTP code is being sent to your current email ({$admin->email}). Please check your inbox.");
    }

    /**
     * Resend OTP code
     */
    public function resendOtp(Request $request)
    {
        $purpose = Session::get('otp_purpose');
        
        if (!$purpose) {
            return response()->json(['success' => false, 'message' => 'No pending verification found.']);
        }

        $admin = Auth::user();

        try {
            // create new otp rate limiting is built into createForUser
            $otp = OtpCode::createForUser($admin->id, $purpose);

            if ($purpose === 'email_change') {
                // Send via email
                $subject = "ScholarStreet - Email Change Verification";
                $content = view('emails.otp', [
                    'code' => $otp->code,
                    'purpose' => 'email change',
                    'name' => $admin->name
                ])->render();
                SendOtpEmail::dispatch($admin->email, $subject, $content);
            } elseif ($purpose === 'phone_change') {
                // same logic as initial request - send to CURRENT phone if exists
                $message = "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.";
                if ($admin->phone_number) {
                    // Existing phone → OTP to current 
                    SendOtpSMS::dispatch($admin->phone_number, $message);
                } else {
                    // No phone yet → OTP to new 
                    $newPhone = Session::get('pending_phone_change');
                    SendOtpSMS::dispatch($newPhone, $message);
                }
            } else {
                // Send via SMS to current phone (username_change, password_change)
                $message = "ScholarStreet Security Code: {$otp->code}. Valid for 5 minutes. Do not share this code.";
                SendOtpSMS::dispatch($admin->phone_number, $message);
            }

            return response()->json(['success' => true, 'message' => 'OTP resent successfully.']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
