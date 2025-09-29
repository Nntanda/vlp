<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ResourceType;

class ResourceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resourceTypes = [
            [
                'name' => 'Volunteering Policies',
                'description' => 'Official policies, guidelines, and frameworks related to volunteering programs and volunteer management',
                'file_extensions' => json_encode(['pdf', 'doc', 'docx', 'txt']),
                'max_file_size' => 10485760, // 10MB in bytes
                'icon' => 'fas fa-file-contract',
                'is_active' => true,
            ],
            [
                'name' => 'Reports',
                'description' => 'Research reports, annual reports, impact assessments, and analytical documents related to volunteering and development',
                'file_extensions' => json_encode(['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']),
                'max_file_size' => 20971520, // 20MB in bytes
                'icon' => 'fas fa-chart-bar',
                'is_active' => true,
            ],
            [
                'name' => 'Best Practices',
                'description' => 'Best practice guides, case studies, toolkits, and practical resources for effective volunteer management and program implementation',
                'file_extensions' => json_encode(['pdf', 'doc', 'docx', 'txt', 'html']),
                'max_file_size' => 15728640, // 15MB in bytes
                'icon' => 'fas fa-lightbulb',
                'is_active' => true,
            ]
        ];

        foreach ($resourceTypes as $resourceType) {
            ResourceType::create($resourceType);
        }
    }
}