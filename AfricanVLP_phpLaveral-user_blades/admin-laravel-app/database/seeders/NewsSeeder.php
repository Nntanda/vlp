<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\Region;
use App\Models\NewsCategory;
use App\Models\Organization;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get region and category IDs
        $westAfrica = Region::where('code', 'WA')->first()?->id;
        $eastAfrica = Region::where('code', 'EA')->first()?->id;
        $centralAfrica = Region::where('code', 'CA')->first()?->id;
        $northAfrica = Region::where('code', 'NA')->first()?->id;
        $southernAfrica = Region::where('code', 'SA')->first()?->id;

        $infrastructureCategory = NewsCategory::where('slug', 'infrastructure-development-africa')->first()?->id;
        $genderCategory = NewsCategory::where('slug', 'gender-equality')->first()?->id;
        $youthCategory = NewsCategory::where('slug', 'youth-children-empowerment-rights')->first()?->id;
        $environmentCategory = NewsCategory::where('slug', 'environment-sustainabilit-climate')->first()?->id;
        $educationCategory = NewsCategory::where('slug', 'educated-citizens-skills-revolution')->first()?->id;
        $healthCategory = NewsCategory::where('slug', 'healthy-well-nourished-citizens')->first()?->id;
        $economicCategory = NewsCategory::where('slug', 'economic-transformation-job-creation')->first()?->id;
        $cultureCategory = NewsCategory::where('slug', 'culture-cultural-renaissance')->first()?->id;

        $news = [
            [
                'organization_id' => null,
                'region_id' => $westAfrica,
                'news_category_id' => $infrastructureCategory,
                'title' => 'the republic of benin has drawn up a strategy document to promote volunteering',
                'slug' => 'republic-benin-strategy-document-promote-volunteering',
                'excerpt' => 'As part of the study and validation of the strategy document and promotion of volunteering in Benin, the National Employment Agency (AnpE) organise...',
                'description' => 'The Republic of Benin develops a comprehensive strategy to promote volunteering as part of national development goals.',
                'content' => 'As part of the study and validation of the strategy document and promotion of volunteering in Benin, the National Employment Agency (AnpE) organised a workshop with key stakeholders. The initiative aims to create structured volunteer programs that contribute to national development while providing valuable experience to young people. The strategy document outlines various sectors where volunteer work can make significant impact including education, health, environment, and infrastructure development. This initiative aligns with Goal 10: Infrastructure Development in Africa by mobilizing human resources for development projects.',
                'featured_image' => '/images/benin-volunteering-strategy.jpg',
                'image' => '/images/benin-volunteering-strategy.jpg',
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 245,
                'published_at' => Carbon::parse('2023-09-11'),
                'author' => 'ONG JEUNESSE ACTION',
                'source' => 'ONG JEUNESSE ACTION'
            ],
            [
                'organization_id' => null,
                'region_id' => $westAfrica,
                'news_category_id' => $genderCategory,
                'title' => 'ong jeunesse action and plan international benin join forces for a gender equality campaign in northern benin',
                'slug' => 'ong-jeunesse-action-plan-international-gender-equality-campaign-northern-benin',
                'excerpt' => 'As part of the implementation of the "Girls for Equality Campaign", Plan International Benin invited the NGO JEUNESSE ACTION and several other orga...',
                'description' => 'Partnership between ONG Jeunesse Action and Plan International Benin to promote gender equality in Northern Benin.',
                'content' => 'As part of the implementation of the "Girls for Equality Campaign", Plan International Benin invited the NGO JEUNESSE ACTION and several other organizations to collaborate on promoting gender equality in Northern Benin. The campaign focuses on empowering young girls and women through education, skills training, and advocacy programs. Key activities include community sensitization workshops, mentorship programs for girls, and advocacy for policy changes that support gender equality. This initiative directly supports Goal 17: Gender Equality by addressing systemic barriers that prevent girls and women from fully participating in society and the economy.',
                'featured_image' => '/images/gender-equality-benin.jpg',
                'image' => '/images/gender-equality-benin.jpg',
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 189,
                'published_at' => Carbon::parse('2023-09-11'),
                'author' => 'ONG JEUNESSE ACTION',
                'source' => 'ONG JEUNESSE ACTION'
            ],
            [
                'organization_id' => null,
                'region_id' => $westAfrica,
                'news_category_id' => $youthCategory,
                'title' => 'international day of the girl child, the ngo jeunesse action is the heart of the commemoration in the north',
                'slug' => 'international-day-girl-child-ngo-jeunesse-action-commemoration-north',
                'excerpt' => 'This October 11, 2022, in the room of the Natitingou Youth Center, Plan International Benin joins civil society including the NGO Jeunesse Action t...',
                'description' => 'NGO Jeunesse Action leads commemoration of International Day of the Girl Child in Northern Benin.',
                'content' => 'This October 11, 2022, in the room of the Natitingou Youth Center, Plan International Benin joins civil society including the NGO Jeunesse Action to commemorate the International Day of the Girl Child. The event brought together young girls, community leaders, and development partners to discuss challenges facing girls and celebrate their achievements. Activities included panel discussions on girls\' education, early marriage prevention, and economic empowerment. The commemoration emphasized the importance of investing in girls as a pathway to achieving broader development goals and creating more equitable communities.',
                'featured_image' => '/images/girl-child-day-benin.jpg',
                'image' => '/images/girl-child-day-benin.jpg',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 167,
                'published_at' => Carbon::parse('2022-10-21'),
                'author' => 'ONG JEUNESSE ACTION',
                'source' => 'ONG JEUNESSE ACTION'
            ],
            [
                'organization_id' => null,
                'region_id' => $westAfrica,
                'news_category_id' => $youthCategory,
                'title' => 'participation of the ngo jeunesse action in the celebration of the french volunteer day',
                'slug' => 'participation-ngo-jeunesse-action-celebration-french-volunteer-day',
                'excerpt' => 'On Friday, October 07, 2022, the celebration of the French Volunteer Day took place in the grounds of the French Institute of Cotonou. The ceremon...',
                'description' => 'NGO Jeunesse Action participates in the celebration of French Volunteer Day, promoting international cooperation.',
                'content' => 'On Friday, October 07, 2022, the celebration of the French Volunteer Day took place in the grounds of the French Institute of Cotonou. The ceremony brought together volunteers from various organizations including NGO Jeunesse Action to celebrate their contributions to community development. The event highlighted the importance of volunteerism in achieving development goals and fostering international cooperation. Volunteers shared their experiences and discussed how their work contributes to social progress, education, and community empowerment.',
                'featured_image' => '/images/french-volunteer-day.jpg',
                'image' => '/images/french-volunteer-day.jpg',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 134,
                'published_at' => Carbon::parse('2022-10-21'),
                'author' => 'ONG JEUNESSE ACTION',
                'source' => 'ONG JEUNESSE ACTION'
            ],
            [
                'organization_id' => null,
                'region_id' => $eastAfrica,
                'news_category_id' => $educationCategory,
                'title' => 'kenya launches digital learning initiative for rural schools',
                'slug' => 'kenya-launches-digital-learning-initiative-rural-schools',
                'excerpt' => 'The Kenyan government has unveiled a comprehensive digital learning program aimed at improving educational outcomes in rural areas...',
                'description' => 'Kenya introduces digital learning tools to enhance education access in remote areas.',
                'content' => 'The Kenyan government has unveiled a comprehensive digital learning program aimed at improving educational outcomes in rural areas. The initiative includes providing tablets and internet connectivity to schools in remote regions, training teachers on digital tools, and developing locally relevant educational content. This program aligns with Goal 2: Educated Citizens & Skills Revolution by leveraging technology to bridge the educational gap between urban and rural areas.',
                'featured_image' => '/images/kenya-digital-learning.jpg',
                'image' => '/images/kenya-digital-learning.jpg',
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 312,
                'published_at' => Carbon::now()->subDays(5),
                'author' => 'Ministry of Education Kenya',
                'source' => 'Government of Kenya'
            ],
            [
                'organization_id' => null,
                'region_id' => $southernAfrica,
                'news_category_id' => $healthCategory,
                'title' => 'south africa expands maternal health services to rural communities',
                'slug' => 'south-africa-expands-maternal-health-services-rural-communities',
                'excerpt' => 'A new mobile health clinic program has been launched to provide maternal and child health services to remote communities...',
                'description' => 'South Africa introduces mobile health clinics to improve maternal and child health outcomes.',
                'content' => 'A new mobile health clinic program has been launched to provide maternal and child health services to remote communities across South Africa. The program includes prenatal care, skilled birth attendance, and postnatal support services. Mobile units are equipped with modern medical equipment and staffed by qualified healthcare professionals. This initiative supports Goal 3: Healthy and Well-Nourished Citizens by ensuring that all mothers and children have access to quality healthcare regardless of their location.',
                'featured_image' => '/images/south-africa-maternal-health.jpg',
                'image' => '/images/south-africa-maternal-health.jpg',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 278,
                'published_at' => Carbon::now()->subDays(12),
                'author' => 'Department of Health',
                'source' => 'South African Government'
            ],
            [
                'organization_id' => null,
                'region_id' => $northAfrica,
                'news_category_id' => $economicCategory,
                'title' => 'egypt announces major renewable energy investment project',
                'slug' => 'egypt-announces-major-renewable-energy-investment-project',
                'excerpt' => 'Egypt has secured international funding for a massive solar and wind energy project that will create thousands of jobs...',
                'description' => 'Egypt launches large-scale renewable energy project to boost economic transformation and job creation.',
                'content' => 'Egypt has secured international funding for a massive solar and wind energy project that will create thousands of jobs and significantly reduce the country\'s carbon footprint. The project includes the construction of solar farms in the Western Desert and wind farms along the Red Sea coast. This initiative directly supports Goal 4: Economic Transformation & Job Creation by creating employment opportunities in the growing renewable energy sector while contributing to sustainable development.',
                'featured_image' => '/images/egypt-renewable-energy.jpg',
                'image' => '/images/egypt-renewable-energy.jpg',
                'status' => 'published',
                'is_featured' => true,
                'views_count' => 445,
                'published_at' => Carbon::now()->subDays(8),
                'author' => 'Ministry of Energy',
                'source' => 'Government of Egypt'
            ],
            [
                'organization_id' => null,
                'region_id' => $centralAfrica,
                'news_category_id' => $environmentCategory,
                'title' => 'cameroon launches reforestation campaign to combat climate change',
                'slug' => 'cameroon-launches-reforestation-campaign-combat-climate-change',
                'excerpt' => 'The government of Cameroon has initiated an ambitious reforestation program aimed at planting 10 million trees...',
                'description' => 'Cameroon starts massive tree planting initiative to address environmental sustainability and climate challenges.',
                'content' => 'The government of Cameroon has initiated an ambitious reforestation program aimed at planting 10 million trees over the next five years. The campaign involves local communities, schools, and environmental organizations working together to restore degraded forests and create new green spaces. The program also includes education components about sustainable forestry practices and climate change adaptation. This initiative supports Goal 7: Environment Sustainabilit & Climate by addressing deforestation and promoting sustainable environmental practices.',
                'featured_image' => '/images/cameroon-reforestation.jpg',
                'image' => '/images/cameroon-reforestation.jpg',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 198,
                'published_at' => Carbon::now()->subDays(15),
                'author' => 'Ministry of Environment',
                'source' => 'Government of Cameroon'
            ],
            [
                'organization_id' => null,
                'region_id' => $westAfrica,
                'news_category_id' => $cultureCategory,
                'title' => 'ghana celebrates traditional arts festival promoting cultural renaissance',
                'slug' => 'ghana-celebrates-traditional-arts-festival-promoting-cultural-renaissance',
                'excerpt' => 'The annual Ghana Traditional Arts Festival showcased the rich cultural heritage of the country with performances...',
                'description' => 'Ghana hosts major cultural festival celebrating traditional arts and promoting cultural renaissance across West Africa.',
                'content' => 'The annual Ghana Traditional Arts Festival showcased the rich cultural heritage of the country with performances by traditional dancers, musicians, and storytellers from various regions. The festival also featured exhibitions of traditional crafts, textiles, and artwork, providing a platform for local artisans to showcase their skills and generate income. Cultural education workshops were conducted for young people to learn traditional practices and preserve cultural knowledge. This event supports Goal 16: Culture (Cultural Renaissance) by celebrating and preserving African cultural heritage while promoting cultural pride and identity.',
                'featured_image' => '/images/ghana-arts-festival.jpg',
                'image' => '/images/ghana-arts-festival.jpg',
                'status' => 'published',
                'is_featured' => false,
                'views_count' => 223,
                'published_at' => Carbon::now()->subDays(20),
                'author' => 'Ministry of Culture',
                'source' => 'Government of Ghana'
            ]
        ];

        foreach ($news as $article) {
            News::create($article);
        }
    }
}