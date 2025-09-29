<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Opportunity;
use App\Models\Organization;
use App\Models\OpportunityCategory;
use Carbon\Carbon;
use Illuminate\Support\Str;

class OpportunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get organization IDs
        $auyvc = Organization::where('name', 'African Union Youth Volunteer Corps')->first()?->id;
        $vionet = Organization::where('name', 'Volunteers Involving Organisations Network')->first()?->id;
        $anvd = Organization::where('name', 'Agence Nigérienne de Volontariat pour le Développement (ANVD)')->first()?->id;

        // Get opportunity category IDs
        $volunteerCategory = OpportunityCategory::where('slug', 'volunteer')->first()?->id;
        $internshipCategory = OpportunityCategory::where('slug', 'internships')->first()?->id;
        $scholarshipCategory = OpportunityCategory::where('slug', 'scholarships')->first()?->id;

        $opportunities = [
            [
                'title' => 'youth education volunteer program in rural kenya',
                'slug' => 'youth-education-volunteer-program-rural-kenya',
                'description' => 'Join our impactful education volunteer program in rural Kenya where you will work directly with local schools to improve literacy rates and educational outcomes for children aged 6-14. This program focuses on developing innovative teaching methods, providing educational resources, and mentoring young learners in underserved communities. Volunteers will collaborate with local teachers and education officials to implement sustainable educational initiatives that align with Kenya\'s national education goals and contribute to achieving SDG 4: Quality Education.',
                'requirements' => 'Bachelor\'s degree in Education, Teaching, or related field; Minimum 2 years teaching or tutoring experience; Proficiency in English and basic Swahili preferred; Strong communication and interpersonal skills; Cultural sensitivity and adaptability; Valid passport and ability to obtain Kenyan visa',
                'responsibilities' => 'Develop and deliver engaging lesson plans for primary school students; Train local teachers in modern pedagogical methods; Organize educational workshops and community outreach programs; Assist in curriculum development and educational resource creation; Monitor and evaluate student progress; Collaborate with school administrators and education ministry officials; Document best practices and program outcomes for future replication',
                'benefits' => 'Monthly stipend of $800 USD; Accommodation and meals provided; Health insurance coverage; Professional development opportunities; Certificate of completion; Networking with international development professionals; Cultural immersion experience; Transportation to and from assignment location',
                'organization_id' => $auyvc,
                'category_id' => $volunteerCategory,
                'type' => 'volunteer',
                'location' => 'Nairobi, Kenya',
                'remote_allowed' => false,
                'duration' => '12 months',
                'time_commitment' => 'Full-time (40 hours/week)',
                'start_date' => Carbon::now()->addMonths(3)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(15)->format('Y-m-d'),
                'application_deadline' => Carbon::now()->addMonths(1)->format('Y-m-d H:i:s'),
                'status' => 'active',
                'featured' => true,
                'contact_email' => 'volunteers@auyvc.org',
                'contact_phone' => '+251-11-551-7700',
                'external_url' => 'https://www.auyvc.org/opportunities/kenya-education',
                'skills_required' => json_encode(['Teaching', 'Curriculum Development', 'Cross-cultural Communication', 'Project Management', 'Computer Literacy']),
                'experience_level' => 'intermediate',
                'language_requirements' => json_encode(['English (Fluent)', 'Swahili (Basic preferred)']),
                'age_requirements' => '22-35 years',
                'education_requirements' => 'Bachelor\'s degree minimum',
                'max_applicants' => 15,
                'current_applicants' => 8,
                'views_count' => 245,
                'applications_count' => 8,
                'meta_title' => 'Youth Education Volunteer Program Kenya - African Union',
                'meta_description' => 'Make a difference in rural Kenya through our education volunteer program. Work with local schools to improve literacy and educational outcomes.',
                'meta_keywords' => 'Kenya volunteer, education volunteer, teaching abroad, African Union, youth development',
                'tags' => json_encode(['Education', 'Youth Development', 'Kenya', 'Teaching', 'Community Development'])
            ],
            [
                'title' => 'community health initiative volunteer - west africa',
                'slug' => 'community-health-initiative-volunteer-west-africa',
                'description' => 'Contribute to improving healthcare access and outcomes in underserved communities across West Africa. This volunteer position involves working with local health centers, community health workers, and government health departments to strengthen primary healthcare systems. Volunteers will focus on maternal and child health, disease prevention, health education, and capacity building for local healthcare providers. This initiative directly supports achieving SDG 3: Good Health and Well-being.',
                'requirements' => 'Degree in Public Health, Medicine, Nursing, or related health field; Minimum 1 year experience in healthcare or public health; Knowledge of tropical diseases and healthcare challenges in developing countries; Strong analytical and communication skills; Experience with health data collection and analysis; French language skills preferred for francophone countries',
                'responsibilities' => 'Support community health education programs and awareness campaigns; Assist in training community health workers and volunteers; Conduct health screenings and basic medical assessments; Develop health promotion materials and resources; Support maternal and child health programs; Collect and analyze health data for program monitoring; Collaborate with local health authorities and NGOs; Facilitate workshops on hygiene and disease prevention',
                'benefits' => 'Monthly allowance of $600 USD; Shared accommodation provided; Health insurance and vaccinations covered; Professional development training; Mentorship from experienced health professionals; Certificate and letter of recommendation; Cultural exchange opportunities; Support for conference presentations upon return',
                'organization_id' => $vionet,
                'category_id' => $volunteerCategory,
                'type' => 'volunteer',
                'location' => 'Freetown, Sierra Leone',
                'remote_allowed' => false,
                'duration' => '6 months',
                'time_commitment' => 'Full-time (35-40 hours/week)',
                'start_date' => Carbon::now()->addMonths(2)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(8)->format('Y-m-d'),
                'application_deadline' => Carbon::now()->addDays(45)->format('Y-m-d H:i:s'),
                'status' => 'active',
                'featured' => false,
                'contact_email' => 'health@vionet.org',
                'contact_phone' => '+232-76-123456',
                'external_url' => 'https://www.vionet.org/health-volunteer-program',
                'skills_required' => json_encode(['Public Health', 'Community Engagement', 'Health Education', 'Data Analysis', 'Training and Facilitation']),
                'experience_level' => 'entry',
                'language_requirements' => json_encode(['English (Fluent)', 'French (Preferred)', 'Local languages (Basic preferred)']),
                'age_requirements' => '21-40 years',
                'education_requirements' => 'Bachelor\'s degree in health-related field',
                'max_applicants' => 10,
                'current_applicants' => 4,
                'views_count' => 156,
                'applications_count' => 4,
                'meta_title' => 'Community Health Volunteer Program West Africa - VIONet',
                'meta_description' => 'Join our community health initiative in West Africa. Help strengthen healthcare systems and improve health outcomes.',
                'meta_keywords' => 'health volunteer, West Africa, community health, public health, Sierra Leone',
                'tags' => json_encode(['Health', 'Community Development', 'West Africa', 'Public Health', 'Capacity Building'])
            ],
            [
                'title' => 'sustainable agriculture development fellowship',
                'slug' => 'sustainable-agriculture-development-fellowship',
                'description' => 'Lead innovative agricultural development projects across the Sahel region focusing on climate-smart agriculture, food security, and farmer capacity building. This fellowship opportunity is designed for experienced agricultural professionals who want to make a significant impact on food systems and rural livelihoods. Fellows will work with smallholder farmers, agricultural cooperatives, and government extension services to implement sustainable farming practices and improve agricultural productivity. This program contributes to SDG 2: Zero Hunger and SDG 15: Life on Land.',
                'requirements' => 'Master\'s degree in Agriculture, Agronomy, or related field; Minimum 3-5 years experience in agricultural development or extension services; Demonstrated experience with sustainable agriculture practices; Project management and leadership skills; Experience working in developing countries preferred; Knowledge of climate change impacts on agriculture; Proficiency in French and/or Arabic preferred',
                'responsibilities' => 'Design and implement sustainable agriculture training programs for farmers; Conduct research on climate-resilient crop varieties and farming techniques; Develop agricultural extension materials and best practice guides; Facilitate farmer field schools and demonstration plots; Build partnerships with agricultural research institutions and government agencies; Monitor and evaluate project impacts on food security and farmer incomes; Write technical reports and policy recommendations; Mentor junior staff and local agricultural technicians',
                'benefits' => 'Monthly fellowship stipend of $1,200 USD; Housing allowance and utilities covered; Health and travel insurance; Professional development budget of $2,000; Conference attendance and networking opportunities; Publication support for research findings; Alumni network access; Potential for contract extension or permanent position',
                'organization_id' => $anvd,
                'category_id' => $volunteerCategory,
                'type' => 'fellowship',
                'location' => 'Niamey, Niger',
                'remote_allowed' => true,
                'duration' => '24 months',
                'time_commitment' => 'Full-time with flexible schedule',
                'start_date' => Carbon::now()->addMonths(4)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(28)->format('Y-m-d'),
                'application_deadline' => Carbon::now()->addMonths(2)->format('Y-m-d H:i:s'),
                'status' => 'active',
                'featured' => true,
                'contact_email' => 'fellowships@anvd.ne',
                'contact_phone' => '+227-20-73-45-67',
                'external_url' => 'https://www.anvd.ne/agriculture-fellowship',
                'skills_required' => json_encode(['Sustainable Agriculture', 'Project Management', 'Research and Analysis', 'Training and Facilitation', 'Policy Development']),
                'experience_level' => 'senior',
                'language_requirements' => json_encode(['French (Fluent)', 'English (Professional)', 'Hausa (Preferred)']),
                'age_requirements' => '28-45 years',
                'education_requirements' => 'Master\'s degree required, PhD preferred',
                'max_applicants' => 3,
                'current_applicants' => 1,
                'views_count' => 89,
                'applications_count' => 1,
                'meta_title' => 'Agriculture Development Fellowship Niger - ANVD',
                'meta_description' => 'Lead sustainable agriculture projects in the Sahel. Fellowship opportunity for experienced agricultural professionals.',
                'meta_keywords' => 'agriculture fellowship, Niger, sustainable farming, food security, Sahel development',
                'tags' => json_encode(['Agriculture', 'Fellowship', 'Niger', 'Food Security', 'Climate Change'])
            ],
            [
                'title' => 'digital skills training internship program',
                'slug' => 'digital-skills-training-internship-program',
                'description' => 'Support digital literacy and ICT capacity building initiatives across Africa through this comprehensive internship program. Interns will work with local communities, schools, and organizations to deliver digital skills training, develop online learning resources, and support digital transformation initiatives. This program addresses the digital divide and contributes to building a skilled workforce for the digital economy, supporting SDG 4: Quality Education and SDG 8: Decent Work and Economic Growth.',
                'requirements' => 'Currently enrolled in or recently graduated from degree program in Computer Science, Information Technology, Education Technology, or related field; Strong technical skills in computer applications, internet technologies, and digital tools; Experience in training or teaching preferred; Excellent communication and presentation skills; Passion for education and community development; Basic knowledge of at least one African language preferred',
                'responsibilities' => 'Conduct digital literacy training sessions for various age groups and skill levels; Develop training materials and online resources for digital skills programs; Support setup and maintenance of computer labs and learning centers; Assist in curriculum development for digital skills courses; Provide technical support for community technology initiatives; Document training outcomes and participant progress; Collaborate with local educators and community leaders; Support social media and online presence for partner organizations',
                'benefits' => 'Monthly stipend of $400 USD; Accommodation assistance provided; Training and professional development opportunities; Mentorship from senior staff; Certificate of completion and letters of recommendation; Networking opportunities with development professionals; Skills development in project management and cross-cultural communication; Potential for full-time employment upon successful completion',
                'organization_id' => $auyvc,
                'category_id' => $internshipCategory,
                'type' => 'internship',
                'location' => 'Addis Ababa, Ethiopia',
                'remote_allowed' => true,
                'duration' => '6 months',
                'time_commitment' => 'Part-time (25-30 hours/week)',
                'start_date' => Carbon::now()->addMonths(1)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(7)->format('Y-m-d'),
                'application_deadline' => Carbon::now()->addDays(30)->format('Y-m-d H:i:s'),
                'status' => 'active',
                'featured' => false,
                'contact_email' => 'internships@auyvc.org',
                'contact_phone' => '+251-11-551-7701',
                'external_url' => null,
                'skills_required' => json_encode(['Computer Literacy', 'Training and Facilitation', 'Curriculum Development', 'Technical Support', 'Communication']),
                'experience_level' => 'entry',
                'language_requirements' => json_encode(['English (Fluent)', 'Amharic (Basic preferred)']),
                'age_requirements' => '18-28 years',
                'education_requirements' => 'Currently enrolled in university or recent graduate',
                'max_applicants' => 20,
                'current_applicants' => 12,
                'views_count' => 178,
                'applications_count' => 12,
                'meta_title' => 'Digital Skills Training Internship - African Union',
                'meta_description' => 'Join our digital literacy program as an intern. Help bridge the digital divide across Africa through community training.',
                'meta_keywords' => 'digital skills, internship, Ethiopia, technology training, digital literacy',
                'tags' => json_encode(['Digital Skills', 'Internship', 'Ethiopia', 'Education Technology', 'Youth Development'])
            ],
            [
                'title' => 'environmental conservation research scholarship',
                'slug' => 'environmental-conservation-research-scholarship',
                'description' => 'Pursue advanced research in environmental conservation and climate change adaptation in West Africa through this prestigious scholarship program. Recipients will conduct original research on environmental challenges facing the region, work with local conservation organizations, and contribute to evidence-based policy development. The scholarship supports Master\'s or PhD level research that addresses critical environmental issues and contributes to achieving SDG 13: Climate Action and SDG 15: Life on Land.',
                'requirements' => 'Accepted or enrolled in Master\'s or PhD program in Environmental Science, Conservation Biology, Climate Science, or related field at accredited university; Strong academic record with minimum GPA of 3.5; Research proposal focused on West African environmental issues; Demonstrated commitment to environmental conservation; Previous research experience preferred; Proficiency in statistical analysis software; French language skills preferred for research in francophone countries',
                'responsibilities' => 'Conduct original research on assigned environmental conservation topic; Collaborate with local conservation organizations and research institutions; Collect and analyze environmental data using appropriate methodologies; Participate in field research and data collection activities; Present research findings at conferences and workshops; Prepare research publications for peer-reviewed journals; Engage with local communities and stakeholders; Contribute to policy briefs and recommendations based on research findings',
                'benefits' => 'Full tuition coverage for degree program; Monthly living stipend of $1,000 USD; Research expenses covered up to $5,000; Conference presentation support; Access to research facilities and equipment; Mentorship from leading environmental researchers; Publication support and co-authorship opportunities; Networking with conservation professionals; Career placement assistance upon graduation',
                'organization_id' => $vionet,
                'category_id' => $scholarshipCategory,
                'type' => 'scholarship',
                'location' => 'Various locations in West Africa',
                'remote_allowed' => true,
                'duration' => '2-4 years (depending on degree level)',
                'time_commitment' => 'Full-time academic commitment',
                'start_date' => Carbon::now()->addMonths(8)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(56)->format('Y-m-d'),
                'application_deadline' => Carbon::now()->addMonths(3)->format('Y-m-d H:i:s'),
                'status' => 'active',
                'featured' => true,
                'contact_email' => 'scholarships@vionet.org',
                'contact_phone' => '+232-76-123457',
                'external_url' => 'https://www.vionet.org/environmental-scholarship',
                'skills_required' => json_encode(['Research Methodology', 'Data Analysis', 'Scientific Writing', 'Environmental Assessment', 'Statistical Analysis']),
                'experience_level' => 'intermediate',
                'language_requirements' => json_encode(['English (Fluent)', 'French (Preferred for francophone countries)']),
                'age_requirements' => '22-35 years',
                'education_requirements' => 'Accepted/enrolled in Master\'s or PhD program',
                'max_applicants' => 5,
                'current_applicants' => 2,
                'views_count' => 67,
                'applications_count' => 2,
                'meta_title' => 'Environmental Research Scholarship West Africa - VIONet',
                'meta_description' => 'Pursue advanced environmental research in West Africa. Scholarship program for Master\'s and PhD students.',
                'meta_keywords' => 'environmental scholarship, conservation research, West Africa, climate change, academic funding',
                'tags' => json_encode(['Environment', 'Scholarship', 'Research', 'Conservation', 'Climate Change'])
            ]
        ];

        foreach ($opportunities as $opportunity) {
            Opportunity::create($opportunity);
        }
    }
}