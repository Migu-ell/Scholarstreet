@extends('layouts.standalone')

@section('title', 'Student Login')

@section('content')
<style>
    .student-login { max-width: 480px; margin: 0 auto; }
    .login-card { background: white; border: 1px solid #e5e5e5; border-radius: 14px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .login-header { text-align: center; margin-bottom: 28px; }
    .login-header h1 { font-size: 24px; font-weight: 700; color: #111827; margin: 12px 0 8px; }
    .login-header p { color: #6b7280; font-size: 14px; }
    .oauth-button { width: 100%; padding: 12px 16px; border-radius: 10px; border: 1px solid #d1d5db; background: white; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 12px; font-weight: 600; transition: all 0.2s; margin-bottom: 16px; }
    .oauth-button:hover { background: #f9fafb; }
    .oauth-button.google { border-color: #d32f2f; }
    .oauth-button.google:hover { background: #fff5f5; }
    .divider { text-align: center; margin: 24px 0; position: relative; }
    .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e5e7eb; }
    .divider span { position: relative; background: white; padding: 0 12px; color: #6b7280; font-size: 14px; }
    .admin-link { text-align: center; font-size: 13px; }
    .admin-link a { color: #C62828; text-decoration: none; font-weight: 600; }
    .admin-link a:hover { text-decoration: underline; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
    .alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }
    .alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #DCFCE7; }
    .oauth-button.google { 
        background: linear-gradient(135deg, #4285F4 0%, #EA4335 100%);
        color: white;
        border-color: transparent;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(66, 133, 244, 0.3);
    }
    .oauth-button.google:hover {
        background: linear-gradient(135deg, #2b5ff4 0%, #d63321 100%);
        box-shadow: 0 4px 12px rgba(66, 133, 244, 0.4);
        transform: translateY(-1px);
    }
    .oauth-button.google svg { filter: brightness(0) invert(1); }
</style>

<div class="student-login">
    <div class="login-card">
        <div class="login-header">
            <h1>ScholarStreet</h1>
            <p>Student Scholarship Portal</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('auth.google') }}" class="oauth-button google">
            <svg width="20" height="20" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Sign in with Google
        </a>

        <div class="divider">
            <span>or</span>
        </div>

        <form action="{{ route('login.request-otp') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="your.email@school.edu" required>
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white py-2 rounded-lg font-semibold hover:bg-gray-800 transition">
                Continue with Email OTP
            </button>
        </form>

        <div class="divider" style="margin-top: 24px; margin-bottom: 20px;"></div>

        <div class="admin-link">
            <p>Are you an admin? <a href="{{ route('login') }}">Admin Login</a></p>
            <p style="font-size: 12px; color: #9CA3AF; margin-top: 8px;">Admin: <strong>admin</strong> / <strong>admin123</strong></p>
        </div>
    </div>

    <!-- Info Section -->
    <div style="margin-top: 32px; padding: 20px; background: white; border-radius: 12px; border: 1px solid #e5e5e5;">
        <h3 style="font-weight: 600; color: #111827; margin-bottom: 12px;">ℹ️ Student Portal Features</h3>
        <ul style="font-size: 14px; color: #6b7280; line-height: 1.8; list-style-position: inside;">
            <li>✓ Track your scholarship claims</li>
            <li>✓ View claim status for each semester</li>
            <li>✓ Analyze your scholarship amounts by type</li>
            <li>✓ Secure GSuite authentication</li>
        </ul>
    </div>
</div>

@endsection
