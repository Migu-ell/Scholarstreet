<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LoginOtpController;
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

// Redirect root to login if not authenticated, otherwise to dashboard
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected Admin Routes - using auth check in each route
Route::middleware(['admin.auth'])->group(function () {

// Scholar Management Routes
Route::resource('scholars', ScholarController::class);
Route::get('scholars/import/show', [ScholarController::class, 'showImport'])->name('scholars.import');
Route::post('scholars/import/preview', [ScholarController::class, 'previewImport'])->name('scholars.import.preview');
Route::post('scholars/import/confirm', [ScholarController::class, 'confirmImport'])->name('scholars.import.confirm');
Route::get('scholars/import/template', [ScholarController::class, 'downloadTemplate'])->name('scholars.import.template');

// Location Analytics Routes (Third API Integration)
Route::get('/analytics/locations', [AnalyticsController::class, 'locations'])->name('analytics.locations');
Route::get('/analytics/locations/export', [AnalyticsController::class, 'exportLocation'])->name('analytics.locations.export');

// Notification Routes
Route::resource('notifications', NotificationController::class);
Route::post('notifications/quick-announcement', [NotificationController::class, 'quickAnnouncement'])->name('notifications.quick-announcement');
Route::post('notifications/quick-sms', [NotificationController::class, 'quickSMSAnnouncement'])->name('notifications.quick-sms');
Route::get('notifications/sms-balance', [NotificationController::class, 'checkSMSBalance'])->name('notifications.sms-balance');
Route::get('notifications/{notification}/recipients', [NotificationController::class, 'getRecipients'])->name('notifications.recipients');

// SMS Settings
Route::get('sms/settings', function () {
    return view('sms.settings');
})->name('sms.settings');
Route::patch('scholars/{scholar}/graduate', [ScholarController::class, 'graduate'])->name('scholars.graduate');

// Account Settings Routes
Route::get('/account/settings', [AccountSettingsController::class, 'index'])->name('account.settings');
Route::post('/account/email-update', [AccountSettingsController::class, 'updateEmail'])->name('account.email-update');
Route::post('/account/username-change', [AccountSettingsController::class, 'requestUsernameChange'])->name('account.username-change');
Route::post('/account/password-change', [AccountSettingsController::class, 'requestPasswordChange'])->name('account.password-change');
Route::post('/account/phone-update', [AccountSettingsController::class, 'updatePhoneNumber'])->name('account.phone-update');
Route::get('/account/verify-otp', [AccountSettingsController::class, 'showOtpVerification'])->name('account.verify-otp');
Route::post('/account/verify-otp', [AccountSettingsController::class, 'verifyOtp'])->name('account.verify-otp.submit');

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
