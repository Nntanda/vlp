<?php

/**
 * Example of how to use the cleaned organizations.json in a Laravel Seeder
 * 
 * This demonstrates the lookup approach for city_name and country_name fields
 * that were cleaned up from the original city_id and country_id structure
 */

// In your OrganizationSeeder class:

class OrganizationSeeder extends Seeder
{
    public function run()
    {
        // Load the organizations data
        $organizationsData = json_decode(
            file_get_contents(database_path('data/organizations.json')), 
            true
        );

        // Create lookup arrays for efficient city/country ID resolution
        $cities = City::pluck('id', 'name')->toArray();
        $countries = Country::pluck('id', 'name')->toArray();

        foreach ($organizationsData as $orgData) {
            // Resolve city_id from city_name
            $cityId = null;
            if (!empty($orgData['city_name'])) {
                $cityId = $cities[$orgData['city_name']] ?? null;
            }

            // Resolve country_id from country_name  
            $countryId = null;
            if (!empty($orgData['country_name'])) {
                $countryId = $countries[$orgData['country_name']] ?? null;
            }

            // Create the organization record
            Organization::create([
                'name' => $orgData['name'],
                'description' => $orgData['description'],
                'email' => $orgData['email'],
                'phone_number' => $orgData['phone_number'],
                'website' => $orgData['website'],
                'address' => $orgData['address'],
                'city_id' => $cityId,
                'country_id' => $countryId,
                'organization_category_id' => $orgData['organization_category_id'],
                'institution_type_id' => $orgData['institution_type_id'],
                'logo' => $orgData['logo'],
                'status' => $orgData['status'] === 'active' ? 1 : 0,
                'is_verified' => $orgData['is_verified'] ?? false,
                'is_featured' => $orgData['is_featured'] ?? false,
                'facebook_url' => $orgData['facebook_url'],
                'twitter_url' => $orgData['twitter_url'],
                'linkedin_url' => $orgData['linkedin_url'],
                'instagram_url' => $orgData['instagram_url'],
                'latitude' => $orgData['latitude'],
                'longitude' => $orgData['longitude'],
                'established_year' => $orgData['established_year'],
                'employee_count' => $orgData['employee_count'],
                'volunteers_engaged' => $orgData['volunteers_engaged'],
                'volunteers_male' => $orgData['volunteers_male'],
                'volunteers_female' => $orgData['volunteers_female'],
                'people_served_per_year' => $orgData['people_served_per_year'],
                'average_volunteer_hours' => $orgData['average_volunteer_hours'],
                'proof_of_existence' => $orgData['proof_of_existence'],
                // Add any other fields as needed
            ]);
        }

        $this->command->info('Organizations seeded successfully!');
    }
}

/*
 * Key Benefits of the Cleaned Structure:
 * 
 * 1. ✅ No more broken ID references - city_name and country_name are human-readable
 * 2. ✅ Easy to debug - you can see exactly which city/country is intended  
 * 3. ✅ Flexible lookup - if a city/country doesn't exist, it gracefully handles nulls
 * 4. ✅ Future-proof - new cities/countries can be added without breaking existing data
 * 5. ✅ Maintainable - clear what each organization is referencing
 * 
 * Statistics from the cleanup:
 * - Total organizations: 220
 * - Organizations with city_name: 75 (34.1%)
 * - Organizations with country_name: 122 (55.5%) 
 * - Organizations with both: 59 (26.8%)
 * 
 * Note: Some organizations (145 cities, 98 countries) have null values where
 * the original address didn't contain recognizable city/country names.
 * This is expected and much better than broken ID references.
 */