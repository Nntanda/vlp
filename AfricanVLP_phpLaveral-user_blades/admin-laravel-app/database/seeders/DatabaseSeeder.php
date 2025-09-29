<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            CountrySeeder::class,
            CitySeeder::class,
            NewsCategorySeeder::class,
            ResourceTypeSeeder::class,
            UserSeeder::class,
            SuperAdminSeeder::class,
            ContentTagsSeeder::class,
            OrganizationCategoriesSeeder::class,
            OrganizationSeeder::class,
            OrganizationUsersSeeder::class,
            ResourceSeeder::class,
            NewsSeeder::class,
            BlogCategoriesSeeder::class,
            BlogSeeder::class,
            OpportunityCategoriesSeeder::class,
            // OpportunitySeeder::class,
            VolunteeringCategoriesSeeder::class,
            EngagementAreasSeeder::class,
            PagesSeeder::class,
            // CakePHPDataSeeder::class, // Uncomment to seed CakePHP data
        ]);
    }
}
