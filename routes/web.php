<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to scholars page for now
Route::get('/', function () {
    return redirect()->route('scholars.index');
});

// Scholar Management Routes
Route::resource('scholars', ScholarController::class);
Route::patch('scholars/{scholar}/graduate', [ScholarController::class, 'graduate'])->name('scholars.graduate');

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
