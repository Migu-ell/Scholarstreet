<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Models\ScholarshipClaim;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with statistics.
     */
    public function index()
    {
        $totalScholars = Scholar::count();
        $activeScholars = Scholar::where('status', 'active')->count();
        $graduatedScholars = Scholar::where('status', 'graduated')->count();
        $totalAmount = Scholar::where('status', 'active')->sum('scholarship_amount');
        $recentScholars = Scholar::latest()->take(5)->get();
        $pendingNotifications = Notification::where('status', 'pending')->count();

        // Claim Statistics (for current semester)
        // Semester: August-December = 1st Sem, January-June = 2nd Sem
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $currentSemester = ($currentMonth >= 8 && $currentMonth <= 12) ? 1 : 2;
        
        // Count from scholars table
        $activeScholarsForClaims = Scholar::where('status', 'active')->get();
        $claimedCount = 0;
        $claimedAmount = 0;
        
        foreach ($activeScholarsForClaims as $scholar) {
            $claim = ScholarshipClaim::where('year', $currentYear)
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

        return view('dashboard', compact(
            'totalScholars',
            'activeScholars',
            'graduatedScholars',
            'totalAmount',
            'recentScholars',
            'pendingNotifications',
            'claimStats'
        ));
    }
}
