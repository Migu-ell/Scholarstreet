<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeocodingService
{
    private $baseUrl = 'https://nominatim.openstreetmap.org/search';
    
    /**
     * Geocode an address to get latitude and longitude
     * Using OpenStreetMap Nominatim API (free, no API key required)
     * 
     * @param string $address
     * @return array|null
     */
    public function geocodeAddress($address)
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'ScholarStreet/1.0 (scholarship management system)',
            ])->get($this->baseUrl, [
                'q' => $address . ', Philippines', // Add Philippines for better results
                'format' => 'json',
                'limit' => 1,
                'countrycodes' => 'ph', // Limit to Philippines
                'addressdetails' => 1
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (!empty($data)) {
                    $location = $data[0];
                    
                    return [
                        'success' => true,
                        'latitude' => floatval($location['lat']),
                        'longitude' => floatval($location['lon']),
                        'display_name' => $location['display_name'],
                        'address_components' => [
                            'city' => $location['address']['city'] 
                                ?? $location['address']['municipality'] 
                                ?? $location['address']['town'] 
                                ?? $location['address']['village'] 
                                ?? $location['address']['county']
                                ?? '',
                            'province' => $location['address']['state'] ?? $location['address']['province'] ?? '',
                            'region' => $location['address']['region'] ?? '',
                            'country' => $location['address']['country'] ?? 'Philippines'
                        ],
                        'raw_response' => $location
                    ];
                }
            }

            return [
                'success' => false,
                'error' => 'No location found for this address',
                'latitude' => null,
                'longitude' => null
            ];

        } catch (\Exception $e) {
            Log::error('Geocoding API Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Geocoding service temporarily unavailable',
                'latitude' => null,
                'longitude' => null
            ];
        }
    }

    /**
     * Calculate distance between two coordinates (in kilometers)
     * Using Haversine formula
     * 
     * @param float $lat1
     * @param float $lon1
     * @param float $lat2
     * @param float $lon2
     * @return float
     */
    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }

    /**
     * Get scholars grouped by region for statistical analysis
     * 
     * @return array
     */
    public function getScholarsByRegion()
    {
        try {
            $scholars = \App\Models\Scholar::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            $regions = [];
            
            foreach ($scholars as $scholar) {
                $region = $scholar->region ?? 'Unknown Region';
                
                if (!isset($regions[$region])) {
                    $regions[$region] = [
                        'count' => 0,
                        'scholars' => [],
                        'total_scholarship_amount' => 0
                    ];
                }
                
                $regions[$region]['count']++;
                $regions[$region]['scholars'][] = [
                    'name' => $scholar->first_name . ' ' . $scholar->last_name,
                    'student_id' => $scholar->student_id,
                    'amount' => $scholar->scholarship_amount
                ];
                $regions[$region]['total_scholarship_amount'] += $scholar->scholarship_amount;
            }
            
            return $regions;
            
        } catch (\Exception $e) {
            Log::error('Region analysis error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get scholars grouped by region from a collection
     * 
     * @param \Illuminate\Database\Eloquent\Collection $scholars
     * @return array
     */
    public function getScholarsByRegionFromCollection($scholars)
    {
        $regions = [];
        
        foreach ($scholars as $scholar) {
            $region = $scholar->region ?? 'Unknown Region';
            
            if (!isset($regions[$region])) {
                $regions[$region] = [
                    'count' => 0,
                    'scholars' => [],
                    'total_scholarship_amount' => 0
                ];
            }
            
            $regions[$region]['count']++;
            $regions[$region]['scholars'][] = [
                'name' => $scholar->first_name . ' ' . $scholar->last_name,
                'student_id' => $scholar->student_id,
                'amount' => $scholar->scholarship_amount
            ];
            $regions[$region]['total_scholarship_amount'] += $scholar->scholarship_amount;
        }
        
        return $regions;
    }

    /**
     * Find scholars within a certain radius of a location
     * 
     * @param float $centerLat
     * @param float $centerLon
     * @param float $radiusKm
     * @return array
     */
    public function findScholarsNearLocation($centerLat, $centerLon, $radiusKm = 50)
    {
        try {
            $scholars = \App\Models\Scholar::whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();

            $nearbyScholars = [];
            
            foreach ($scholars as $scholar) {
                $distance = $this->calculateDistance(
                    $centerLat, 
                    $centerLon, 
                    $scholar->latitude, 
                    $scholar->longitude
                );
                
                if ($distance <= $radiusKm) {
                    $nearbyScholars[] = [
                        'scholar' => $scholar,
                        'distance_km' => round($distance, 2)
                    ];
                }
            }
            
            // Sort by distance
            usort($nearbyScholars, function($a, $b) {
                return $a['distance_km'] <=> $b['distance_km'];
            });
            
            return $nearbyScholars;
            
        } catch (\Exception $e) {
            Log::error('Nearby scholars search error: ' . $e->getMessage());
            return [];
        }
    }
}