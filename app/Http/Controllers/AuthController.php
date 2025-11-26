<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Redirect to dashboard if already logged in
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Prevent browser from caching login page
        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Try to authenticate - check both 'name' field and 'email' field
        // Admin uses 'name' field (e.g., "Admin")
        // Students can use their email (gsuite)
        $user = \App\Models\User::where('name', $username)
            ->orWhere('email', $username)
            ->first();

        if ($user && \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            // Redirect based on user type
            if ($user->isStudent()) {
                return redirect()->intended(route('student.dashboard.index'))
                    ->with('success', 'Welcome to Student Dashboard!');
            }

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Welcome to ScholarStreet Admin Dashboard!');
        }

        return back()->withErrors([
            'login' => 'Invalid username or password.',
        ])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Clear all session data to prevent dual-tab access
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}
