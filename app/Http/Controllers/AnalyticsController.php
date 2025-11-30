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
     * Display location analytics with category filters
     */
    public function locations(Request $request)
    {
        // Get filter values
        $filterCity = $request->get('city', '');
        $filterYearLevel = $request->get('year_level', '');
        $filterCourse = $request->get('course', '');
        $filterScholarshipType = $request->get('scholarship_type', '');
        $filterStatus = $request->get('status', '');

        // Base query: all scholars
        $query = Scholar::query();

        // Apply filters
        if ($filterCity) {
            $query->where('city', $filterCity);
        }
        if ($filterYearLevel) {
            $query->where('year_level', $filterYearLevel);
        }
        if ($filterCourse) {
            $query->where('course', $filterCourse);
        }
        if ($filterScholarshipType) {
            $query->where('scholarship_type', $filterScholarshipType);
        }
        if ($filterStatus) {
            $query->where('status', $filterStatus);
        }

        $scholars = $query->get();
        
        // Get scholars with location data for mapping
        $scholarsWithLocation = $scholars->filter(function($scholar) {
            return $scholar->latitude !== null && $scholar->longitude !== null;
        });

        $scholarsByRegion = $this->geocodingService->getScholarsByRegionFromCollection($scholarsWithLocation);
        
        // Calculate statistics for charts based on FILTERED scholars
        $stats = $this->calculateStatistics($scholars);

        // Get filter options from ALL scholars (so dropdowns always show all options)
        $filterOptions = [
            'cities' => Scholar::whereNotNull('city')->distinct()->pluck('city')->sort()->values(),
            'year_levels' => Scholar::whereNotNull('year_level')->distinct()->pluck('year_level')->sort()->values(),
            'courses' => Scholar::whereNotNull('course')->distinct()->pluck('course')->sort()->values(),
            'scholarship_types' => Scholar::whereNotNull('scholarship_type')->distinct()->pluck('scholarship_type')->sort()->values(),
        ];

        // Current filters for view
        $currentFilters = [
            'city' => $filterCity,
            'year_level' => $filterYearLevel,
            'course' => $filterCourse,
            'scholarship_type' => $filterScholarshipType,
            'status' => $filterStatus,
        ];

        // Check if any filter is active
        $isFiltered = $filterCity || $filterYearLevel || $filterCourse || $filterScholarshipType || $filterStatus;

        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'scholars' => $scholarsWithLocation,
                'regions' => $scholarsByRegion,
                'total' => $scholars->count(),
                'withLocation' => $scholarsWithLocation->count(),
                'stats' => $stats
            ]);
        }

        return view('analytics.locations', compact(
            'scholarsByRegion', 
            'scholars', 
            'scholarsWithLocation', 
            'stats',
            'filterOptions',
            'currentFilters',
            'isFiltered'
        ));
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
     * Export scholars with filters (PDF or Excel)
     */
    public function exportLocation(Request $request)
    {
        $format = $request->get('format', 'pdf'); // pdf or excel
        $columns = $request->get('columns', ['name', 'email', 'phone', 'location']); // selected columns

        // Get filter values
        $filterCity = $request->get('city', '');
        $filterYearLevel = $request->get('year_level', '');
        $filterCourse = $request->get('course', '');
        $filterScholarshipType = $request->get('scholarship_type', '');
        $filterStatus = $request->get('status', '');

        // Build query
        $query = Scholar::query();

        // Apply filters
        if ($filterCity) {
            $query->where('city', $filterCity);
        }
        if ($filterYearLevel) {
            $query->where('year_level', $filterYearLevel);
        }
        if ($filterCourse) {
            $query->where('course', $filterCourse);
        }
        if ($filterScholarshipType) {
            $query->where('scholarship_type', $filterScholarshipType);
        }
        if ($filterStatus) {
            $query->where('status', $filterStatus);
        }

        $scholars = $query->get();

        // Build filter description for filename and title
        $filterParts = [];
        if ($filterCity) $filterParts[] = $filterCity;
        if ($filterYearLevel) $filterParts[] = "Year_{$filterYearLevel}";
        if ($filterCourse) $filterParts[] = str_replace(' ', '_', $filterCourse);
        if ($filterScholarshipType) $filterParts[] = str_replace(' ', '_', $filterScholarshipType);
        if ($filterStatus) $filterParts[] = ucfirst($filterStatus);
        $filterDescription = $filterParts ? implode('_', $filterParts) : 'all';

        if ($format === 'excel') {
            return $this->exportExcel($scholars, $columns, $filterDescription);
        }

        return $this->exportPDF($scholars, $columns, $filterDescription);
    }

    /**
     * Export to Excel (CSV for now, can upgrade to Laravel Excel later)
     */
    private function exportExcel($scholars, $columns, $filterDescription)
    {
        $filename = 'scholars_' . $filterDescription . '_' . date('Y-m-d') . '.csv';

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
    private function exportPDF($scholars, $columns, $filterDescription)
    {
        $filename = 'scholars_' . $filterDescription . '_' . date('Y-m-d') . '.pdf';

        $pdf = Pdf::loadView('analytics.exports.location-pdf', compact('scholars', 'columns', 'filterDescription'));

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
            'year_level' => $scholar->year_level ? "Year {$scholar->year_level}" : 'N/A',
            'course' => $scholar->course ?? 'N/A',
            default => 'N/A'
        };
    }
}
