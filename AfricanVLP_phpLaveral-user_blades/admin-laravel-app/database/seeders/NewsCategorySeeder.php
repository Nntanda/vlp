<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NewsCategory;

class NewsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'High Standard of Living for All',
                'slug' => 'high-standard-living-all',
                'description' => 'Goal 1: High Standard of Living for All',
                'color' => '#1f77b4',
                'icon' => 'chart-line',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Educated Citizens & Skills Revolution',
                'slug' => 'educated-citizens-skills-revolution',
                'description' => 'Goal 2: Educated Citizens & Skills Revolution',
                'color' => '#ff7f0e',
                'icon' => 'graduation-cap',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Healthy and Well-Nourished Citizens',
                'slug' => 'healthy-well-nourished-citizens',
                'description' => 'Goal 3: Healthy and Well-Nourished Citizens',
                'color' => '#2ca02c',
                'icon' => 'heart-pulse',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Economic Transformation &Job Creation',
                'slug' => 'economic-transformation-job-creation',
                'description' => 'Goal 4: Economic Transformation &Job Creation',
                'color' => '#d62728',
                'icon' => 'briefcase',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Modern Agriculture',
                'slug' => 'modern-agriculture',
                'description' => 'Goal 5: Modern Agriculture',
                'color' => '#9467bd',
                'icon' => 'wheat',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Blue (Ocean) Economy',
                'slug' => 'blue-ocean-economy',
                'description' => 'Goal 6: Blue (Ocean) Economy',
                'color' => '#8c564b',
                'icon' => 'waves',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'Environment Sustainabilit & Climate',
                'slug' => 'environment-sustainabilit-climate',
                'description' => 'Goal 7: Environment Sustainabilit & Climate',
                'color' => '#e377c2',
                'icon' => 'leaf',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'United Africa',
                'slug' => 'united-africa',
                'description' => 'Goal 8: United Africa',
                'color' => '#7f7f7f',
                'icon' => 'globe-africa',
                'is_active' => true,
                'sort_order' => 8
            ],
            [
                'name' => 'Financial & Monetary Institutions est',
                'slug' => 'financial-monetary-institutions-est',
                'description' => 'Goal 9: Financial & Monetary Institutions est',
                'color' => '#bcbd22',
                'icon' => 'bank',
                'is_active' => true,
                'sort_order' => 9
            ],
            [
                'name' => 'Infrastructure Development in Africa',
                'slug' => 'infrastructure-development-africa',
                'description' => 'Goal 10: Infrastructure Development in Africa',
                'color' => '#17becf',
                'icon' => 'building-2',
                'is_active' => true,
                'sort_order' => 10
            ],
            [
                'name' => 'Democracy, Human Rights, Rule of Law',
                'slug' => 'democracy-human-rights-rule-law',
                'description' => 'Goal 11: Democracy, Human Rights, Rule of Law',
                'color' => '#ff9896',
                'icon' => 'balance-scale',
                'is_active' => true,
                'sort_order' => 11
            ],
            [
                'name' => 'Strong Institutions &Good Governance',
                'slug' => 'strong-institutions-good-governance',
                'description' => 'Goal 12: Strong Institutions &Good Governance',
                'color' => '#9edae5',
                'icon' => 'landmark',
                'is_active' => true,
                'sort_order' => 12
            ],
            [
                'name' => 'Peace, Security and Stability',
                'slug' => 'peace-security-stability',
                'description' => 'Goal 13-15: Peace, Security and Stability',
                'color' => '#ffbb78',
                'icon' => 'shield-check',
                'is_active' => true,
                'sort_order' => 13
            ],
            [
                'name' => 'Culture (Cultural Renaissance )',
                'slug' => 'culture-cultural-renaissance',
                'description' => 'Goal 16: Culture (Cultural Renaissance )',
                'color' => '#98df8a',
                'icon' => 'palette',
                'is_active' => true,
                'sort_order' => 14
            ],
            [
                'name' => 'Gender Equality',
                'slug' => 'gender-equality',
                'description' => 'Goal 17: Gender Equality',
                'color' => '#c5b0d5',
                'icon' => 'users',
                'is_active' => true,
                'sort_order' => 15
            ],
            [
                'name' => 'Youth & Children Empowerment &Rights',
                'slug' => 'youth-children-empowerment-rights',
                'description' => 'Goal 18: Youth & Children Empowerment &Rights',
                'color' => '#c49c94',
                'icon' => 'users-round',
                'is_active' => true,
                'sort_order' => 16
            ],
            [
                'name' => 'International Relations &Partnership',
                'slug' => 'international-relations-partnership',
                'description' => 'Goal 19: International Relations &Partnership',
                'color' => '#f7b6d3',
                'icon' => 'handshake',
                'is_active' => true,
                'sort_order' => 17
            ],
            [
                'name' => 'Financial Self-reliance for Developm',
                'slug' => 'financial-self-reliance-developm',
                'description' => 'Goal 20: Financial Self-reliance for Developm',
                'color' => '#c7c7c7',
                'icon' => 'coins',
                'is_active' => true,
                'sort_order' => 18
            ]
        ];

        foreach ($categories as $category) {
            NewsCategory::create($category);
        }
    }
}