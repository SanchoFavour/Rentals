<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'United States'],
            ['name' => 'Canada'],
            ['name' => 'United Kingdom'],
            ['name' => 'France'],
            ['name' => 'Germany'],
            ['name' => 'Italy'],
            ['name' => 'Spain'],
            ['name' => 'Netherlands'],
            ['name' => 'Switzerland'],
            ['name' => 'Australia'],
            ['name' => 'Japan'],
            ['name' => 'South Korea'],
            ['name' => 'Singapore'],
            ['name' => 'Brazil'],
            ['name' => 'Mexico'],
            ['name' => 'Nigeria'],
            ['name' => 'South Africa'],
            ['name' => 'Kenya'],
            ['name' => 'Ghana'],
            ['name' => 'Cameroon'],
        ];

        foreach ($countries as $country) {
            DB::table('countries')->insert([
                'name' => $country['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
