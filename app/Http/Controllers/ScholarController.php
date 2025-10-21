<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Models\Notification;
use App\Services\GeocodingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ScholarController extends Controller
{
    // Hardcoded scholarship types - edit these if client needs more
    private static $scholarshipTypes = [
        'Academic Excellence',
        'Athletic Scholarship',
        'Need-Based Scholarship',
        'Merit Scholarship',
        'STEM Scholarship',
        'Arts Scholarship',
        'Community Service Scholarship',
        'Other'
    ];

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

        // Order by newest first, show 10 per page
        $scholars = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get scholarship types array
        $scholarshipTypes = self::$scholarshipTypes;

        return view('scholars.index', compact('scholars', 'scholarshipTypes'));
    }

    public function create()
    {
        $scholarshipTypes = self::$scholarshipTypes;
        return view('scholars.create', compact('scholarshipTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:scholars',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20', // Updated field name
            'address' => 'nullable|string',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
            'scholarship_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $data = $request->all();

        // Geocode the address if provided
        if (!empty($data['address'])) {
            $geocodingService = new GeocodingService();
            $locationData = $geocodingService->geocodeAddress($data['address']);

            if ($locationData['success']) {
                $data['latitude'] = $locationData['latitude'];
                $data['longitude'] = $locationData['longitude'];
                $data['region'] = $locationData['address_components']['region'];
                $data['city'] = $locationData['address_components']['city'];
                $data['province'] = $locationData['address_components']['province'];
            }
        }

    $scholar = Scholar::create($data);

        return redirect()->route('scholars.index')->with('success', 'Scholar added successfully! Location data has been automatically geocoded.');
    }

    public function show(Scholar $scholar)
    {
        // Get notifications that include this scholar (bulk notifications)
        $notifications = \App\Models\Notification::whereJsonContains('recipients', $scholar->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('scholars.show', compact('scholar', 'notifications'));
    }

    public function edit(Scholar $scholar)
    {
        $scholarshipTypes = self::$scholarshipTypes;
        return view('scholars.edit', compact('scholar','scholarshipTypes'));
    }

    public function update(Request $request, Scholar $scholar)
    {
        $request->validate([
            'student_id' => 'required|unique:scholars,student_id,' . $scholar->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20', // Updated field name
            'address' => 'nullable|string',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type_id' => 'required|exists:scholarship_types,id',
            'scholarship_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'status' => 'required|in:active,graduated,suspended,inactive',
            'notes' => 'nullable|string'
        ]);

        $data = $request->all();

        // Geocode the address if it has changed
        if (!empty($data['address']) && $data['address'] !== $scholar->address) {
            $geocodingService = new GeocodingService();
            $locationData = $geocodingService->geocodeAddress($data['address']);

            if ($locationData['success']) {
                $data['latitude'] = $locationData['latitude'];
                $data['longitude'] = $locationData['longitude'];
                $data['region'] = $locationData['address_components']['region'];
                $data['city'] = $locationData['address_components']['city'];
                $data['province'] = $locationData['address_components']['province'];
            }
        }

        $scholar->update($data);

        return redirect()->route('scholars.show', $scholar)->with('success', 'Scholar updated successfully! Location data updated if address changed.');
    }

    public function destroy(Scholar $scholar)
    {
        $scholar->delete();
        return redirect()->route('scholars.index')->with('success', 'Scholar deleted successfully!');
    }

    public function graduate(Scholar $scholar)
    {
        $scholar->markAsGraduated();

        return redirect()->route('scholars.show', $scholar)->with('success', 'Scholar marked as graduated!');
    }
}
