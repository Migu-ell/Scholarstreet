<?php

namespace App\Console\Commands;

use App\Models\Scholar;
use App\Services\GeocodingService;
use Illuminate\Console\Command;

class RetryGeocoding extends Command
{
    protected $signature = 'scholars:geocode {--all : Retry all scholars, not just those without location}';
    protected $description = 'Retry geocoding for scholars without location data';

    public function handle(GeocodingService $geocodingService)
    {
        $query = Scholar::query();
        
        if (!$this->option('all')) {
            $query->whereNull('latitude')->whereNull('longitude');
        }
        
        $scholars = $query->whereNotNull('address')->where('address', '!=', '')->get();
        
        if ($scholars->isEmpty()) {
            $this->info('No scholars need geocoding.');
            return 0;
        }
        
        $this->info("Found {$scholars->count()} scholars to geocode...");
        $bar = $this->output->createProgressBar($scholars->count());
        $bar->start();
        
        $success = 0;
        $failed = 0;
        
        foreach ($scholars as $scholar) {
            $address = $scholar->address;
            
            // Try full address first
            $result = $geocodingService->geocodeAddress($address);
            
            // If failed, try to extract city/province and geocode that
            if (!$result['success']) {
                // Try extracting just the city/province part (last parts of address)
                $parts = array_map('trim', explode(',', $address));
                if (count($parts) >= 2) {
                    // Try last 2 parts (e.g., "Batangas City, Batangas")
                    $simpleAddress = implode(', ', array_slice($parts, -2));
                    $result = $geocodingService->geocodeAddress($simpleAddress);
                }
                
                // If still failed, try just the last part
                if (!$result['success'] && count($parts) >= 1) {
                    $simpleAddress = end($parts);
                    $result = $geocodingService->geocodeAddress($simpleAddress);
                }
            }
            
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
                $this->newLine();
                $this->warn("  Failed: {$scholar->full_name} - {$address}");
            }
            
            $bar->advance();
            
            // Rate limit: OpenStreetMap requires max 1 request per second
            usleep(1100000); // 1.1 seconds
        }
        
        $bar->finish();
        $this->newLine(2);
        
        $this->info("Geocoding complete!");
        $this->info("  ✓ Success: {$success}");
        if ($failed > 0) {
            $this->warn("  ✗ Failed: {$failed}");
        }
        
        return 0;
    }
}
