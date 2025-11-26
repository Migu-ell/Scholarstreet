<?php

namespace App\Console\Commands;

use App\Models\Scholar;
use App\Services\GeocodingService;
use Illuminate\Console\Command;

class RegeocodeMissingCities extends Command
{
    protected $signature = 'scholars:regeocode-cities';
    protected $description = 'Re-geocode scholars with missing city data';

    public function handle(GeocodingService $geocoder)
    {
        $scholars = Scholar::where('city', '')->orWhereNull('city')->get();
        
        $this->info("Found {$scholars->count()} scholars with missing city data");
        
        foreach ($scholars as $scholar) {
            $this->info("Geocoding: {$scholar->address}");
            
            // Add delay to respect rate limits
            sleep(1);
            
            $result = $geocoder->geocodeAddress($scholar->address);
            
            if ($result['success']) {
                $scholar->city = $result['address_components']['city'];
                $scholar->province = $result['address_components']['province'];
                $scholar->region = $result['address_components']['region'];
                $scholar->save();
                
                $this->info("  -> City: {$scholar->city}, Province: {$scholar->province}");
            } else {
                $this->warn("  -> Failed to geocode");
            }
        }
        
        $this->info('Done!');
        return 0;
    }
}
