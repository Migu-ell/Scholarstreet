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
            ]);
        }

        // Get current year and semester
        $currentYear = now()->year;
        $currentSemester = now()->month <= 6 ? 1 : 2;

        // Get notifications for this scholar (where they are in recipients JSON)
        $notifications = Notification::where('status', 'sent')
            ->whereJsonContains('recipients', $scholar->id)
            ->orderBy('sent_at', 'desc')
            ->take(10)
            ->get();

        // Get scholarship claims for this student (if claims table is being used)
        $claims = collect([]);
        try {
            $claims = ScholarshipClaim::where('student_id', $user->id)
                ->orderBy('year', 'desc')
                ->orderBy('semester', 'desc')
                ->get();
        } catch (\Exception $e) {
            // Claims table might not have the right structure yet
            $claims = collect([]);
        }

        return view('student.dashboard.index', [
            'user' => $user,
            'scholar' => $scholar,
            'notifications' => $notifications,
            'claims' => $claims,
            'currentYear' => $currentYear,
            'currentSemester' => $currentSemester,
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
     * Update claim status (AJAX endpoint).
     */
    public function updateClaim(Request $request, $claimId)
    {
        $claim = ScholarshipClaim::findOrFail($claimId);

        // Ensure only the student can update their own claims
        if ($claim->student_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'claim_status' => 'required|in:claimed,not_claimed,pending',
            'amount_received' => 'nullable|numeric|min:0',
        ]);

        $claim->update($validated);

        return response()->json([
            'success' => true,
            'claim' => $claim,
            'message' => 'Claim status updated successfully.',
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
}
