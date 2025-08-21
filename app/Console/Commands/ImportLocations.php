<?php

namespace App\Console\Commands;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Console\Command;
use App\Models\country;
use App\Models\region;
use App\Models\city;

class ImportLocations extends Command
{
    protected $signature = 'import:locations';
    protected $description = 'Import countries, regions, and cities from CSV';

    public function handle()
    {
        $path = storage_path('app/locations.xlsx');
    $rows = Excel::toArray([], $path)[0]; // Get first sheet

    // Skip header row (assume first row is header)
    foreach (array_slice($rows, 1) as $row) {
        // Adjust indexes based on your columns
        $cityName = $row[0];
        $countryName = $row[1];
        $regionName = $row[2];


        $country = country::firstOrCreate(['name' => $countryName]);
        $region = region::firstOrCreate([
            'name' => $regionName,
            'country_id' => $country->id,
        ]);
        city::firstOrCreate([
            'name' => $cityName,
            'region_id' => $region->id,
        ]);
    }

    $this->info('Locations imported!');
    }
}
