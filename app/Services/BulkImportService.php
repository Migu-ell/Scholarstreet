<?php

namespace App\Services;

use App\Models\Scholar;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Exception;

class BulkImportService
{
    protected $geocodingService;

    public function __construct(GeocodingService $geocodingService)
    {
        $this->geocodingService = $geocodingService;
    }

    /**
     * Parse CSV/Excel file and return rows with validation
     * 
     * @param $file The uploaded file
     * @return array Array with 'success', 'data', 'errors', and 'preview'
     */
    public function parseFile($file)
    {
        try {
            $ext = $file->getClientOriginalExtension();
            
            if ($ext === 'csv') {
                $rows = $this->parseCSV($file);
            } elseif (in_array($ext, ['xls', 'xlsx'])) {
                $rows = $this->parseExcel($file);
            } else {
                return [
                    'success' => false,
                    'error' => 'Only CSV and Excel files are supported'
                ];
            }

            if (empty($rows)) {
                return [
                    'success' => false,
                    'error' => 'File is empty or has no valid data rows'
                ];
            }

            // Validate rows
            $validated = [];
            $errors = [];
            $rowNumber = 2; // Start from 2 since row 1 is header

            foreach ($rows as $row) {
                $validationResult = $this->validateRow($row, $rowNumber);
                
                if ($validationResult['valid']) {
                    $validated[] = $validationResult['data'];
                } else {
                    $errors[] = [
                        'row' => $rowNumber,
                        'errors' => $validationResult['errors']
                    ];
                }
                $rowNumber++;
            }

            return [
                'success' => true,
                'data' => $validated,
                'errors' => $errors,
                'total' => count($rows),
                'valid_count' => count($validated),
                'error_count' => count($errors)
            ];
        } catch (Exception $e) {
            Log::error('Bulk import parse error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Error parsing file: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Parse CSV file
     */
    private function parseCSV($file)
    {
        $rows = [];
        $handle = fopen($file->getRealPath(), 'r');
        
        if ($handle) {
            $header = null;
            
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                // Skip empty rows
                if (count($data) === 1 && $data[0] === null) {
                    continue;
                }

                // First row is header
                if ($header === null) {
                    $header = $this->normalizeHeader($data);
                    continue;
                }

                // Map data to header
                $row = [];
                foreach ($header as $index => $key) {
                    $row[$key] = isset($data[$index]) ? trim($data[$index]) : '';
                }
                $rows[] = $row;
            }
            fclose($handle);
        }
        
        return $rows;
    }

    /**
     * Parse Excel file using built-in PHP functionality
     */
    private function parseExcel($file)
    {
        // For Excel files, we'll use a simple approach that reads via temporary CSV conversion
        // Or we could use basic Excel reading via file_get_contents
        // For now, return empty and suggest CSV
        return [];
    }

    /**
     * Normalize CSV header names to database column names
     */
    private function normalizeHeader($header)
    {
        $mapping = [
            'student_id' => 'student_id',
            'student id' => 'student_id',
            'first_name' => 'first_name',
            'first name' => 'first_name',
            'last_name' => 'last_name',
            'last name' => 'last_name',
            'middle_name' => 'middle_name',
            'middle name' => 'middle_name',
            'email' => 'email',
            'contact_number' => 'contact_number',
            'contact number' => 'contact_number',
            'phone' => 'contact_number',
            'address' => 'address',
            'course' => 'course',
            'year_level' => 'year_level',
            'year level' => 'year_level',
            'scholarship_type' => 'scholarship_type',
            'scholarship type' => 'scholarship_type',
            'scholarship_amount' => 'scholarship_amount',
            'scholarship amount' => 'scholarship_amount',
            'start_date' => 'start_date',
            'start date' => 'start_date',
            'notes' => 'notes'
        ];

        $normalized = [];
        foreach ($header as $col) {
            $key = strtolower(trim($col));
            $normalized[] = $mapping[$key] ?? null;
        }
        return $normalized;
    }

    /**
     * Validate a single row
     */
    private function validateRow($row, $rowNumber)
    {
        // Filter out null keys
        $row = array_filter($row, function($key) { return $key !== null; }, ARRAY_FILTER_USE_KEY);

        $rules = [
            'student_id' => 'required|string|max:255|regex:/^\\d{2}-\\d{5}$/',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20',
            'address' => 'nullable|string',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:5',
            'scholarship_type' => 'required|string|max:255',
            'scholarship_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date_format:Y-m-d',
            'notes' => 'nullable|string'
        ];

        $validator = Validator::make($row, $rules);

        if ($validator->fails()) {
            return [
                'valid' => false,
                'errors' => $validator->errors()->all()
            ];
        }

        // Check for duplicate student_id
        if (Scholar::where('student_id', $row['student_id'])->exists()) {
            return [
                'valid' => false,
                'errors' => ["Student ID '{$row['student_id']}' already exists"]
            ];
        }

        // Normalize year_level to integer
        $row['year_level'] = (int)$row['year_level'];

        // Normalize scholarship_amount to float
        $row['scholarship_amount'] = (float)$row['scholarship_amount'];

        return [
            'valid' => true,
            'data' => $row
        ];
    }

    /**
     * Import validated scholars to database
     */
    public function importScholars($scholars)
    {
        $imported = [];
        $failed = [];

        foreach ($scholars as $index => $scholarData) {
            try {
                // Geocode address if provided
                if (!empty($scholarData['address'])) {
                    $locationData = $this->geocodingService->geocodeAddress($scholarData['address']);
                    
                    if ($locationData['success']) {
                        $scholarData['latitude'] = $locationData['latitude'];
                        $scholarData['longitude'] = $locationData['longitude'];
                        $scholarData['region'] = $locationData['address_components']['region'] ?? null;
                        $scholarData['city'] = $locationData['address_components']['city'] ?? null;
                        $scholarData['province'] = $locationData['address_components']['province'] ?? null;
                    }
                }

                // Set default status
                $scholarData['status'] = 'active';

                // Create scholar
                $scholar = Scholar::create($scholarData);

                // Auto-create User account for the scholar (email as username, student_id as password)
                $existingUser = User::where('email', $scholarData['email'])->first();
                if (!$existingUser) {
                    User::create([
                        'name' => $scholarData['email'], // Username is email
                        'email' => $scholarData['email'],
                        'password' => Hash::make($scholarData['student_id']), // Default password is student_id (e.g., 23-30094)
                        'user_type' => 'student',
                    ]);
                    Log::info('Auto-created user account for scholar', ['email' => $scholarData['email'], 'student_id' => $scholarData['student_id']]);
                }

                $imported[] = $scholar->id;
            } catch (Exception $e) {
                Log::error("Failed to import scholar at index $index: " . $e->getMessage());
                $failed[] = [
                    'index' => $index,
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'imported_count' => count($imported),
            'failed_count' => count($failed),
            'imported_ids' => $imported,
            'failed' => $failed
        ];
    }

    /**
     * Generate sample CSV template
     */
    public function generateTemplate()
    {
        $headers = [
            'Student ID',
            'First Name',
            'Last Name',
            'Middle Name',
            'Email',
            'Contact Number',
            'Address',
            'Course',
            'Year Level',
            'Scholarship Type',
            'Scholarship Amount',
            'Start Date',
            'Notes'
        ];

        $sample = [
            [
                '21-00001',
                'Juan',
                'Dela Cruz',
                'Santos',
                'juan.delacruz@g.batstate-u.edu.ph',
                '09171234567',
                '123 Main St, Barangay A, Batangas City, Batangas',
                'BS Computer Science',
                '3',
                '120th Anniversary Financial Assistance Program',
                '15000.00',
                '2024-01-15',
                'Honor student'
            ],
            [
                '21-00002',
                'Maria',
                'Garcia',
                'Lopez',
                'maria.garcia@g.batstate-u.edu.ph',
                '09181234567',
                '456 Oak Ave, Barangay B, Batangas City, Batangas',
                'BS Information Technology',
                '2',
                'CHED Tulong Dunong Program',
                '12000.00',
                '2024-02-01',
                ''
            ]
        ];

        $csv = implode(',', $headers) . "\n";
        foreach ($sample as $row) {
            $csv .= implode(',', array_map(function($cell) {
                return '"' . str_replace('"', '""', $cell) . '"';
            }, $row)) . "\n";
        }

        return $csv;
    }
}
