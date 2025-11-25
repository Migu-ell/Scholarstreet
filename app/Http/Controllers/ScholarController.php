<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Services\GeocodingService;
use App\Services\BulkImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
        if ($request->has('search') && !empty($request->search)) {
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

        // Filter by year level
        if ($request->has('year_level') && $request->year_level !== '') {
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
            'student_id' => 'required|unique:scholars',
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
        $scholarshipTypes = config('scholarships.types');
        return view('scholars.edit', compact('scholar','scholarshipTypes'));
    }

    public function update(Request $request, Scholar $scholar)
    {
        $scholarshipTypes = config('scholarships.types');

        $request->validate([
            'student_id' => 'required|unique:scholars,student_id,' . $scholar->id,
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
            'errors' => $parseResult['errors'],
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

        $count = Scholar::whereIn('id', $ids)->delete();

        return redirect()->route('scholars.index')->with('success', "Successfully deleted {$count} scholar(s)!");
    }
}
