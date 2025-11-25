<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipClaim;
use App\Models\ScholarshipType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class StudentDashboardController extends Controller
{
    /**
     * Show the student dashboard with scholarships and claims.
     */
    public function index()
    {
        $student = Auth::user();
        
        // Get current year and semester
        $currentYear = now()->year;
        $currentSemester = now()->month <= 6 ? 1 : 2;

        // Get all scholarships available to this student
        // (In a real system, there would be a many-to-many relationship)
        $scholarships = ScholarshipType::all();

        // Get or create claim records for current semester/year
        $claims = [];
        foreach ($scholarships as $scholarship) {
            $claim = ScholarshipClaim::where('student_id', $student->id)
                ->where('scholarship_id', $scholarship->id)
                ->where('semester', $currentSemester)
                ->where('year', $currentYear)
                ->first();

            if (!$claim) {
                $claim = ScholarshipClaim::create([
                    'student_id' => $student->id,
                    'scholarship_id' => $scholarship->id,
                    'claim_status' => 'pending',
                    'semester' => $currentSemester,
                    'year' => $currentYear,
                ]);
            }

            $claims[] = $claim->load('scholarship');
        }

        // Convert to collection for blade compatibility
        $claims = collect($claims);

        return view('student.dashboard.index', [
            'student' => $student,
            'claims' => $claims,
            'currentYear' => $currentYear,
            'currentSemester' => $currentSemester,
        ]);
    }

    /**
     * Show analytics page or return JSON data for AJAX filtering.
     */
    public function analytics(Request $request)
    {
        $student = Auth::user();

        // Check if it's an AJAX request (returns JSON)
        if ($request->wantsJson()) {
            return $this->getAnalyticsData($request, $student);
        }

        // Return the analytics view
        $year = $request->query('year', now()->year);
        $semester = $request->query('semester', null);
        $type = $request->query('type', null);

        $query = ScholarshipClaim::forStudent($student->id)->byYear($year);

        if ($semester) {
            $query->bySemester($semester);
        }

        // Filter by scholarship type if provided
        if ($type) {
            $scholarshipType = ScholarshipType::where('name', $type)->first();
            if ($scholarshipType) {
                $query->where('scholarship_id', $scholarshipType->id);
            }
        }

        $claims = $query->with('scholarship')->get();

        // Group by semester
        $bySemester = $this->groupBySemester($claims);

        // Group by category (scholarship type)
        $byCategory = $this->groupByCategory($claims);

        // Calculate totals
        $totalAmount = $claims->sum('amount_received');
        $claimedCount = $claims->where('claim_status', 'claimed')->count();
        $pendingCount = $claims->where('claim_status', 'pending')->count();
        $notClaimedCount = $claims->where('claim_status', 'not_claimed')->count();

        return view('student.dashboard.analytics', [
            'student' => $student,
            'bySemester' => $bySemester,
            'byCategory' => $byCategory,
            'totalAmount' => $totalAmount,
            'claimedCount' => $claimedCount,
            'pendingCount' => $pendingCount,
            'notClaimedCount' => $notClaimedCount,
            'year' => $year,
            'semester' => $semester,
        ]);
    }

    /**
     * Get analytics data as JSON for AJAX requests.
     */
    private function getAnalyticsData(Request $request, $student)
    {
        $year = $request->query('year', now()->year);
        $semester = $request->query('semester', null);
        $type = $request->query('type', null);

        $query = ScholarshipClaim::forStudent($student->id)->byYear($year);

        if ($semester) {
            $query->bySemester($semester);
        }

        // Filter by scholarship type if provided
        if ($type) {
            $scholarshipType = ScholarshipType::where('name', $type)->first();
            if ($scholarshipType) {
                $query->where('scholarship_id', $scholarshipType->id);
            }
        }

        $claims = $query->with('scholarship')->get();

        // Group by semester
        $bySemester = $this->groupBySemester($claims);

        // Group by category (scholarship type)
        $byCategory = $this->groupByCategory($claims);

        // Calculate counts
        $claimedCount = $claims->where('claim_status', 'claimed')->count();
        $pendingCount = $claims->where('claim_status', 'pending')->count();
        $notClaimedCount = $claims->where('claim_status', 'not_claimed')->count();

        return response()->json([
            'bySemester' => $bySemester,
            'byCategory' => $byCategory,
            'claimedCount' => $claimedCount,
            'pendingCount' => $pendingCount,
            'notClaimedCount' => $notClaimedCount,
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
     * Group claims by semester.
     */
    private function groupBySemester(Collection $claims): array
    {
        $grouped = [];

        foreach ($claims as $claim) {
            $key = "Semester {$claim->semester}, {$claim->year}";
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'semester' => $claim->semester,
                    'year' => $claim->year,
                    'total' => 0,
                    'count' => 0,
                ];
            }
            $grouped[$key]['total'] += $claim->amount_received ?? 0;
            $grouped[$key]['count']++;
        }

        return $grouped;
    }

    /**
     * Group claims by scholarship category.
     */
    private function groupByCategory(Collection $claims): array
    {
        $grouped = [];

        foreach ($claims as $claim) {
            $category = $claim->scholarship->name ?? 'Unknown';
            if (!isset($grouped[$category])) {
                $grouped[$category] = [
                    'name' => $category,
                    'total' => 0,
                    'count' => 0,
                ];
            }
            $grouped[$category]['total'] += $claim->amount_received ?? 0;
            $grouped[$category]['count']++;
        }

        return $grouped;
    }

    /**
     * Get available years for filtering.
     */
    public function getYears()
    {
        $student = Auth::user();
        $years = ScholarshipClaim::forStudent($student->id)
            ->distinct()
            ->pluck('year')
            ->sort()
            ->reverse()
            ->values();

        return response()->json(['years' => $years]);
    }
}
