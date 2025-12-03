<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Scholar;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Facades\File;

class GoogleOAuthController extends Controller
{
    /**
     * Write OAuth debug to a simple text file (bypasses Laravel log encoding issues)
     */
    private function writeOAuthLog($message, $data = [])
    {
        $logFile = base_path('oauth_debug.log');
        $timestamp = now()->format('Y-m-d H:i:s');
        $logLine = "[$timestamp] $message";
        if (!empty($data)) {
            $logLine .= ' | ' . json_encode($data);
        }
        $logLine .= "\n";
        File::append($logFile, $logLine);
    }

    /**
     * Redirect user to Google OAuth.
     */
    public function redirect()
    {
        // Clear any existing OAuth state to prevent conflicts when switching users
        Session::forget('state');
        
        // If user is already logged in, logout first to ensure clean OAuth flow
        if (Auth::check()) {
            Auth::logout();
            Session::flush();
            Session::regenerate();
        }
        
        // Use stateless to bypass Laravel's state verification (fixes admin->student switch issue)
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Handle callback from Google OAuth.
     */
    public function callback()
    {
        $this->writeOAuthLog('CALLBACK INITIATED', [
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'has_code' => request()->has('code'),
            'has_state' => request()->has('state'),
        ]);

        try {
            $this->writeOAuthLog('Calling Socialite::driver(google)->stateless()->user()');
            
            // Use stateless to match the redirect() method
            $googleUser = Socialite::driver('google')->stateless()->user();

            $this->writeOAuthLog('SUCCESS: Got Google user', [
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
            ]);

            // Verify email is from allowed school domain (optional)
            if (!$this->isValidSchoolEmail($googleUser->getEmail())) {
                Log::warning('Rejected Google email domain', ['email' => $googleUser->getEmail()]);
                return redirect()->route('login')->withErrors(['error' => 'Please use your school email address (@g.batstate-u.edu.ph) to login.']);
            }

            // SECURITY: Verify that the email belongs to a registered scholar
            $scholar = Scholar::where('email', $googleUser->getEmail())->first();
            if (!$scholar) {
                Log::warning('OAuth attempt by non-scholar email', ['email' => $googleUser->getEmail()]);
                return redirect()->route('login')->withErrors(['error' => 'Your email is not registered as a scholar. Please contact the scholarship office.']);
            }

            // Try to find user by google_id first, then by email
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                // If the existing user doesn't have google_id, link it (unless it's an admin account)
                if (!$user->google_id) {
                    // If existing account is admin, don't overwrite role — redirect admin to admin dashboard
                    if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
                        // Ensure fresh session before login
                        Session::flush();
                        Session::regenerate();
                        Auth::login($user);
                        Log::info('Logged in existing admin via OAuth', ['user_id' => $user->id]);
                        return redirect()->route('dashboard')->with('success', 'Logged in as admin.');
                    }

                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'google_token' => $googleUser->token,
                    ]);
                    Log::info('Linked OAuth to existing student account', ['user_id' => $user->id]);
                } else {
                    // Update token if already linked
                    $user->update(['google_token' => $googleUser->token]);
                    Log::info('Updated OAuth token for existing user', ['user_id' => $user->id]);
                }

            } else {
                // Create new student user for OAuth login
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'user_type' => 'student', // Default to student for OAuth users
                ]);
                Log::info('Created new student via OAuth', ['user_id' => $user->id, 'email' => $user->email]);
            }

            // Ensure fresh session before login (fixes admin->student switch issue)
            Session::flush();
            Session::regenerate();
            Auth::login($user);

            // If user is admin for some reason, send to admin dashboard. Otherwise student dashboard.
            if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
                Log::info('Redirecting to admin dashboard', ['user_id' => $user->id]);
                return redirect()->route('dashboard')->with('success', 'Welcome back (admin)!');
            }

            Log::info('Redirecting to student dashboard', ['user_id' => $user->id]);
            return redirect()->route('student.dashboard.index')->with('success', 'Welcome back!');

        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            // State mismatch - clear session and ask user to try again
            $this->writeOAuthLog('ERROR: InvalidStateException - State mismatch', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);
            Session::flush();
            Session::regenerate();
            return redirect()->route('login')->withErrors(['error' => 'Session expired. Please try logging in again.']);
        } catch (\Exception $e) {
            // Log exception for debugging OAuth failures
            $this->writeOAuthLog('ERROR: Exception during callback', [
                'class' => get_class($e),
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'line' => $e->getLine(),
            ]);
            return redirect()->route('login')->withErrors(['error' => 'Authentication failed. Please try again.']);
        }
    }

    /**
     * Verify email is from allowed school domain.
     * Customize this based on your school's domain(s).
     */
    private function isValidSchoolEmail($email)
    {
        // Only allow BatState-U school email domain
        $allowedDomains = [
            'g.batstate-u.edu.ph',
        ];

        // Extract domain part of the email
        if (false === strpos($email, '@')) {
            return false;
        }

        $parts = explode('@', $email);
        $domain = strtolower(array_pop($parts));

        return in_array($domain, $allowedDomains, true);
    }

    /**
     * Logout user.
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
