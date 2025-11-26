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
     * Show analytics page for student.
     */
    public function analytics(Request $request)
    {
        $user = Auth::user();
        $scholar = Scholar::where('email', $user->email)->first();

        if (!$scholar) {
            return view('student.dashboard.analytics', [
                'user' => $user,
                'scholar' => null,
                'claims' => collect([]),
                'totalAmount' => 0,
                'claimedCount' => 0,
                'pendingCount' => 0,
            ]);
        }

        $year = $request->query('year', now()->year);

        // Get claims for this year
        $claims = collect([]);
        $totalAmount = 0;
        $claimedCount = 0;
        $pendingCount = 0;

        try {
            $claims = ScholarshipClaim::where('student_id', $user->id)
                ->where('year', $year)
                ->get();
            
            $totalAmount = $claims->sum('amount_received');
            $claimedCount = $claims->where('claim_status', 'claimed')->count();
            $pendingCount = $claims->where('claim_status', 'pending')->count();
        } catch (\Exception $e) {
            // Claims table might not be set up properly
        }

        return view('student.dashboard.analytics', [
            'user' => $user,
            'scholar' => $scholar,
            'claims' => $claims,
            'totalAmount' => $totalAmount,
            'claimedCount' => $claimedCount,
            'pendingCount' => $pendingCount,
            'year' => $year,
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
