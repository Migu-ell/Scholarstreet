<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ScholarController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholar::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by scholarship type
        if ($request->has('scholarship_type') && $request->scholarship_type !== '') {
            $query->where('scholarship_type', $request->scholarship_type);
        }

        $scholars = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Get unique scholarship types for filter dropdown
        $scholarshipTypes = Scholar::distinct()->pluck('scholarship_type');

        return view('scholars.index', compact('scholars', 'scholarshipTypes'));
    }

    public function create()
    {
        return view('scholars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:scholars',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type' => 'required|string|max:255',
            'scholarship_amount' => 'required|numeric|min:0',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'start_date' => 'required|date',
        ]);

        $data = $request->all();

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('scholars', 'public');
        }

        // Initialize requirements status
        $data['requirements_status'] = [
            'enrollment_certificate' => 'pending',
            'grades_copy' => 'pending',
            'barangay_certificate' => 'pending',
            'parent_income_cert' => 'pending',
            'school_id_copy' => 'pending'
        ];

        $scholar = Scholar::create($data);

        return redirect()->route('scholars.index')->with('success', 'Scholar added successfully!');
    }

    public function show(Scholar $scholar)
    {
        $scholar->load('notifications');
        return view('scholars.show', compact('scholar'));
    }

    public function edit(Scholar $scholar)
    {
        return view('scholars.edit', compact('scholar'));
    }

    public function update(Request $request, Scholar $scholar)
    {
        $request->validate([
            'student_id' => 'required|unique:scholars,student_id,' . $scholar->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type' => 'required|string|max:255',
            'scholarship_amount' => 'required|numeric|min:0',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'start_date' => 'required|date',
            'status' => 'required|in:active,graduated,suspended',
        ]);

        $data = $request->all();

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old picture if exists
            if ($scholar->profile_picture) {
                Storage::disk('public')->delete($scholar->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('scholars', 'public');
        }

        $scholar->update($data);

        return redirect()->route('scholars.show', $scholar)->with('success', 'Scholar updated successfully!');
    }

    public function destroy(Scholar $scholar)
    {
        // Delete profile picture if exists
        if ($scholar->profile_picture) {
            Storage::disk('public')->delete($scholar->profile_picture);
        }

        $scholar->delete();

        return redirect()->route('scholars.index')->with('success', 'Scholar deleted successfully!');
    }

    public function graduate(Scholar $scholar)
    {
        $scholar->markAsGraduated();
        
        return redirect()->route('scholars.show', $scholar)->with('success', 'Scholar marked as graduated!');
    }
}