<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Models\User;
use App\Services\GeocodingService;
use App\Services\BulkImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class ScholarController extends Controller
{
    protected $geocodingService;

    public function __construct(GeocodingService $geocodingService)
    {
        $this->geocodingService = $geocodingService;
    }

    public function index(Request $request)
    {
        $query = Scholar::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by scholarship type
        if ($request->filled('scholarship_type')) {
            $query->where('scholarship_type', $request->scholarship_type);
        }

        // Filter by year level
        if ($request->filled('year_level')) {
            $query->where('year_level', $request->year_level);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        // Validate sort parameters to prevent SQL injection
        $allowedSortFields = ['created_at', 'full_name', 'student_id', 'scholarship_amount', 'start_date', 'status'];
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }

        // Handle full_name sorting in a DB-agnostic way: sort by last_name then first_name
        if ($sortBy === 'full_name') {
            $query->orderBy('last_name', $sortDir)->orderBy('first_name', $sortDir);
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        // Show 10 per page, preserve query string for pagination links
        $scholars = $query->paginate(10)->appends($request->query());

        // Get scholarship types from config
        $scholarshipTypes = config('scholarships.types');

        return view('scholars.index', compact('scholars', 'scholarshipTypes', 'sortBy', 'sortDir'));
    }

    public function create()
    {
        $scholarshipTypes = config('scholarships.types');
        return view('scholars.create', compact('scholarshipTypes'));
    }

    public function store(Request $request)
    {
        $scholarshipTypes = config('scholarships.types');

        $request->validate([
            'student_id' => 'required|unique:scholars|regex:/^\d{2}-\d{5}$/',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20',
            'address' => 'nullable|string',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type' => 'required|string|in:' . implode(',', $scholarshipTypes),
            'scholarship_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'notes' => 'nullable|string'
        ], [
            'student_id.regex' => 'Student ID must be in format XX-XXXXX (e.g., 23-30094)'
        ]);

        $data = $request->all();

        if (!empty($data['address'])) {
    $locationData = $this->geocodingService->geocodeAddress($data['address']);
    Log::info('Geocoding result:', $locationData); // 👈 add this

    if ($locationData['success']) {
        $data['latitude'] = $locationData['latitude'];
        $data['longitude'] = $locationData['longitude'];
        $data['region'] = $locationData['address_components']['region'];
        $data['city'] = $locationData['address_components']['city'];
        $data['province'] = $locationData['address_components']['province'];
    }
}


        // Geocode the address if provided
        if (!empty($data['address'])) {
            $locationData = $this->geocodingService->geocodeAddress($data['address']);

            if ($locationData['success']) {
                $data['latitude'] = $locationData['latitude'];
                $data['longitude'] = $locationData['longitude'];
                $data['region'] = $locationData['address_components']['region'];
                $data['city'] = $locationData['address_components']['city'];
                $data['province'] = $locationData['address_components']['province'];
            }
        }

    $scholar = Scholar::create($data);

        // Auto-create User account for the scholar (email as username, student_id as password)
        $existingUser = User::where('email', $data['email'])->first();
        if (!$existingUser) {
            User::create([
                'name' => $data['email'], // Username is email
                'email' => $data['email'],
                'password' => Hash::make($data['student_id']), // Default password is student_id (e.g., 23-30094)
                'user_type' => 'student',
            ]);
            Log::info('Auto-created user account for scholar', ['email' => $data['email'], 'student_id' => $data['student_id']]);
        }

        return redirect()->route('scholars.index')->with('success', 'Scholar added successfully! Location data has been automatically geocoded. A student account has been created with email as username and SR-code as default password.');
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
        $scholarshipTypes = config('scholarships.types');
        return view('scholars.edit', compact('scholar','scholarshipTypes'));
    }

    public function update(Request $request, Scholar $scholar)
    {
        $scholarshipTypes = config('scholarships.types');

        $request->validate([
            'student_id' => 'required|unique:scholars,student_id,' . $scholar->id . '|regex:/^\d{2}-\d{5}$/',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20',
            'address' => 'nullable|string',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type' => 'required|string|in:' . implode(',', $scholarshipTypes),
            'scholarship_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'status' => 'required|in:active,graduated,suspended,inactive',
            'notes' => 'nullable|string'
        ], [
            'student_id.regex' => 'Student ID must be in format XX-XXXXX (e.g., 23-30094)'
        ]);

        $data = $request->all();

        // Geocode the address if it has changed
        if (!empty($data['address']) && $data['address'] !== $scholar->address) {
            $locationData = $this->geocodingService->geocodeAddress($data['address']);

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

    /**
     * Show bulk import form
     */
    public function showImport()
    {
        return view('scholars.import');
    }

    /**
     * Preview bulk import data before confirming
     */
    public function previewImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xls,xlsx|max:5120'
        ]);

        $bulkImport = new BulkImportService($this->geocodingService);
        $parseResult = $bulkImport->parseFile($request->file('file'));

        if (!$parseResult['success']) {
            return redirect()->route('scholars.import')
                ->with('error', $parseResult['error']);
        }

        // Store parsed data in session
        session(['bulk_import_data' => $parseResult['data']]);
        session(['bulk_import_errors' => $parseResult['errors']]);

        return view('scholars.import-preview', [
            'data' => $parseResult['data'],
            'importErrors' => $parseResult['errors'],
            'total' => $parseResult['total'],
            'valid_count' => $parseResult['valid_count'],
            'error_count' => $parseResult['error_count']
        ]);
    }

    /**
     * Confirm and execute bulk import
     */
    public function confirmImport(Request $request)
    {
        $importData = session('bulk_import_data');

        if (empty($importData)) {
            return redirect()->route('scholars.import')
                ->with('error', 'No import data found. Please upload a file again.');
        }

        $bulkImport = new BulkImportService($this->geocodingService);
        $result = $bulkImport->importScholars($importData);

        // Clear session data
        session()->forget(['bulk_import_data', 'bulk_import_errors']);

        return redirect()->route('scholars.index')
            ->with('success', "Successfully imported {$result['imported_count']} scholars!" . 
                   ($result['failed_count'] > 0 ? " {$result['failed_count']} records failed to import." : ''));
    }

    /**
     * Download template CSV
     */
    public function downloadTemplate()
    {
        $bulkImport = new BulkImportService($this->geocodingService);
        $csv = $bulkImport->generateTemplate();

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="scholars_template.csv"',
        ]);
    }

    /**
     * Bulk graduate scholars
     */
    public function bulkGraduate(Request $request)
    {
        $request->validate([
            'scholar_ids' => 'required|string',
        ]);

        $ids = explode(',', $request->scholar_ids);
        $ids = array_map('intval', array_filter($ids));

        if (empty($ids)) {
            return redirect()->route('scholars.index')->with('error', 'No scholars selected.');
        }

        $count = Scholar::whereIn('id', $ids)->where('status', '!=', 'graduated')->update(['status' => 'graduated']);

        return redirect()->route('scholars.index')->with('success', "Successfully marked {$count} scholar(s) as graduated!");
    }

    /**
     * Bulk delete scholars
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'scholar_ids' => 'required|string',
        ]);

        $ids = explode(',', $request->scholar_ids);
        $ids = array_map('intval', array_filter($ids));

        if (empty($ids)) {
            return redirect()->route('scholars.index')->with('error', 'No scholars selected.');
        }

        // Delete each scholar individually to trigger model events (for activity logging)
        $scholars = Scholar::whereIn('id', $ids)->get();
        $count = 0;
        foreach ($scholars as $scholar) {
            $scholar->delete();
            $count++;
        }

        return redirect()->route('scholars.index')->with('success', "Successfully deleted {$count} scholar(s)!");
    }

    /**
     * Retry geocoding for a single scholar
     */
    public function retryGeocoding(Scholar $scholar)
    {
        if (empty($scholar->address)) {
            return redirect()->route('scholars.show', $scholar)->with('error', 'No address provided for this scholar.');
        }

        $result = $this->tryGeocodeAddress($scholar->address);

        if ($result['success']) {
            $scholar->update([
                'latitude' => $result['latitude'],
                'longitude' => $result['longitude'],
                'city' => $result['address_components']['city'] ?? null,
                'province' => $result['address_components']['province'] ?? null,
                'region' => $result['address_components']['region'] ?? null,
            ]);

            return redirect()->route('scholars.show', $scholar)->with('success', 'Location data updated successfully!');
        }

        return redirect()->route('scholars.show', $scholar)->with('error', 'Could not geocode address. Try updating the address to be more specific (e.g., include city and province).');
    }

    /**
     * Retry geocoding for all scholars without location
     */
    public function bulkRetryGeocoding()
    {
        $scholars = Scholar::whereNull('latitude')
            ->whereNull('longitude')
            ->whereNotNull('address')
            ->where('address', '!=', '')
            ->get();

        if ($scholars->isEmpty()) {
            return redirect()->route('scholars.index')->with('info', 'All scholars already have location data.');
        }

        $success = 0;
        $failed = 0;

        foreach ($scholars as $scholar) {
            $result = $this->tryGeocodeAddress($scholar->address);

            if ($result['success']) {
                $scholar->update([
                    'latitude' => $result['latitude'],
                    'longitude' => $result['longitude'],
                    'city' => $result['address_components']['city'] ?? null,
                    'province' => $result['address_components']['province'] ?? null,
                    'region' => $result['address_components']['region'] ?? null,
                ]);
                $success++;
            } else {
                $failed++;
            }

            // Rate limit: OpenStreetMap requires max 1 request per second
            usleep(1100000);
        }

        $message = "Geocoding complete! {$success} updated successfully.";
        if ($failed > 0) {
            $message .= " {$failed} failed (addresses may need to be more specific).";
        }

        return redirect()->route('scholars.index')->with('success', $message);
    }

    /**
     * Helper: Try geocoding with fallback to simpler address
     */
    private function tryGeocodeAddress($address)
    {
        // Try full address first
        $result = $this->geocodingService->geocodeAddress($address);

        if ($result['success']) {
            return $result;
        }

        // Try extracting just the city/province part (last parts of address)
        $parts = array_map('trim', explode(',', $address));
        
        if (count($parts) >= 2) {
            // Try last 2 parts (e.g., "Batangas City, Batangas")
            $simpleAddress = implode(', ', array_slice($parts, -2));
            $result = $this->geocodingService->geocodeAddress($simpleAddress);
            
            if ($result['success']) {
                return $result;
            }
        }

        // If still failed, try just the last part
        if (count($parts) >= 1) {
            $simpleAddress = end($parts);
            $result = $this->geocodingService->geocodeAddress($simpleAddress);
        }

        return $result;
    }
}
