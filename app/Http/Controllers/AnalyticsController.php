<?php

namespace App\Http\Controllers;

use App\Models\Scholar;
use App\Services\GeocodingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyticsController extends Controller
{
    protected $geocodingService;

    public function __construct(GeocodingService $geocodingService)
    {
        $this->geocodingService = $geocodingService;
    }

    /**
     * Display location analytics with optional search
     */
    public function locations(Request $request)
    {
        $searchTerm = $request->get('search', '');

        // Base query: all scholars (location data is optional)
        $query = Scholar::query();

        // Apply search filter
        if ($searchTerm) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('city', 'like', "%{$searchTerm}%")
                  ->orWhere('province', 'like', "%{$searchTerm}%")
                  ->orWhere('address', 'like', "%{$searchTerm}%")
                  ->orWhere('first_name', 'like', "%{$searchTerm}%")
                  ->orWhere('last_name', 'like', "%{$searchTerm}%");
            });
        }

        $scholars = $query->get();
        
        // Get scholars with location data for mapping
        $scholarsWithLocation = $scholars->filter(function($scholar) {
            return $scholar->latitude !== null && $scholar->longitude !== null;
        });

        $scholarsByRegion = $this->geocodingService->getScholarsByRegionFromCollection($scholarsWithLocation);
        
        // Calculate statistics for charts
        $stats = $this->calculateStatistics($scholars);

        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'scholars' => $scholarsWithLocation,
                'regions' => $scholarsByRegion,
                'total' => $scholarsWithLocation->count(),
                'stats' => $stats
            ]);
        }

        return view('analytics.locations', compact('scholarsByRegion', 'scholars', 'scholarsWithLocation', 'searchTerm', 'stats'));
    }

    /**
     * Calculate statistics for charts
     */
    private function calculateStatistics($scholars)
    {
        $stats = [
            'total' => $scholars->count(),
            'active' => $scholars->where('status', 'active')->count(),
            'graduated' => $scholars->where('status', 'graduated')->count(),
            'by_course' => $scholars->groupBy('course')->mapWithKeys(function($group, $course) {
                return [$course => $group->count()];
            })->toArray(),
            'by_scholarship' => $scholars->groupBy('scholarship_type')->mapWithKeys(function($group, $type) {
                return [$type => $group->count()];
            })->toArray(),
            'by_city' => $scholars->filter(function($scholar) {
                    return !empty($scholar->city);
                })
                ->groupBy('city')
                ->mapWithKeys(function($group, $city) {
                    return [$city => $group->count()];
                })->toArray(),
            'total_amount' => $scholars->sum('scholarship_amount'),
            'average_amount' => $scholars->count() > 0 ? $scholars->average('scholarship_amount') : 0
        ];

        return $stats;
    }

    /**
     * Export scholars by location (PDF or Excel)
     */
    public function exportLocation(Request $request)
    {
        $format = $request->get('format', 'pdf'); // pdf or excel
        $searchTerm = $request->get('search', '');
        $columns = $request->get('columns', ['name', 'email', 'phone', 'location']); // selected columns

        // Query scholars with location
        $query = Scholar::whereNotNull('latitude')->whereNotNull('longitude');

        if ($searchTerm) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('city', 'like', "%{$searchTerm}%")
                  ->orWhere('province', 'like', "%{$searchTerm}%")
                  ->orWhere('address', 'like', "%{$searchTerm}%");
            });
        }

        $scholars = $query->get();

        if ($format === 'excel') {
            return $this->exportExcel($scholars, $columns, $searchTerm);
        }

        return $this->exportPDF($scholars, $columns, $searchTerm);
    }

    /**
     * Export to Excel (CSV for now, can upgrade to Laravel Excel later)
     */
    private function exportExcel($scholars, $columns, $searchTerm)
    {
        $filename = 'scholars_location_' . ($searchTerm ?: 'all') . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($scholars, $columns) {
            $file = fopen('php://output', 'w');

            // Header row
            $headerRow = [];
            foreach ($columns as $col) {
                $headerRow[] = ucfirst(str_replace('_', ' ', $col));
            }
            fputcsv($file, $headerRow);

            // Data rows
            foreach ($scholars as $scholar) {
                $row = [];
                foreach ($columns as $col) {
                    $row[] = $this->getColumnValue($scholar, $col);
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export to PDF (generates actual PDF file using DomPDF)
     */
    private function exportPDF($scholars, $columns, $searchTerm)
    {
        $filename = 'scholars_location_' . ($searchTerm ?: 'all') . '_' . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('analytics.exports.location-pdf', compact('scholars', 'columns', 'searchTerm'));

        // Set paper size and orientation
        $pdf->setPaper('a4', 'landscape');

        // Download the PDF file
        return $pdf->download($filename);
    }

    /**
     * Helper to get column value from scholar model
     */
    private function getColumnValue($scholar, $column)
    {
        return match($column) {
            'name' => $scholar->full_name,
            'email' => $scholar->email,
            'phone' => $scholar->contact_number ?? 'N/A',
            'student_id' => $scholar->student_id,
            'location' => trim("{$scholar->address}, {$scholar->city}, {$scholar->province}"),
            'city' => $scholar->city ?? 'N/A',
            'province' => $scholar->province ?? 'N/A',
            'scholarship_type' => $scholar->scholarship_type ?? 'N/A',
            'scholarship_amount' => '₱' . number_format($scholar->scholarship_amount, 2),
            'status' => ucfirst($scholar->status),
            'coordinates' => "{$scholar->latitude}, {$scholar->longitude}",
            default => 'N/A'
        };
    }
}
