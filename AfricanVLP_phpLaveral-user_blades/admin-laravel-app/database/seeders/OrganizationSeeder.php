<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Organization;
use App\Models\Country;
use App\Models\City;
use App\Models\OrganizationCategory;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('data/organizations.json');
        $organizationsData = json_decode(file_get_contents($jsonPath), true);
        
        // Create lookup arrays for efficient ID resolution
        $cities = City::pluck('id', 'name')->toArray();
        $countries = Country::pluck('id', 'name')->toArray();
        $organizationCategories = OrganizationCategory::pluck('id', 'name')->toArray();
        
        foreach ($organizationsData as $orgData) {
            // Resolve city and country IDs using name-based lookups
            $cityId = isset($orgData['city_name']) ? ($cities[$orgData['city_name']] ?? null) : null;
            $countryId = isset($orgData['country_name']) ? ($countries[$orgData['country_name']] ?? null) : null;
            
            // Remove the name fields and add the resolved IDs
            unset($orgData['city_name'], $orgData['country_name']);
            $orgData['city_id'] = $cityId;
            $orgData['country_id'] = $countryId;
            
            // Set a default organization category if none exists
            if (empty($orgData['organization_category_id']) && !empty($organizationCategories)) {
                // You can set a default category or leave as null
                // $orgData['organization_category_id'] = $organizationCategories['Civil Society Organizations'] ?? null;
            }

            // Upsert by unique name to avoid duplicates
            Organization::updateOrCreate(
                ['name' => $orgData['name']],
                $orgData
            );
        }
    }
}