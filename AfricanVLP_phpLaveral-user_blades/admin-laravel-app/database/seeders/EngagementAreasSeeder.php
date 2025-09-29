<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngagementAreasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $engagementAreas = [
            [
                'name' => 'Sustainable Development',
                'description' => 'Focus on environmental sustainability, economic development, and social progress that meets the needs of the present without compromising future generations.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Continental and Regional Integration',
                'description' => 'Promoting economic, political, and social integration across continental and regional boundaries to enhance cooperation and development.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Good Governance',
                'description' => 'Promoting transparency, accountability, rule of law, and effective public administration to ensure responsive and inclusive governance.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Promotion of Peace and Social Cohesion',
                'description' => 'Building peaceful societies, preventing conflict, and promoting social harmony through dialogue, reconciliation, and community building.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Promoting Culture, Common Heritage, Social Values and Ethics',
                'description' => 'Preserving and promoting cultural diversity, shared heritage, ethical values, and social norms that strengthen community bonds.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Promoting Women Equality and Fighting Gender Based Violence Against Women',
                'description' => 'Advancing gender equality, women\'s empowerment, and combating all forms of violence and discrimination against women.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Youth Development and Employability',
                'description' => 'Empowering young people through skills development, education, employment opportunities, and leadership development programs.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Childcare and Development',
                'description' => 'Ensuring the welfare, protection, education, and holistic development of children to secure their future and well-being.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Promoting Partnership',
                'description' => 'Building strategic alliances and collaborative relationships between organizations, sectors, and stakeholders to achieve common goals.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Other',
                'description' => 'Additional engagement areas not covered by the specific categories above.',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('engagement_areas')->insert($engagementAreas);
    }
}