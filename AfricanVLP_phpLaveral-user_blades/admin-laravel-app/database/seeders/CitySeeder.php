<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Country;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/cities.json');
        $citiesData = json_decode(file_get_contents($jsonPath), true);
        
        // Get country IDs mapped by ISO code
        $countries = Country::pluck('id', 'iso_code')->toArray();
        
        foreach ($citiesData as $cityData) {
            $countryId = $countries[$cityData['country_iso']] ?? null;
            
            if ($countryId) {
                City::create([
                    'country_id' => $countryId,
                    'name' => $cityData['name'],
                    'state_province' => $cityData['state_province'],
                    'latitude' => $cityData['latitude'],
                    'longitude' => $cityData['longitude'],
                    'population' => $cityData['population'],
                    'timezone' => $cityData['timezone'],
                    'status' => $cityData['status'],
                    'settings' => $cityData['settings']
                ]);
            }
        }
    }
}