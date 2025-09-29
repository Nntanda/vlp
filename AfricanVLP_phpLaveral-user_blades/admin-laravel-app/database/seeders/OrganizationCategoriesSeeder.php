<?php

namespace Database\Seeders;

use App\Models\OrganizationCategory;
use Illuminate\Database\Seeder;

class OrganizationCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Non-governmental (Civil Society, Grassroot)',
                'description' => '',
                'is_active' => true,
            ],
            [
                'name' => 'National Volunteer Program (Governmental',
                'description' => '',
                'is_active' => true,
            ],
            [
                'name' => 'International Volunteer Organization',
                'description' => '',
                'is_active' => true,
            ],
            [
                'name' => 'Traditional Volunteerism',
                'description' => '',
                'is_active' => true,
            ],
            [
                'name' => 'University Volunteer Program',
                'description' => '',
                'is_active' => true,
            ],
            [
                'name' => 'Other',
                'description' => 'Other types of organizations not covered by specific categories',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            OrganizationCategory::create($category);
        }
    }
}