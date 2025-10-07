<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Redirect to dashboard if already logged in
        if (session('admin_logged_in')) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Simple hardcoded admin credentials for demo
        // In production, this would check against a users table
        $adminUsername = 'admin';
        $adminPassword = 'scholarship2025'; // You can change this

        if ($request->username === $adminUsername && $request->password === $adminPassword) {
            Session::put('admin_logged_in', true);
            Session::put('admin_username', $adminUsername);
            
            return redirect()->route('dashboard')->with('success', 'Welcome to ScholarStreet Admin Dashboard!');
        }

        return back()->withErrors([
            'login' => 'Invalid username or password.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_username');
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}