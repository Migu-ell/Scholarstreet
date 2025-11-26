<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LoginOtpController;
use App\Http\Controllers\GoogleOAuthController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
// Login via OTP (guest flow)
Route::post('/login/request-otp', [LoginOtpController::class, 'requestOtp'])->name('login.request-otp');
Route::get('/login/verify-otp', [LoginOtpController::class, 'showVerify'])->name('login.verify-otp');
Route::post('/login/verify-otp', [LoginOtpController::class, 'verifyOtp'])->name('login.verify-otp.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google OAuth Routes (Student Login)
Route::get('/auth/google', [GoogleOAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleOAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/auth/logout', [GoogleOAuthController::class, 'logout'])->name('auth.logout');

// Debug route to test session
Route::get('/debug/session', function () {
    return response()->json([
        'session_id' => session()->getId(),
        'session_driver' => config('session.driver'),
        'app_url' => config('app.url'),
        'google_redirect' => config('services.google.redirect'),
        'authenticated' => auth()->check(),
        'user' => auth()->user() ? ['id' => auth()->user()->id, 'email' => auth()->user()->email, 'user_type' => auth()->user()->user_type] : null,
    ]);
});

// Student public login page - redirect to main login (unified login page)
Route::get('/student/login', function () {
    return redirect()->route('login');
})->name('student.login');

// Redirect root to login if not authenticated, otherwise to dashboard
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected Admin Routes - using auth check in each route
Route::middleware(['admin.auth'])->group(function () {

// Scholar Management Routes - Custom routes BEFORE resource to avoid conflicts
// Bulk routes first (more specific paths)
Route::post('scholars/bulk/graduate', [ScholarController::class, 'bulkGraduate'])->name('scholars.bulk-graduate');
Route::post('scholars/bulk/delete', [ScholarController::class, 'bulkDelete'])->name('scholars.bulk-delete');
Route::post('scholars/bulk/retry-geocoding', [ScholarController::class, 'bulkRetryGeocoding'])->name('scholars.bulk-retry-geocoding');

// Import routes
Route::get('scholars/import/show', [ScholarController::class, 'showImport'])->name('scholars.import');
Route::post('scholars/import/preview', [ScholarController::class, 'previewImport'])->name('scholars.import.preview');
Route::post('scholars/import/confirm', [ScholarController::class, 'confirmImport'])->name('scholars.import.confirm');
Route::get('scholars/import/template', [ScholarController::class, 'downloadTemplate'])->name('scholars.import.template');

// Individual scholar actions
Route::patch('scholars/{scholar}/graduate', [ScholarController::class, 'graduate'])->name('scholars.graduate');
Route::post('scholars/{scholar}/retry-geocoding', [ScholarController::class, 'retryGeocoding'])->name('scholars.retry-geocoding');

// Resource routes last
Route::resource('scholars', ScholarController::class);

// Location Analytics Routes (Third API Integration)
Route::get('/analytics/locations', [AnalyticsController::class, 'locations'])->name('analytics.locations');
Route::get('/analytics/locations/export', [AnalyticsController::class, 'exportLocation'])->name('analytics.locations.export');

// Notification Routes
Route::resource('notifications', NotificationController::class);
Route::post('notifications/bulk/delete', [NotificationController::class, 'bulkDelete'])->name('notifications.bulk-delete');
Route::post('notifications/quick-announcement', [NotificationController::class, 'quickAnnouncement'])->name('notifications.quick-announcement');
Route::post('notifications/quick-sms', [NotificationController::class, 'quickSMSAnnouncement'])->name('notifications.quick-sms');
Route::get('notifications/sms-balance', [NotificationController::class, 'checkSMSBalance'])->name('notifications.sms-balance');
Route::get('notifications/{notification}/recipients', [NotificationController::class, 'getRecipients'])->name('notifications.recipients');

// SMS Settings
Route::get('sms/settings', function () {
    return view('sms.settings');
})->name('sms.settings');

// Account Settings Routes
Route::get('/account/settings', [AccountSettingsController::class, 'index'])->name('account.settings');
Route::post('/account/email-update', [AccountSettingsController::class, 'updateEmail'])->name('account.email-update');
Route::post('/account/username-change', [AccountSettingsController::class, 'requestUsernameChange'])->name('account.username-change');
Route::post('/account/password-change', [AccountSettingsController::class, 'requestPasswordChange'])->name('account.password-change');
Route::post('/account/phone-update', [AccountSettingsController::class, 'updatePhoneNumber'])->name('account.phone-update');
Route::get('/account/verify-otp', [AccountSettingsController::class, 'showOtpVerification'])->name('account.verify-otp');
Route::post('/account/verify-otp', [AccountSettingsController::class, 'verifyOtp'])->name('account.verify-otp.submit');
Route::post('/account/resend-otp', [AccountSettingsController::class, 'resendOtp'])->name('account.resend-otp');

// Simple dashboard route for testing
Route::get('/dashboard', function () {
    $totalScholars = \App\Models\Scholar::count();
    $activeScholars = \App\Models\Scholar::where('status', 'active')->count();
    $graduatedScholars = \App\Models\Scholar::where('status', 'graduated')->count();
    $totalAmount = \App\Models\Scholar::where('status', 'active')->sum('scholarship_amount');
    $recentScholars = \App\Models\Scholar::latest()->take(5)->get();
    $pendingNotifications = \App\Models\Notification::where('status', 'pending')->count();

    return view('dashboard', compact(
        'totalScholars',
        'activeScholars',
        'graduatedScholars',
        'totalAmount',
        'recentScholars',
        'pendingNotifications'
    ));
})->name('dashboard');

}); // End of protected routes group

// Student Routes (Protected with StudentMiddleware)
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard.index');
    Route::get('/student/analytics', [StudentDashboardController::class, 'analytics'])->name('student.dashboard.analytics');
    Route::post('/student/claims/{claim}/update', [StudentDashboardController::class, 'updateClaim'])->name('student.claims.update');
    Route::get('/student/years', [StudentDashboardController::class, 'getYears'])->name('student.years');
});
