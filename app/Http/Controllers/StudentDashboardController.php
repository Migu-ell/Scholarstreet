<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Models\ScholarshipClaim;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    /**
     * Show the student dashboard with scholar info and notifications.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Find the scholar record by email
        $scholar = Scholar::where('email', $user->email)->first();
        
        if (!$scholar) {
            // If no scholar record found, show a message
            return view('student.dashboard.index', [
                'user' => $user,
                'scholar' => null,
                'notifications' => collect([]),
                'claims' => collect([]),
                'currentYear' => now()->year,
                'currentSemester' => now()->month <= 6 ? 1 : 2,
                'currentClaim' => null,
            ]);
        }

        // Get current year and semester aug-dec=1st sem jan-june=2nd sem
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $currentSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;

        // Get notifications for this scholar where they are in recipients JSON
        $notifications = Notification::where('status', 'sent')
            ->whereJsonContains('recipients', $scholar->id)
            ->orderBy('sent_at', 'desc')
            ->take(10)
            ->get();

        // Get current semester claim status
        $currentClaim = ScholarshipClaim::where('student_id', $user->id)
            ->where('year', $currentYear)
            ->where('semester', $currentSemester)
            ->first();

        // Get all scholarship claims for this student
        $claims = collect([]);
        try {
            $claims = ScholarshipClaim::where('student_id', $user->id)
                ->orderBy('year', 'desc')
                ->orderBy('semester', 'desc')
                ->get();
        } catch (\Exception $e) {
            $claims = collect([]);
        }

        return view('student.dashboard.index', [
            'user' => $user,
            'scholar' => $scholar,
            'notifications' => $notifications,
            'claims' => $claims,
            'currentYear' => $currentYear,
            'currentSemester' => $currentSemester,
            'currentClaim' => $currentClaim,
        ]);
    }

    /**
     * Show analytics page for student - Personal claim history by semester.
     */
    public function analytics(Request $request)
    {
        $user = Auth::user();
        $scholar = Scholar::where('email', $user->email)->first();

        if (!$scholar) {
            return view('student.dashboard.analytics', [
                'user' => $user,
                'scholar' => null,
                'claimHistory' => collect([]),
                'stats' => [
                    'total' => 0,
                    'claimed' => 0,
                    'not_claimed' => 0,
                    'total_amount' => 0,
                ],
            ]);
        }

        // Get all claims for this student
        $claims = ScholarshipClaim::where('student_id', $user->id)
            ->orderBy('year', 'desc')
            ->orderBy('semester', 'desc')
            ->get();

        // Build claim history with semester info
        $claimHistory = $claims->map(function($claim) use ($scholar) {
            return [
                'id' => $claim->id,
                'year' => $claim->year,
                'semester' => $claim->semester,
                'semester_label' => $claim->semester == 1 ? '1st Semester (Aug-Dec)' : '2nd Semester (Jan-Jun)',
                'academic_year' => "A.Y. {$claim->year}-" . ($claim->year + 1),
                'status' => $claim->claim_status,
                'amount' => $claim->amount_received ?? $scholar->scholarship_amount,
                'claimed_at' => $claim->claimed_at,
            ];
        });

        // Calculate stats
        $stats = [
            'total' => $claims->count(),
            'claimed' => $claims->where('claim_status', 'claimed')->count(),
            'not_claimed' => $claims->where('claim_status', 'not_claimed')->count(),
            'pending' => $claims->whereNotIn('claim_status', ['claimed', 'not_claimed'])->count(),
            'total_amount' => $claims->where('claim_status', 'claimed')->sum('amount_received'),
        ];

        // If AJAX request, return JSON for filtering
        if ($request->ajax()) {
            return response()->json([
                'claimHistory' => $claimHistory,
                'stats' => $stats,
            ]);
        }

        return view('student.dashboard.analytics', [
            'user' => $user,
            'scholar' => $scholar,
            'claimHistory' => $claimHistory,
            'stats' => $stats,
        ]);
    }

    /**
     * Get available years for filtering.
     */
    public function getYears()
    {
        $user = Auth::user();
        
        try {
            $years = ScholarshipClaim::where('student_id', $user->id)
                ->distinct()
                ->pluck('year')
                ->sort()
                ->reverse()
                ->values();
        } catch (\Exception $e) {
            $years = collect([now()->year]);
        }

        return response()->json(['years' => $years]);
    }

    /**
     * Student claims their scholarship for current semester.
     */
    public function claimScholarship(Request $request)
    {
        $user = Auth::user();
        $scholar = Scholar::where('email', $user->email)->first();

        if (!$scholar) {
            return redirect()->route('student.dashboard.index')
                ->with('error', 'Scholar record not found.');
        }

        if ($scholar->status !== 'active') {
            return redirect()->route('student.dashboard.index')
                ->with('error', 'Only active scholars can claim scholarships.');
        }

        // Get current semester (Aug-Dec = 1st Sem, Jan-Jun = 2nd Sem)
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $currentSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;

        // Check if already claimed
        $existingClaim = ScholarshipClaim::where('student_id', $user->id)
            ->where('year', $currentYear)
            ->where('semester', $currentSemester)
            ->first();

        if ($existingClaim && $existingClaim->claim_status === 'claimed') {
            return redirect()->route('student.dashboard.index')
                ->with('info', 'You have already claimed your scholarship for this semester.');
        }

        // Create or update claim record
        ScholarshipClaim::updateOrCreate(
            [
                'student_id' => $user->id,
                'year' => $currentYear,
                'semester' => $currentSemester,
            ],
            [
                'scholarship_id' => 1, // placeholder value
                'claim_status' => 'claimed',
                'amount_received' => $scholar->scholarship_amount,
            ]
        );

        $semesterLabel = $currentSemester == 1 ? '1st Semester' : '2nd Semester';

        return redirect()->route('student.dashboard.index')
            ->with('success', "Scholarship claimed successfully for {$semesterLabel}, A.Y. {$currentYear}-" . ($currentYear + 1) . "!");
    }

    /**
     * Update scholar password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'min:5',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z]).+$/'
            ],
        ], [
            'password.regex' => 'Password must have at least 1 uppercase and 1 lowercase letter.',
            'password.confirmed' => 'Passwords do not match.',
            'password.min' => 'Password must be at least 5 characters.',
        ]);

        $user = Auth::user();
        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $user->save();

        return redirect()->route('student.dashboard.index')
            ->with('success', 'Password updated successfully!');
    }
}
