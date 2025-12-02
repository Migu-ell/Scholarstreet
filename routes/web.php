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

// Activity Logs Routes (Spatie Activity Log)
Route::get('/activity', function () {
    $query = \Spatie\Activitylog\Models\Activity::with(['causer'])->latest();
    
    // Apply filters
    if (request('subject_type')) {
        $query->where('subject_type', request('subject_type'));
    }
    if (request('event')) {
        $query->where('event', request('event'));
    }
    if (request('causer_id')) {
        $query->where('causer_id', request('causer_id'));
    }
    if (request('date_range')) {
        switch (request('date_range')) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->where('created_at', '>=', now()->startOfWeek());
                break;
            case 'month':
                $query->where('created_at', '>=', now()->startOfMonth());
                break;
        }
    }
    
    $activities = $query->paginate(20);
    
    // Get stats period (default to today)
    $statsPeriod = request('stats_period', 'today');
    $statsQuery = \Spatie\Activitylog\Models\Activity::query();
    
    switch ($statsPeriod) {
        case 'today':
            $statsQuery->whereDate('created_at', today());
            break;
        case 'week':
            $statsQuery->where('created_at', '>=', now()->startOfWeek());
            break;
        case 'month':
            $statsQuery->where('created_at', '>=', now()->startOfMonth());
            break;
        // 'all' = no filter
    }
    
    $stats = [
        'total' => (clone $statsQuery)->count(),
        'created' => (clone $statsQuery)->where('event', 'created')->count(),
        'updated' => (clone $statsQuery)->where('event', 'updated')->count(),
        'deleted' => (clone $statsQuery)->where('event', 'deleted')->count(),
        'period' => $statsPeriod,
    ];
    
    // Get users for filter dropdown
    $users = \App\Models\User::where('user_type', 'admin')->get();
    
    return view('activity.index', compact('activities', 'stats', 'users'));
})->name('activity.index');

// Activity Logs Export
Route::get('/activity/export', function () {
    $query = \Spatie\Activitylog\Models\Activity::with('causer')->latest();
    
    // Apply same filters
    if (request('subject_type')) {
        $query->where('subject_type', request('subject_type'));
    }
    if (request('event')) {
        $query->where('event', request('event'));
    }
    if (request('causer_id')) {
        $query->where('causer_id', request('causer_id'));
    }
    if (request('date_range')) {
        switch (request('date_range')) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->where('created_at', '>=', now()->startOfWeek());
                break;
            case 'month':
                $query->where('created_at', '>=', now()->startOfMonth());
                break;
        }
    }
    
    $activities = $query->get();
    
    $filename = "activity_logs_" . now()->format('Y-m-d') . ".csv";
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
    ];
    
    $callback = function() use ($activities) {
        $file = fopen('php://output', 'w');
        
        // Header
        fputcsv($file, ['Date/Time', 'User', 'Event', 'Subject Type', 'Description']);
        
        foreach ($activities as $activity) {
            fputcsv($file, [
                $activity->created_at->format('Y-m-d H:i:s'),
                $activity->causer ? $activity->causer->name : 'System',
                ucfirst($activity->event ?? 'unknown'),
                class_basename($activity->subject_type ?? ''),
                $activity->description,
            ]);
        }
        
        fclose($file);
    };
    
    return response()->stream($callback, 200, $headers);
})->name('activity.export');

// Claims Analytics Route
Route::get('/analytics/claims', function () {
    // Semester: August-December = 1st Sem, January-June = 2nd Sem
    $currentMonth = now()->month;
    $defaultSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;
    
    // Academic Year logic: Aug-Dec = start of new A.Y., Jan-Jul = same A.Y. as previous year
    $defaultYear = ($currentMonth >= 8) ? now()->year : now()->year - 1;
    
    $currentYear = (int) request('academic_year', $defaultYear);
    $currentSemester = (int) request('semester', $defaultSemester);
    
    // Get available academic years (from claims data + scholars data)
    $claimYears = \App\Models\ScholarshipClaim::distinct()->pluck('year')->toArray();
    $scholarYears = \App\Models\Scholar::selectRaw('YEAR(created_at) as year')->distinct()->pluck('year')->toArray();
    $availableYears = collect(array_merge($claimYears, $scholarYears, [$defaultYear]))
        ->unique()
        ->filter()
        ->sort()
        ->values();
    
    // Get tracking start date (when system started recording)
    $trackingStartDate = \App\Models\ScholarshipClaim::min('created_at') 
        ?? \App\Models\Scholar::min('created_at') 
        ?? now();
    
    // Get filter values
    $filterYearLevel = request('year_level', '');
    $filterScholarshipType = request('scholarship_type', '');
    $filterCourse = request('course', '');
    $filterStatus = request('status', '');
    
    // Build query with filters
    $query = \App\Models\Scholar::where('status', 'active');
    
    if ($filterYearLevel) {
        $query->where('year_level', $filterYearLevel);
    }
    if ($filterScholarshipType) {
        $query->where('scholarship_type', $filterScholarshipType);
    }
    if ($filterCourse) {
        $query->where('course', $filterCourse);
    }
    
    // Get scholars with claim status
    $scholars = $query->get()
        ->map(function ($scholar) use ($currentYear, $currentSemester) {
            // Check if there's a claim record for this scholar
            $claim = \App\Models\ScholarshipClaim::where('year', $currentYear)
                ->where('semester', $currentSemester)
                ->whereHas('student', fn($q) => $q->where('email', $scholar->email))
                ->first();
            
            return [
                'id' => $scholar->id,
                'student_id' => $scholar->student_id,
                'full_name' => $scholar->full_name,
                'email' => $scholar->email,
                'course' => $scholar->course,
                'year_level' => $scholar->year_level,
                'scholarship_type' => $scholar->scholarship_type,
                'scholarship_amount' => $scholar->scholarship_amount,
                'claim_status' => $claim ? $claim->claim_status : 'not_claimed',
                'claim_id' => $claim ? $claim->id : null,
            ];
        });
    
    // Apply status filter after mapping
    if ($filterStatus) {
        $scholars = $scholars->filter(fn($s) => $s['claim_status'] === $filterStatus)->values();
    }
    
    // Calculate stats
    $claimedScholars = $scholars->where('claim_status', 'claimed');
    $unclaimedScholars = $scholars->where('claim_status', '!=', 'claimed');
    
    $stats = [
        'claimed' => $claimedScholars->count(),
        'not_claimed' => $unclaimedScholars->count(),
        'total_claimed_amount' => $claimedScholars->sum('scholarship_amount'),
        'total_unclaimed_amount' => $unclaimedScholars->sum('scholarship_amount'),
    ];
    
    // Group by scholarship type with detailed stats
    $byScholarshipType = $scholars->groupBy('scholarship_type')
        ->map(function ($group, $type) {
            $claimed = $group->where('claim_status', 'claimed');
            $unclaimed = $group->where('claim_status', '!=', 'claimed');
            return [
                'total' => $group->count(),
                'claimed' => $claimed->count(),
                'unclaimed' => $unclaimed->count(),
                'claimed_amount' => $claimed->sum('scholarship_amount'),
                'unclaimed_amount' => $unclaimed->sum('scholarship_amount'),
            ];
        })
        ->filter(fn($data, $type) => $type !== null && $type !== '')
        ->sortKeys();
    
    // Get unique values for filters
    $scholarshipTypes = \App\Models\Scholar::whereNotNull('scholarship_type')
        ->where('scholarship_type', '!=', '')
        ->distinct()
        ->pluck('scholarship_type')
        ->sort()
        ->values();
    
    $courses = \App\Models\Scholar::whereNotNull('course')
        ->where('course', '!=', '')
        ->distinct()
        ->pluck('course')
        ->sort()
        ->values();
    
    $yearLevels = \App\Models\Scholar::whereNotNull('year_level')
        ->where('year_level', '!=', '')
        ->distinct()
        ->pluck('year_level')
        ->sort()
        ->values();
    
    return view('analytics.claims', compact(
        'scholars',
        'stats',
        'scholarshipTypes',
        'courses',
        'yearLevels',
        'byScholarshipType',
        'currentYear',
        'currentSemester',
        'availableYears',
        'trackingStartDate',
        'filterYearLevel',
        'filterScholarshipType',
        'filterCourse',
        'filterStatus'
    ));
})->name('analytics.claims');

// Claims Export (PDF/Excel)
Route::get('/analytics/claims/export', function () {
    $format = request('format', 'pdf');
    
    // Same academic year/semester logic
    $currentMonth = now()->month;
    $defaultSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;
    $defaultYear = ($currentMonth >= 8) ? now()->year : now()->year - 1;
    
    $currentYear = (int) request('academic_year', $defaultYear);
    $currentSemester = (int) request('semester', $defaultSemester);
    
    // Get filter values
    $filterYearLevel = request('year_level', '');
    $filterScholarshipType = request('scholarship_type', '');
    $filterCourse = request('course', '');
    $filterStatus = request('status', '');
    
    // Build query with filters
    $query = \App\Models\Scholar::where('status', 'active');
    
    if ($filterYearLevel) {
        $query->where('year_level', $filterYearLevel);
    }
    if ($filterScholarshipType) {
        $query->where('scholarship_type', $filterScholarshipType);
    }
    if ($filterCourse) {
        $query->where('course', $filterCourse);
    }
    
    // Get scholars with claim status
    $scholars = $query->get()
        ->map(function ($scholar) use ($currentYear, $currentSemester) {
            $claim = \App\Models\ScholarshipClaim::where('year', $currentYear)
                ->where('semester', $currentSemester)
                ->whereHas('student', fn($q) => $q->where('email', $scholar->email))
                ->first();
            
            return [
                'id' => $scholar->id,
                'student_id' => $scholar->student_id,
                'full_name' => $scholar->full_name,
                'email' => $scholar->email,
                'course' => $scholar->course,
                'year_level' => $scholar->year_level,
                'scholarship_type' => $scholar->scholarship_type,
                'scholarship_amount' => $scholar->scholarship_amount,
                'claim_status' => $claim ? $claim->claim_status : 'not_claimed',
            ];
        });
    
    // Apply status filter
    if ($filterStatus) {
        $scholars = $scholars->filter(fn($s) => $s['claim_status'] === $filterStatus)->values();
    }
    
    // Calculate stats
    $claimedScholars = $scholars->where('claim_status', 'claimed');
    $unclaimedScholars = $scholars->where('claim_status', '!=', 'claimed');
    
    $stats = [
        'claimed' => $claimedScholars->count(),
        'not_claimed' => $unclaimedScholars->count(),
        'total_claimed_amount' => $claimedScholars->sum('scholarship_amount'),
        'total_unclaimed_amount' => $unclaimedScholars->sum('scholarship_amount'),
    ];
    
    $semesterText = $currentSemester == 1 ? '1st Semester' : '2nd Semester';
    $academicYearText = "A.Y. {$currentYear}-" . ($currentYear + 1);
    
    if ($format === 'excel') {
        // CSV export
        $filename = "claims_report_{$currentYear}_{$currentSemester}.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($scholars, $stats, $currentYear, $semesterText) {
            $file = fopen('php://output', 'w');
            
            // Header info
            fputcsv($file, ['Scholarship Claims Report']);
            fputcsv($file, ["Academic Year: {$currentYear} - " . ($currentYear + 1)]);
            fputcsv($file, ["Semester: {$semesterText}"]);
            fputcsv($file, ["Generated: " . now()->format('F j, Y g:i A')]);
            fputcsv($file, []);
            
            // Summary
            fputcsv($file, ['Summary']);
            fputcsv($file, ['Total Claimed', $stats['claimed']]);
            fputcsv($file, ['Total Not Claimed', $stats['not_claimed']]);
            fputcsv($file, ['Claimed Amount', number_format($stats['total_claimed_amount'], 2)]);
            fputcsv($file, ['Unclaimed Amount', number_format($stats['total_unclaimed_amount'], 2)]);
            fputcsv($file, []);
            
            // Data headers
            fputcsv($file, ['Student ID', 'Full Name', 'Course', 'Year Level', 'Scholarship Type', 'Amount', 'Status']);
            
            foreach ($scholars as $scholar) {
                fputcsv($file, [
                    $scholar['student_id'],
                    $scholar['full_name'],
                    $scholar['course'] ?? '-',
                    $scholar['year_level'] ?? '-',
                    $scholar['scholarship_type'] ?? '-',
                    number_format($scholar['scholarship_amount'] ?? 0, 2),
                    ucfirst(str_replace('_', ' ', $scholar['claim_status'])),
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    // PDF export
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('analytics.exports.claims-pdf', [
        'scholars' => $scholars,
        'stats' => $stats,
        'currentYear' => $currentYear,
        'currentSemester' => $currentSemester,
        'semesterText' => $semesterText,
        'academicYearText' => $academicYearText,
        'filterYearLevel' => $filterYearLevel,
        'filterScholarshipType' => $filterScholarshipType,
        'filterCourse' => $filterCourse,
        'filterStatus' => $filterStatus,
    ]);
    
    $pdf->setPaper('A4', 'landscape');
    
    return $pdf->download("claims_report_{$currentYear}_{$currentSemester}.pdf");
})->name('analytics.claims.export');

// Bulk update claims status
Route::post('/claims/bulk-update', function () {
    $scholarIds = request('scholar_ids', []);
    $status = request('status');
    $year = request('year', now()->year);
    
    // Semester: August-December = 1st Sem, January-June = 2nd Sem
    $currentMonth = now()->month;
    $defaultSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;
    $semester = request('semester', $defaultSemester);
    
    if (empty($scholarIds) || !in_array($status, ['claimed', 'not_claimed'])) {
        return response()->json(['success' => false, 'message' => 'Invalid request']);
    }
    
    $updated = 0;
    
    foreach ($scholarIds as $scholarId) {
        $scholar = \App\Models\Scholar::find($scholarId);
        if (!$scholar) continue;
        
        // Find or get user by email
        $user = \App\Models\User::where('email', $scholar->email)->first();
        
        if (!$user) {
            // Create user record if doesn't exist (for claim tracking)
            $user = \App\Models\User::create([
                'name' => $scholar->full_name,
                'email' => $scholar->email,
                'password' => bcrypt('temporary'),
                'user_type' => 'student',
            ]);
        }
        
        // Update or create claim record (scholarship_id defaults to 1)
        \App\Models\ScholarshipClaim::updateOrCreate(
            [
                'student_id' => $user->id,
                'year' => $year,
                'semester' => $semester,
            ],
            [
                'scholarship_id' => 1,
                'claim_status' => $status,
                'amount_received' => $status === 'claimed' ? $scholar->scholarship_amount : null,
            ]
        );
        
        $updated++;
    }
    
    return response()->json([
        'success' => true,
        'message' => "Updated {$updated} scholar(s)",
        'updated' => $updated
    ]);
})->name('claims.bulk-update');

// Notification Routes - Specific routes MUST come before the resource route
Route::get('notifications/sms-balance', [NotificationController::class, 'checkSMSBalance'])->name('notifications.sms-balance');
Route::post('notifications/bulk/delete', [NotificationController::class, 'bulkDelete'])->name('notifications.bulk-delete');
Route::post('notifications/quick-announcement', [NotificationController::class, 'quickAnnouncement'])->name('notifications.quick-announcement');
Route::post('notifications/quick-sms', [NotificationController::class, 'quickSMSAnnouncement'])->name('notifications.quick-sms');
Route::resource('notifications', NotificationController::class);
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

    // Claim Statistics (for current semester) - simplified: claimed vs not claimed
    // Semester: August-December = 1st Sem, January-June = 2nd Sem
    $currentMonth = now()->month;
    $currentYear = now()->year;
    $currentSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;
    
    // Count from scholars table (simpler approach)
    $activeScholarsForClaims = \App\Models\Scholar::where('status', 'active')->get();
    $claimedCount = 0;
    $claimedAmount = 0;
    
    foreach ($activeScholarsForClaims as $scholar) {
        $claim = \App\Models\ScholarshipClaim::where('year', $currentYear)
            ->where('semester', $currentSemester)
            ->where('claim_status', 'claimed')
            ->whereHas('student', fn($q) => $q->where('email', $scholar->email))
            ->first();
        
        if ($claim) {
            $claimedCount++;
            $claimedAmount += $scholar->scholarship_amount;
        }
    }
    
    $claimStats = [
        'claimed' => $claimedCount,
        'not_claimed' => $activeScholarsForClaims->count() - $claimedCount,
        'total_claimed_amount' => $claimedAmount,
        'total' => $activeScholarsForClaims->count(),
        'current_semester' => $currentSemester,
        'current_year' => $currentYear,
    ];
    $claimStats['current_semester'] = $currentSemester;
    $claimStats['current_year'] = $currentYear;

    return view('dashboard', compact(
        'totalScholars',
        'activeScholars',
        'graduatedScholars',
        'totalAmount',
        'recentScholars',
        'pendingNotifications',
        'claimStats'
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
