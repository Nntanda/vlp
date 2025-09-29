<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\Organization;
use Carbon\Carbon;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get resource type IDs
        $volunteeringPolicies = ResourceType::where('name', 'Volunteering Policies')->first()?->id;
        $reports = ResourceType::where('name', 'Reports')->first()?->id;
        $bestPractices = ResourceType::where('name', 'Best Practices')->first()?->id;

        // Get organization IDs
        $auyvc = Organization::where('name', 'African Union Youth Volunteer Corps')->first()?->id;
        $vionet = Organization::where('name', 'Volunteers Involving Organisations Network')->first()?->id;
        $anvd = Organization::where('name', 'Agence Nigérienne de Volontariat pour le Développement (ANVD)')->first()?->id;

        $resources = [
            // Volunteering Policies
            [
                'title' => 'African Union Youth Volunteer Corps Policy Framework',
                'description' => 'Comprehensive policy framework governing the operation and management of youth volunteers within the African Union Youth Volunteer Corps program.',
                'content' => 'This policy framework outlines the principles, procedures, and guidelines for managing youth volunteers across African Union member states. It covers recruitment standards, training requirements, deployment protocols, and performance evaluation criteria.',
                'organization_id' => $auyvc,
                'resource_type_id' => $volunteeringPolicies,
                'status' => 'published',
                'featured' => true,
                'download_count' => 245,
                'view_count' => 1820,
                'tags' => json_encode(['policy', 'youth', 'volunteer management', 'african union']),
                'author' => 'AU Commission Policy Team',
                'published_date' => Carbon::parse('2023-03-15'),
                'language' => 'en',
                'access_level' => 'public',
                'external_url' => 'https://www.auyvc.org/resources/policy-framework-2023.pdf',
            ],
            [
                'title' => 'Community Volunteer Engagement Guidelines',
                'description' => 'Guidelines for effective community volunteer engagement and management practices in development projects.',
                'content' => 'These guidelines provide practical advice for organizations on how to effectively engage, manage, and retain community volunteers in development initiatives.',
                'organization_id' => $vionet,
                'resource_type_id' => $volunteeringPolicies,
                'status' => 'published',
                'featured' => false,
                'download_count' => 156,
                'view_count' => 934,
                'tags' => json_encode(['community engagement', 'volunteer management', 'guidelines']),
                'author' => 'VIONet Research Team',
                'published_date' => Carbon::parse('2023-06-10'),
                'language' => 'en',
                'access_level' => 'public',
                'external_url' => null,
            ],
            [
                'title' => 'Politique Nationale de Volontariat au Niger',
                'description' => 'Document de politique nationale définissant le cadre réglementaire et opérationnel du volontariat pour le développement au Niger.',
                'content' => 'Cette politique nationale établit les orientations stratégiques, les mécanismes institutionnels et les modalités de mise en œuvre du volontariat comme outil de développement communautaire au Niger.',
                'organization_id' => $anvd,
                'resource_type_id' => $volunteeringPolicies,
                'status' => 'published',
                'featured' => true,
                'download_count' => 89,
                'view_count' => 567,
                'tags' => json_encode(['politique nationale', 'volontariat', 'développement', 'niger']),
                'author' => 'ANVD Direction Générale',
                'published_date' => Carbon::parse('2023-01-20'),
                'language' => 'fr',
                'access_level' => 'public',
                'external_url' => 'https://www.anvd.ne/documents/politique-nationale-2023.pdf',
            ],

            // Reports
            [
                'title' => 'Annual Impact Report 2023: Youth Volunteering in Africa',
                'description' => 'Comprehensive annual report on the impact and outcomes of youth volunteering programs across African countries.',
                'content' => 'This report presents detailed analysis of youth volunteer contributions to sustainable development across Africa, including statistical data, case studies, and impact assessments.',
                'organization_id' => $auyvc,
                'resource_type_id' => $reports,
                'status' => 'published',
                'featured' => true,
                'download_count' => 412,
                'view_count' => 2156,
                'tags' => json_encode(['annual report', 'impact assessment', 'youth volunteering', 'africa', 'statistics']),
                'author' => 'AU Monitoring & Evaluation Unit',
                'published_date' => Carbon::parse('2024-02-28'),
                'language' => 'en',
                'access_level' => 'public',
                'external_url' => null,
            ],
            [
                'title' => 'Volunteer Engagement Survey Results 2023',
                'description' => 'Results from a comprehensive survey of volunteer organizations across West Africa examining engagement practices and challenges.',
                'content' => 'Survey findings from 120 volunteer organizations across West Africa, analyzing engagement strategies, retention rates, and organizational challenges.',
                'organization_id' => $vionet,
                'resource_type_id' => $reports,
                'status' => 'published',
                'featured' => false,
                'download_count' => 203,
                'view_count' => 876,
                'tags' => json_encode(['survey', 'volunteer engagement', 'west africa', 'research']),
                'author' => 'VIONet Research Division',
                'published_date' => Carbon::parse('2023-11-15'),
                'language' => 'en',
                'access_level' => 'members',
                'external_url' => null,
            ],
            [
                'title' => 'Rapport d\'Activités 2023 - ANVD',
                'description' => 'Rapport annuel d\'activités de l\'Agence Nigérienne de Volontariat pour le Développement présentant les réalisations et défis de l\'année 2023.',
                'content' => 'Ce rapport présente un bilan complet des activités menées par l\'ANVD en 2023, incluant les projets réalisés, les volontaires mobilisés, et l\'impact sur les communautés bénéficiaires.',
                'organization_id' => $anvd,
                'resource_type_id' => $reports,
                'status' => 'published',
                'featured' => false,
                'download_count' => 67,
                'view_count' => 345,
                'tags' => json_encode(['rapport annuel', 'activités', 'bilan', 'communautés']),
                'author' => 'ANVD Direction des Programmes',
                'published_date' => Carbon::parse('2024-01-30'),
                'language' => 'fr',
                'access_level' => 'public',
                'external_url' => null,
            ],

            // Best Practices
            [
                'title' => 'Volunteer Recruitment and Selection Toolkit',
                'description' => 'Comprehensive toolkit providing step-by-step guidance for effective volunteer recruitment and selection processes.',
                'content' => 'This toolkit offers practical tools, templates, and best practices for organizations to improve their volunteer recruitment and selection processes.',
                'organization_id' => $auyvc,
                'resource_type_id' => $bestPractices,
                'status' => 'published',
                'featured' => true,
                'download_count' => 328,
                'view_count' => 1547,
                'tags' => json_encode(['toolkit', 'recruitment', 'selection', 'best practices', 'templates']),
                'author' => 'AU Human Resources Team',
                'published_date' => Carbon::parse('2023-08-22'),
                'language' => 'en',
                'access_level' => 'public',
                'external_url' => null,
            ],
            [
                'title' => 'Digital Volunteer Management Case Studies',
                'description' => 'Collection of case studies showcasing successful digital transformation in volunteer management across different organizations.',
                'content' => 'Real-world case studies demonstrating how organizations have successfully implemented digital solutions for volunteer management, coordination, and engagement.',
                'organization_id' => $vionet,
                'resource_type_id' => $bestPractices,
                'status' => 'published',
                'featured' => true,
                'download_count' => 189,
                'view_count' => 712,
                'tags' => json_encode(['case studies', 'digital transformation', 'technology', 'innovation']),
                'author' => 'VIONet Innovation Lab',
                'published_date' => Carbon::parse('2023-09-05'),
                'language' => 'en',
                'access_level' => 'public',
                'external_url' => 'https://www.vionet.org/resources/digital-case-studies',
            ],
            [
                'title' => 'Guide des Bonnes Pratiques de Formation des Volontaires',
                'description' => 'Guide pratique présentant les meilleures approches pour la formation et le renforcement des capacités des volontaires.',
                'content' => 'Ce guide compile les meilleures pratiques en matière de formation des volontaires, incluant les méthodologies pédagogiques, les outils d\'évaluation, et les approches participatives.',
                'organization_id' => $anvd,
                'resource_type_id' => $bestPractices,
                'status' => 'published',
                'featured' => false,
                'download_count' => 124,
                'view_count' => 456,
                'tags' => json_encode(['formation', 'bonnes pratiques', 'renforcement capacités', 'pédagogie']),
                'author' => 'ANVD Département Formation',
                'published_date' => Carbon::parse('2023-07-18'),
                'language' => 'fr',
                'access_level' => 'public',
                'external_url' => null,
            ],
            [
                'title' => 'Community Engagement Success Stories',
                'description' => 'Inspiring success stories of community engagement through volunteering initiatives across Africa.',
                'content' => 'A compilation of successful community engagement stories that showcase the transformative power of volunteering in African communities.',
                'organization_id' => $auyvc,
                'resource_type_id' => $bestPractices,
                'status' => 'published',
                'featured' => false,
                'download_count' => 267,
                'view_count' => 1034,
                'tags' => json_encode(['success stories', 'community engagement', 'impact', 'inspiration']),
                'author' => 'AU Communications Team',
                'published_date' => Carbon::parse('2023-12-10'),
                'language' => 'en',
                'access_level' => 'public',
                'external_url' => null,
            ]
        ];

        foreach ($resources as $resource) {
            Resource::create($resource);
        }
    }
}