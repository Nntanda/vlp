<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Models\Organization;
use Carbon\Carbon;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get category IDs
        $technologyCategory = BlogCategory::where('slug', 'technology')->first()?->id;
        $educationCategory = BlogCategory::where('slug', 'education')->first()?->id;
        $careerCategory = BlogCategory::where('slug', 'career')->first()?->id;
        $communityCategory = BlogCategory::where('slug', 'community')->first()?->id;
        $researchCategory = BlogCategory::where('slug', 'research')->first()?->id;

        // Get first user for author (assuming you have users)
        $author = User::first()?->id ?? 1;
        
        // Get organizations
        $auyvc = Organization::where('name', 'African Union Youth Volunteer Corps')->first()?->id;
        $vionet = Organization::where('name', 'Volunteers Involving Organisations Network')->first()?->id;

        $blogs = [
            [
                'title' => 'digital transformation in african education systems',
                'slug' => 'digital-transformation-african-education-systems',
                'excerpt' => 'Exploring how digital technologies are revolutionizing education across Africa, from mobile learning platforms to AI-powered educational tools that are making quality education more accessible.',
                'content' => '<p>Digital transformation is reshaping the educational landscape across Africa, bringing unprecedented opportunities to address long-standing challenges in access, quality, and equity. As we witness the rapid adoption of digital technologies in classrooms from Cairo to Cape Town, it\'s clear that this revolution is more than just adding computers to schools—it\'s fundamentally changing how we teach, learn, and think about education.</p>

<h2>The Current State of Digital Education in Africa</h2>

<p>Africa\'s digital education journey has been accelerated by necessity and opportunity. With over 60% of Africa\'s population under 25, the continent faces both the challenge and opportunity of educating the world\'s youngest population. Traditional educational infrastructure has struggled to meet this demand, making digital solutions not just beneficial but essential.</p>

<p>Countries like Kenya have led the way with initiatives like the Digital Literacy Programme, which has distributed over 1.2 million tablets to primary schools. Meanwhile, South Africa\'s e-Education policy framework has created a roadmap for integrating ICT across all levels of education. These efforts are complemented by innovative startups and organizations working to bridge the digital divide.</p>

<h2>Mobile-First Learning Solutions</h2>

<p>Given Africa\'s mobile penetration rate of over 80%, mobile-first educational solutions have proven particularly effective. Platforms like Eneza Education in Kenya use SMS and basic mobile phones to deliver educational content, making learning accessible even in areas with limited internet connectivity. This approach recognizes the reality that smartphones and high-speed internet are still luxuries for many African students.</p>

<p>The COVID-19 pandemic further accelerated the adoption of mobile learning platforms. Organizations quickly pivoted to deliver education through WhatsApp, radio broadcasts, and simple mobile applications, demonstrating the resilience and adaptability of African educational systems.</p>

<h2>Challenges and Opportunities Ahead</h2>

<p>While progress is encouraging, significant challenges remain. Infrastructure gaps, particularly in rural areas, continue to limit access to digital education tools. The digital divide also reflects broader socioeconomic inequalities, with urban, affluent students having greater access to digital learning resources.</p>

<p>However, these challenges are spurring innovation. Solar-powered computer labs, offline-capable educational software, and community learning centers are emerging as solutions. The key is ensuring that digital transformation in education is inclusive and reaches the most marginalized communities.</p>

<p>As we look to the future, the integration of artificial intelligence, virtual reality, and other emerging technologies promises to further revolutionize African education. The continent\'s young, tech-savvy population is well-positioned to not just adopt these technologies but to innovate and lead in their development.</p>',
                'featured_image' => '/images/blog/digital-education-africa.jpg',
                'status' => 'published',
                'is_featured' => true,
                'reading_time' => 8,
                'views_count' => 342,
                'likes_count' => 45,
                'shares_count' => 23,
                'published_at' => Carbon::now()->subDays(5),
                'author_id' => $author,
                'organization_id' => $auyvc,
                'blog_category_id' => $technologyCategory,
                'meta_title' => 'Digital Transformation in African Education Systems - AU VLP Blog',
                'meta_description' => 'Discover how digital technologies are revolutionizing education across Africa through mobile learning platforms and innovative educational tools.',
                'meta_keywords' => 'digital education, Africa, mobile learning, educational technology, digital transformation'
            ],
            [
                'title' => 'building successful careers in international development',
                'slug' => 'building-successful-careers-international-development',
                'excerpt' => 'A comprehensive guide for young professionals looking to build meaningful careers in international development, covering essential skills, networking strategies, and career pathways.',
                'content' => '<p>International development offers some of the most rewarding and impactful career opportunities for those passionate about creating positive change in the world. However, breaking into this field and building a successful career requires strategic planning, continuous learning, and a deep understanding of the sector\'s unique challenges and opportunities.</p>

<h2>Understanding the Development Landscape</h2>

<p>The international development sector has evolved significantly over the past decades. Today\'s development professionals work across diverse areas including humanitarian response, sustainable development, climate change, health systems strengthening, education, and economic empowerment. Organizations range from large multilateral institutions like the UN and World Bank to grassroots NGOs and social enterprises.</p>

<p>Success in this field requires more than just good intentions. Modern development work demands technical expertise, cultural competency, and the ability to work effectively in complex, often challenging environments. The sector increasingly values professionals who can demonstrate measurable impact and sustainable outcomes.</p>

<h2>Essential Skills for Development Professionals</h2>

<p>Technical skills vary by specialization, but certain competencies are universally valuable. Project management certification has become almost essential, as development work is inherently project-based. Data analysis and monitoring and evaluation (M&E) skills are increasingly important as donors demand evidence-based programming and measurable results.</p>

<p>Language skills can be a significant differentiator. French, Arabic, Spanish, and Portuguese are particularly valuable given the geographic focus of many development programs. However, don\'t underestimate the importance of local languages—even basic conversational ability can dramatically improve your effectiveness in field positions.</p>

<p>Soft skills are equally important. Cultural sensitivity, adaptability, and resilience are crucial for success in challenging environments. Leadership skills, both formal and informal, will serve you well as you progress in your career. The ability to build relationships across cultural and organizational boundaries is perhaps the most critical skill of all.</p>

<h2>Strategic Career Planning</h2>

<p>Successful development careers rarely follow linear paths. Instead, professionals often move between sectors (humanitarian, development, private sector) and geographic regions, building diverse experience portfolios. Consider your career in phases: early career focused on gaining field experience and technical skills, mid-career emphasizing specialization and leadership roles, and senior career involving strategy, policy influence, and mentoring others.</p>

<p>Geographic experience matters significantly in development careers. Field experience in developing countries, particularly in challenging contexts, is highly valued. However, balance field assignments with headquarters or regional office roles to develop different skill sets and perspectives.</p>

<h2>Networking and Professional Development</h2>

<p>The development sector is surprisingly small and interconnected. Building a strong professional network is essential for career advancement. Join professional associations like the Society for International Development or sector-specific networks. Attend conferences, workshops, and online webinars. Social media, particularly LinkedIn and Twitter, can be powerful networking tools when used strategically.</p>

<p>Continuous learning is non-negotiable in this rapidly evolving field. Stay current with sector trends, emerging challenges, and best practices. Many organizations offer professional development opportunities, and online courses from platforms like Coursera and edX can help you develop specific technical skills.</p>

<p>Remember that building a career in international development is a marathon, not a sprint. Focus on making genuine contributions to the communities and causes you serve, and career advancement will follow naturally.</p>',
                'featured_image' => '/images/blog/international-development-career.jpg',
                'status' => 'published',
                'is_featured' => false,
                'reading_time' => 12,
                'views_count' => 198,
                'likes_count' => 31,
                'shares_count' => 18,
                'published_at' => Carbon::now()->subDays(12),
                'author_id' => $author,
                'organization_id' => null,
                'blog_category_id' => $careerCategory,
                'meta_title' => 'Building Successful Careers in International Development - AU VLP',
                'meta_description' => 'Learn essential strategies for building a meaningful and successful career in international development, from skills development to networking.',
                'meta_keywords' => 'international development careers, development jobs, career advice, professional development'
            ],
            [
                'title' => 'innovative approaches to community-based research in africa',
                'slug' => 'innovative-approaches-community-based-research-africa',
                'excerpt' => 'Examining participatory research methodologies that are empowering African communities to lead their own development initiatives through locally-driven research and evidence generation.',
                'content' => '<p>Community-based research is transforming how we understand and address development challenges across Africa. By placing communities at the center of the research process, these innovative approaches are generating more relevant, culturally appropriate, and actionable insights that drive sustainable change from the ground up.</p>

<h2>The Evolution of Research Partnerships</h2>

<p>Traditional research models often extracted knowledge from communities without meaningful participation in the research design or ownership of findings. Today\'s community-based research represents a fundamental shift toward partnership and co-creation. Communities are no longer just subjects of research but active collaborators in defining research questions, methodologies, and applications of findings.</p>

<p>This shift recognizes that communities possess invaluable indigenous knowledge and lived experiences that formal research methodologies often overlook. When combined with academic rigor, this knowledge produces research that is both scientifically sound and practically relevant to local contexts.</p>

<h2>Participatory Research Methodologies</h2>

<p>Participatory action research (PAR) has emerged as a particularly powerful approach in African contexts. PAR involves community members as co-researchers throughout the entire research cycle, from problem identification to solution implementation. This methodology has been successfully applied to issues ranging from maternal health in rural Ghana to climate adaptation in pastoral communities across East Africa.</p>

<p>Digital tools are expanding the possibilities for community participation in research. Mobile data collection platforms allow community members to gather and analyze data in real-time. WhatsApp groups facilitate ongoing dialogue between researchers and community members. GPS-enabled smartphones enable precise mapping of local resources and challenges.</p>

<p>Photovoice methodology has proven particularly effective in African contexts. Participants document their experiences through photographs and narratives, creating powerful visual stories that communicate research findings to diverse audiences. This approach has been used successfully to advocate for improved urban planning in Lagos and to document the impacts of climate change on fishing communities along Lake Victoria.</p>

<h2>Capacity Building and Knowledge Transfer</h2>

<p>Sustainable community-based research requires significant investment in local capacity building. Training programs that develop research skills within communities ensure that research capabilities remain after external researchers leave. Universities across Africa are increasingly incorporating community engagement components into their curricula, creating the next generation of researchers skilled in participatory methodologies.</p>

<p>Knowledge transfer mechanisms are evolving beyond traditional academic outputs. Community forums, radio programs, and social media campaigns are becoming important venues for sharing research findings. Visual communication tools, including infographics and short videos, make research accessible to diverse audiences regardless of literacy levels.</p>

<h2>Impact and Sustainability</h2>

<p>The impact of community-based research extends beyond knowledge generation to policy influence and social change. Research findings that emerge from communities often carry greater legitimacy with policymakers and development practitioners. When communities own the research process, they are more likely to use findings to advocate for changes that address their priorities.</p>

<p>Several African countries are beginning to institutionalize community-based research approaches within national research systems. South Africa\'s community-based research network has influenced national health policy. Kenya\'s community land rights movement has used participatory mapping to secure tenure rights for thousands of families.</p>

<p>As we look toward the future, technology will continue to expand possibilities for community participation in research. However, the fundamental principle remains constant: the most effective research is conducted with communities, not on them. By embracing participatory approaches, African research can continue to drive locally-relevant solutions to global challenges.</p>',
                'featured_image' => '/images/blog/community-research-africa.jpg',
                'status' => 'published',
                'is_featured' => true,
                'reading_time' => 10,
                'views_count' => 156,
                'likes_count' => 28,
                'shares_count' => 15,
                'published_at' => Carbon::now()->subDays(8),
                'author_id' => $author,
                'organization_id' => $vionet,
                'blog_category_id' => $researchCategory,
                'meta_title' => 'Innovative Community-Based Research Approaches in Africa - AU VLP',
                'meta_description' => 'Explore participatory research methodologies empowering African communities to lead development initiatives through locally-driven research.',
                'meta_keywords' => 'community-based research, participatory research, Africa, development research, community engagement'
            ],
            [
                'title' => 'the power of peer learning in professional development',
                'slug' => 'power-peer-learning-professional-development',
                'excerpt' => 'Discovering how peer-to-peer learning networks are revolutionizing skill development and knowledge sharing among development professionals across Africa.',
                'content' => '<p>In an era of rapid change and increasing complexity in the development sector, traditional approaches to professional development are being complemented and sometimes replaced by more dynamic, peer-driven learning models. Across Africa, development professionals are discovering that some of their most valuable learning comes not from formal training programs, but from their peers who face similar challenges and opportunities.</p>

<h2>The Peer Learning Revolution</h2>

<p>Peer learning represents a shift from hierarchical knowledge transfer to collaborative knowledge creation. Instead of relying solely on expert-led training, professionals are forming networks where experience, insights, and solutions are shared laterally among colleagues at similar career levels or across different specializations.</p>

<p>This approach is particularly relevant in the African development context, where professionals often work in resource-constrained environments with limited access to formal training opportunities. Peer learning networks provide a cost-effective way to access diverse perspectives and practical solutions to common challenges.</p>

<h2>Digital Platforms Enabling Connection</h2>

<p>Technology has dramatically expanded the possibilities for peer learning. WhatsApp groups have become informal universities for development professionals, with specialized groups for topics like M&E practitioners, grant writers, or country-specific development issues. These platforms facilitate real-time problem-solving and resource sharing across geographic boundaries.</p>

<p>More structured online platforms are emerging specifically for professional peer learning. Communities of practice hosted on platforms like Slack or Discord allow for more organized discussions, resource libraries, and mentorship matching. Video conferencing has enabled virtual meetups and learning sessions that bring together professionals from across the continent.</p>

<p>LinkedIn has become an unexpected hub for peer learning, with development professionals sharing insights, asking questions, and engaging in discussions about sector trends and challenges. The platform\'s article and post features allow practitioners to share their experiences and learn from others\' successes and failures.</p>

<h2>Structured Peer Learning Models</h2>

<p>While informal peer learning is valuable, structured approaches can maximize impact. Peer coaching circles, where small groups of professionals meet regularly to discuss challenges and provide mutual support, have proven particularly effective. These circles provide accountability, diverse perspectives, and emotional support that are often missing from traditional professional development.</p>

<p>Action learning sets take peer learning a step further by focusing on real workplace challenges. Participants work together to analyze problems, generate solutions, and implement changes, learning through action and reflection. This approach has been successfully used to address complex organizational challenges in development organizations across Africa.</p>

<p>Mentorship circles flip the traditional one-to-one mentoring model by creating groups where participants both give and receive mentorship depending on the topic or challenge being discussed. This recognizes that everyone has valuable experience to share, regardless of their career level.</p>

<h2>Measuring Impact and Sustainability</h2>

<p>The impact of peer learning extends beyond individual professional development to organizational and sector-wide improvements. Organizations that encourage peer learning often see increased employee engagement, better knowledge retention, and more innovative problem-solving approaches.</p>

<p>However, sustaining peer learning networks requires intentional effort. Successful networks often have champions who facilitate discussions, organize events, and maintain momentum. Clear guidelines and expectations help ensure that participation remains constructive and inclusive.</p>

<p>The future of professional development in the development sector will likely be hybrid, combining formal training with peer learning opportunities. Organizations that recognize and support peer learning are likely to have more engaged, skilled, and innovative staff members who can adapt quickly to changing sector demands.</p>',
                'featured_image' => '/images/blog/peer-learning-network.jpg',
                'status' => 'published',
                'is_featured' => false,
                'reading_time' => 7,
                'views_count' => 89,
                'likes_count' => 19,
                'shares_count' => 12,
                'published_at' => Carbon::now()->subDays(15),
                'author_id' => $author,
                'organization_id' => null,
                'blog_category_id' => $educationCategory,
                'meta_title' => 'The Power of Peer Learning in Professional Development - AU VLP',
                'meta_description' => 'Learn how peer-to-peer learning networks are transforming professional development for development practitioners across Africa.',
                'meta_keywords' => 'peer learning, professional development, networking, skills development, collaborative learning'
            ],
            [
                'title' => 'spotlight: young innovators changing africa through technology',
                'slug' => 'spotlight-young-innovators-changing-africa-technology',
                'excerpt' => 'Meet the young African entrepreneurs and innovators who are using technology to solve local challenges and create opportunities for their communities.',
                'content' => '<p>Across Africa, a new generation of young innovators is harnessing technology to address local challenges and create opportunities for their communities. From fintech solutions in Nigeria to agtech innovations in Kenya, these young entrepreneurs are not just building businesses—they\'re building the future of the continent.</p>

<h2>The Rise of Africa\'s Tech Ecosystem</h2>

<p>Africa\'s tech ecosystem has experienced explosive growth over the past decade. Cities like Lagos, Nairobi, Cape Town, and Accra have emerged as major tech hubs, attracting investment and talent from around the world. However, the most exciting developments are often happening in smaller cities and rural areas, where young innovators are creating solutions tailored to local needs.</p>

<p>What sets African tech innovation apart is its focus on solving real, immediate problems. Unlike Silicon Valley\'s often theoretical innovations, African tech solutions address fundamental challenges like access to financial services, healthcare delivery, education quality, and agricultural productivity.</p>

<h2>Fintech: Democratizing Financial Services</h2>

<p>Perhaps nowhere is African innovation more evident than in financial technology. Kenya\'s M-Pesa revolutionized mobile money globally, but it\'s just the beginning. Young entrepreneurs across the continent are building on this foundation to create sophisticated financial ecosystems.</p>

<p>In Nigeria, companies like Flutterwave and Paystack have simplified online payments for businesses and individuals. These platforms have enabled thousands of small businesses to access global markets and have facilitated billions of dollars in transactions. The founders, many of them under 35, have shown that African solutions can compete globally.</p>

<p>Microfinance has been transformed through technology, with platforms like Branch and Tala using mobile data and machine learning to provide instant loans to previously unbanked populations. These innovations have brought millions of Africans into the formal financial system for the first time.</p>

<h2>AgTech: Modernizing Agriculture</h2>

<p>Agriculture employs over 60% of Africa\'s population, making agtech innovations particularly impactful. Young innovators are developing solutions that increase productivity, reduce waste, and connect smallholder farmers to markets.</p>

<p>In Kenya, iCow uses SMS technology to provide farmers with information about livestock management, breeding cycles, and market prices. The platform has reached over 300,000 farmers and has demonstrably increased productivity and incomes. Similar platforms across the continent are providing weather forecasts, pest management advice, and market linkage services.</p>

<p>Drone technology is being adapted for African agricultural contexts, with young entrepreneurs developing affordable drone solutions for crop monitoring, spraying, and mapping. These innovations are making precision agriculture accessible to smallholder farmers who previously had no access to such technologies.</p>

<h2>HealthTech: Expanding Access to Healthcare</h2>

<p>Healthcare delivery across Africa faces significant challenges, but young innovators are developing creative solutions. Telemedicine platforms are connecting patients in remote areas with specialists in urban centers. Mobile health apps are providing health information and medication reminders to populations with limited healthcare access.</p>

<p>In Ghana, mPharma has created a network that helps pharmacies manage inventory and provides patients with access to affordable medications. The platform uses data analytics to predict demand and optimize supply chains, reducing medication costs and improving availability.</p>

<p>Diagnostic technologies are being adapted for resource-constrained settings. Young entrepreneurs are developing low-cost diagnostic tools that can operate without electricity or sophisticated laboratory facilities, making healthcare more accessible in rural areas.</p>

<h2>EdTech: Transforming Education</h2>

<p>Education technology is addressing both access and quality challenges across Africa. Platforms like Eneza Education use basic mobile phones to deliver educational content, while more sophisticated platforms provide interactive learning experiences for students with smartphone access.</p>

<p>Virtual reality and augmented reality applications are being developed specifically for African contexts, allowing students to take virtual field trips to historical sites or explore scientific concepts through immersive experiences. These innovations are particularly impactful in resource-constrained schools.</p>

<h2>Supporting the Next Generation</h2>

<p>The success of these young innovators is creating a virtuous cycle. Successful entrepreneurs are becoming mentors and investors for the next generation. Incubators and accelerators across the continent are providing support for early-stage startups. Government policies are increasingly supportive of innovation and entrepreneurship.</p>

<p>However, challenges remain. Access to funding, particularly for female entrepreneurs, continues to be a barrier. Infrastructure limitations can constrain the reach of technological solutions. Brain drain remains a concern as successful entrepreneurs are recruited to opportunities outside Africa.</p>

<p>Despite these challenges, the trajectory is clear: young African innovators are not just consumers of technology but creators and leaders in global innovation. Their solutions, rooted in local needs and contexts, offer lessons for innovators worldwide about the power of technology to create meaningful change.</p>',
                'featured_image' => '/images/blog/young-african-innovators.jpg',
                'status' => 'published',
                'is_featured' => true,
                'reading_time' => 11,
                'views_count' => 267,
                'likes_count' => 52,
                'shares_count' => 34,
                'published_at' => Carbon::now()->subDays(3),
                'author_id' => $author,
                'organization_id' => null,
                'blog_category_id' => $communityCategory,
                'meta_title' => 'Young African Innovators Changing the Continent Through Technology',
                'meta_description' => 'Discover how young African entrepreneurs are using technology to solve local challenges and create opportunities across the continent.',
                'meta_keywords' => 'African innovation, technology, entrepreneurship, fintech, agtech, healthtech, edtech, young entrepreneurs'
            ]
        ];

        foreach ($blogs as $blog) {
            Blog::create($blog);
        }
    }
}