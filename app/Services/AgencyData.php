<?php

namespace App\Services;

class AgencyData
{
    /**
     * Get all 15 digital marketing services.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        return [
            [
                'slug' => 'seo',
                'title' => 'Search Engine Optimization (SEO)',
                'short_title' => 'SEO Services',
                'category' => 'Organic Growth',
                'icon' => 'bi-search',
                'hero_headline' => 'Search Engine Optimization (SEO) Built for Sustainable Organic Growth',
                'hero_subtitle' => 'Improve your search visibility, attract high-intent organic traffic, and turn searchers into qualified business enquiries.',
                'meta_title' => 'Search Engine Optimization (SEO) Services | Digital Daur',
                'meta_description' => 'Partner with Digital Daur for technical SEO, on-page optimization, and content-led search strategies that help your business rank and generate qualified leads.',
                'meta_keywords' => 'SEO Services, Search Engine Optimization Agency, Technical SEO, On-Page SEO, Digital Daur',
                'intro' => 'Search Engine Optimization is the foundation of long-term digital visibility. At Digital Daur, we combine technical site health, search-intent keyword mapping, and authoritative content to help your website connect with customers actively looking for your products or services.',
                'why_it_matters' => 'Paid ads stop delivering the moment you pause your budget. A well-structured SEO strategy builds compounding organic visibility, lowers your customer acquisition cost over time, and establishes credibility with both users and search engines.',
                'process' => [
                    ['title' => 'Technical & Content Audit', 'desc' => 'We inspect crawlability, Core Web Vitals, indexing, broken links, and existing keyword rankings.'],
                    ['title' => 'Keyword & Competitor Research', 'desc' => 'We map high-intent commercial and informational keywords aligned with your business goals.'],
                    ['title' => 'On-Page & Schema Optimization', 'desc' => 'We refine titles, meta descriptions, headings, internal links, and structured data markup.'],
                    ['title' => 'Authority & Reporting', 'desc' => 'We build relevant editorial content, earn quality mentions, and share transparent monthly progress.'],
                ],
                'benefits' => [
                    'Higher visibility for commercial and local search queries',
                    'Better website speed, mobile usability, and crawl efficiency',
                    'Qualified organic traffic that converts into enquiries',
                    'Clear, jargon-free monthly reporting on rankings and leads',
                ],
                'deliverables' => [
                    'Comprehensive Technical SEO Audit',
                    'Keyword Mapping & Content Plan',
                    'On-Page & Meta Tag Optimization',
                    'Schema Markup Implementation',
                    'Monthly Performance & Traffic Report',
                ],
                'industries' => ['Startups', 'E-commerce', 'Healthcare', 'Real Estate', 'Educational Institutions', 'B2B & Corporate'],
                'faqs' => [
                    ['q' => 'How long does SEO take to show measurable results?', 'a' => 'SEO is a compounding channel. Technical fixes and on-page improvements often show early movement within 6–12 weeks, while competitive keywords typically require 4–6 months of consistent effort.'],
                    ['q' => 'Do you guarantee #1 rankings on Google?', 'a' => 'No ethical SEO agency can guarantee a specific ranking position because search algorithms are controlled by Google. We focus on proven best practices, technical excellence, and measurable traffic and lead growth.'],
                    ['q' => 'Do you work with businesses outside Lucknow?', 'a' => 'Yes. While we are based in Lucknow, we serve clients across India and international markets.'],
                ],
                'related_slugs' => ['local-seo', 'content-marketing', 'google-business-profile-optimization'],
            ],
            [
                'slug' => 'local-seo',
                'title' => 'Local SEO',
                'short_title' => 'Local SEO',
                'category' => 'Organic Growth',
                'icon' => 'bi-geo-alt',
                'hero_headline' => 'Local SEO Services to Capture Nearby Customers',
                'hero_subtitle' => 'Show up when local customers search for your services on Google Search and Google Maps.',
                'meta_title' => 'Local SEO Services | Digital Daur',
                'meta_description' => 'Attract nearby customers with Digital Daur Local SEO services. We optimize your local citations, NAP consistency, and location pages.',
                'meta_keywords' => 'Local SEO, Google Maps SEO, Local Search Marketing, Digital Daur',
                'intro' => 'When customers search for services "near me" or in a specific city, local search visibility determines who gets the call. Digital Daur helps local businesses strengthen their regional presence across search engines and directories.',
                'why_it_matters' => 'Local searches carry some of the highest purchase intent. Appearing in local map packs and city-specific results drives phone calls, store visits, and direct enquiries.',
                'process' => [
                    ['title' => 'Local Presence Audit', 'desc' => 'We review your current local rankings, directory listings, and NAP (Name, Address, Phone) consistency.'],
                    ['title' => 'Location & Service Page Optimization', 'desc' => 'We optimize your website pages with genuine local keywords and LocalBusiness schema.'],
                    ['title' => 'Citation & Review Strategy', 'desc' => 'We clean up inconsistent listings and help you build a steady stream of authentic customer reviews.'],
                    ['title' => 'Local Performance Tracking', 'desc' => 'We monitor calls, direction requests, and local keyword visibility.'],
                ],
                'benefits' => [
                    'Stronger visibility in Google Maps and local pack results',
                    'Consistent business information across major directories',
                    'More inbound phone calls and local enquiries',
                    'Higher trust through structured review management',
                ],
                'deliverables' => [
                    'NAP Consistency & Citation Audit',
                    'LocalBusiness Schema Setup',
                    'Location-Focused On-Page SEO',
                    'Review Generation Guidance',
                ],
                'industries' => ['Healthcare Clinics', 'Real Estate', 'Restaurants & Retail', 'Educational Institutes', 'Home Services'],
                'faqs' => [
                    ['q' => 'What is the difference between SEO and Local SEO?', 'a' => 'Traditional SEO targets broader regional, national, or global searches, while Local SEO focuses on geographically specific queries and Google Maps visibility.'],
                    ['q' => 'Do I need a physical office for Local SEO?', 'a' => 'You need a genuine business address or verified service area. We never create fake office locations.'],
                ],
                'related_slugs' => ['google-business-profile-optimization', 'seo', 'google-ads-ppc'],
            ],
            [
                'slug' => 'social-media-marketing',
                'title' => 'Social Media Marketing (SMM)',
                'short_title' => 'Social Media Marketing',
                'category' => 'Brand & Engagement',
                'icon' => 'bi-share',
                'hero_headline' => 'Social Media Marketing That Builds Trust and Drives Engagement',
                'hero_subtitle' => 'Consistent, creative, and audience-focused social media management across Instagram, Facebook, LinkedIn, and YouTube.',
                'meta_title' => 'Social Media Marketing (SMM) Agency | Digital Daur',
                'meta_description' => 'Grow your brand presence and engage your audience with Digital Daur Social Media Marketing services.',
                'meta_keywords' => 'Social Media Marketing, SMM Agency, Instagram Marketing, LinkedIn Marketing, Digital Daur',
                'intro' => 'Your audience spends hours every day on social platforms. Digital Daur helps you show up with a clear brand voice, engaging visuals, and consistent storytelling that turns followers into customers.',
                'why_it_matters' => 'A dormant or inconsistent social profile hurts brand credibility. Active, strategic social media marketing keeps your business top-of-mind and supports both organic and paid growth.',
                'process' => [
                    ['title' => 'Audience & Channel Strategy', 'desc' => 'We identify where your ideal customers spend time and define content pillars for each platform.'],
                    ['title' => 'Content Calendar & Creative Production', 'desc' => 'We plan monthly calendars with carousels, reels, graphics, and persuasive captions.'],
                    ['title' => 'Publishing & Community Management', 'desc' => 'We schedule posts at optimal times and engage with comments and messages.'],
                    ['title' => 'Analytics & Refinement', 'desc' => 'We track reach, engagement, and profile clicks to refine what works best.'],
                ],
                'benefits' => [
                    'Consistent, professional brand presence across key platforms',
                    'Higher audience engagement and brand recall',
                    'Seamless alignment with paid social campaigns',
                    'Monthly content calendars for easy approval',
                ],
                'deliverables' => [
                    'Monthly Social Media Content Calendar',
                    'Custom Branded Graphics & Carousels',
                    'Short-Form Video / Reels Coordination',
                    'Monthly Engagement & Growth Report',
                ],
                'industries' => ['E-commerce', 'Personal Brands', 'Healthcare', 'Real Estate', 'Startups', 'Hospitality'],
                'faqs' => [
                    ['q' => 'Which social media platforms should my business focus on?', 'a' => 'It depends on your audience. B2B brands often see strong results on LinkedIn, while consumer, lifestyle, and local brands thrive on Instagram, Facebook, and YouTube.'],
                    ['q' => 'Do you handle both content creation and posting?', 'a' => 'Yes, we manage strategy, design, copywriting, scheduling, and performance reporting.'],
                ],
                'related_slugs' => ['facebook-instagram-ads', 'video-editing-reels-marketing', 'graphic-design-branding'],
            ],
            [
                'slug' => 'google-ads-ppc',
                'title' => 'Google Ads / PPC Advertising',
                'short_title' => 'Google Ads & PPC',
                'category' => 'Performance Marketing',
                'icon' => 'bi-bullseye',
                'hero_headline' => 'Google Ads & PPC Campaigns Engineered for Qualified Leads',
                'hero_subtitle' => 'Reach high-intent buyers at the exact moment they search for your products or services.',
                'meta_title' => 'Google Ads & PPC Management Services | Digital Daur',
                'meta_description' => 'Maximize your ad spend with Digital Daur Google Ads management. Search, Display, Shopping, and YouTube campaigns built for ROI.',
                'meta_keywords' => 'Google Ads Agency, PPC Management, Search Ads, Performance Marketing, Digital Daur',
                'intro' => 'Google Ads puts your business in front of customers who are actively searching for a solution right now. Digital Daur structures, manages, and optimizes your PPC campaigns to minimize wasted spend and maximize qualified enquiries.',
                'why_it_matters' => 'Without proper keyword matching, negative keywords, and conversion tracking, paid search budgets disappear quickly. Strategic PPC management ensures every click has a clear path to conversion.',
                'process' => [
                    ['title' => 'Account & Funnel Audit', 'desc' => 'We review your target margins, landing pages, and historical ad data.'],
                    ['title' => 'Campaign & Keyword Architecture', 'desc' => 'We build tightly themed ad groups with high-intent keywords and negative keyword lists.'],
                    ['title' => 'Ad Copy & Conversion Tracking', 'desc' => 'We write compelling ad copy and set up accurate GA4 and Google Ads conversion tracking.'],
                    ['title' => 'Continuous Bid & Landing Page Optimization', 'desc' => 'We refine bids, pause underperforming terms, and test ad variations weekly.'],
                ],
                'benefits' => [
                    'Immediate visibility for high-intent search queries',
                    'Full control over daily budgets and geographic targeting',
                    'Transparent cost-per-lead and conversion tracking',
                    'Reduced wasted spend through active negative keyword management',
                ],
                'deliverables' => [
                    'Search, Display, or Shopping Campaign Setup',
                    'Keyword & Negative Keyword Research',
                    'Conversion Tracking (GA4 & Tag Manager)',
                    'Weekly Optimization & Monthly ROI Report',
                ],
                'industries' => ['Healthcare', 'Real Estate', 'E-commerce', 'B2B Services', 'Education', 'Local Businesses'],
                'faqs' => [
                    ['q' => 'What budget do I need to start Google Ads?', 'a' => 'We recommend starting with a budget that allows enough daily clicks to gather meaningful data, tailored to your industry competition and target geography.'],
                    ['q' => 'Do I pay Google directly for ad spend?', 'a' => 'Yes, your ad spend goes directly to your Google Ads account, and our management fee is separate and transparent.'],
                ],
                'related_slugs' => ['facebook-instagram-ads', 'lead-generation', 'website-design-development'],
            ],
            [
                'slug' => 'facebook-instagram-ads',
                'title' => 'Facebook & Instagram Ads',
                'short_title' => 'Meta Ads',
                'category' => 'Performance Marketing',
                'icon' => 'bi-megaphone',
                'hero_headline' => 'Facebook & Instagram Ads That Turn Attention Into Action',
                'hero_subtitle' => 'Full-funnel Meta advertising combining scroll-stopping creatives with precise audience targeting.',
                'meta_title' => 'Facebook & Instagram Ads Agency | Digital Daur',
                'meta_description' => 'Scale your leads and e-commerce sales with Digital Daur Facebook and Instagram Ads management.',
                'meta_keywords' => 'Facebook Ads, Instagram Ads, Meta Ads Agency, Social Media Advertising, Digital Daur',
                'intro' => 'Meta platforms offer unmatched audience reach and visual storytelling. Digital Daur designs and manages Facebook and Instagram ad campaigns that capture attention, nurture interest, and drive measurable leads or online sales.',
                'why_it_matters' => 'Great targeting alone is no longer enough—creative quality and funnel structure drive Meta Ads performance. We pair data-backed audience testing with high-converting ad creatives.',
                'process' => [
                    ['title' => 'Offer & Audience Mapping', 'desc' => 'We define your core offer, customer pain points, and target audience segments.'],
                    ['title' => 'Creative & Copy Development', 'desc' => 'We craft static ads, carousels, and short-form video hooks designed for mobile feeds.'],
                    ['title' => 'Pixel & CAPI Tracking Setup', 'desc' => 'We ensure accurate event tracking for leads, purchases, and retargeting.'],
                    ['title' => 'Testing & Scaling', 'desc' => 'We test creatives systematically and scale winning ad sets.'],
                ],
                'benefits' => [
                    'Cost-effective lead generation and brand awareness',
                    'Retargeting campaigns to recover lost website visitors',
                    'Custom creatives tailored for Reels, Stories, and Feeds',
                    'Clear reporting on Cost Per Lead (CPL) and ROAS',
                ],
                'deliverables' => [
                    'Meta Ads Manager Campaign Setup',
                    'Audience & Retargeting Funnel',
                    'Ad Creative & Copy Variations',
                    'Pixel / Conversion API Verification',
                ],
                'industries' => ['E-commerce', 'Real Estate', 'Healthcare', 'Startups', 'Personal Brands', 'Local Businesses'],
                'faqs' => [
                    ['q' => 'Should I use Lead Forms or send traffic to my website?', 'a' => 'Instant Lead Forms work well for quick volume, while website landing pages often yield higher lead intent. We test both to see what delivers better quality for your business.'],
                    ['q' => 'Do you design the ad creatives?', 'a' => 'Yes, our team designs ad graphics and coordinates video/reels creatives as part of campaign management.'],
                ],
                'related_slugs' => ['google-ads-ppc', 'social-media-marketing', 'video-editing-reels-marketing'],
            ],
            [
                'slug' => 'website-design-development',
                'title' => 'Website Design & Development',
                'short_title' => 'Website Design',
                'category' => 'Web & Conversion',
                'icon' => 'bi-laptop',
                'hero_headline' => 'Conversion-Focused Website Design & Development',
                'hero_subtitle' => 'Fast, mobile-first, SEO-ready websites built to turn visitors into enquiries and customers.',
                'meta_title' => 'Website Design & Development Agency | Digital Daur',
                'meta_description' => 'Get a modern, fast, and SEO-friendly business website or landing page from Digital Daur. Designed for user experience and lead generation.',
                'meta_keywords' => 'Website Design, Web Development Agency, Business Website, Landing Page Design, Digital Daur',
                'intro' => 'Your website is your 24/7 salesperson. Digital Daur designs and develops clean, fast, and responsive websites engineered around user experience, search engine best practices, and clear conversion paths.',
                'why_it_matters' => 'Slow, cluttered, or outdated websites cost you credibility and ad spend. A well-structured website improves both organic rankings and paid campaign conversion rates.',
                'process' => [
                    ['title' => 'Discovery & Sitemap Planning', 'desc' => 'We map your pages, user journeys, and conversion goals.'],
                    ['title' => 'UI/UX Design', 'desc' => 'We design clean, modern layouts with clear typography and intuitive navigation.'],
                    ['title' => 'Responsive Development & SEO Setup', 'desc' => 'We build fast-loading pages with clean code, meta tags, and schema markup.'],
                    ['title' => 'Testing & Launch', 'desc' => 'We test forms, mobile responsiveness, and Core Web Vitals before going live.'],
                ],
                'benefits' => [
                    'Mobile-first, responsive design across all devices',
                    'Clean architecture optimized for Core Web Vitals and SEO',
                    'Clear call-to-action placement and lead capture forms',
                    'Easy-to-manage structure for future growth',
                ],
                'deliverables' => [
                    'Custom UI/UX Design',
                    'Responsive Frontend & Backend Build',
                    'On-Page SEO & Speed Optimization',
                    'Lead Form & Analytics Integration',
                ],
                'industries' => ['Startups', 'Corporate', 'Healthcare', 'Real Estate', 'E-commerce', 'Personal Brands'],
                'faqs' => [
                    ['q' => 'Will my website be mobile-friendly and SEO-ready?', 'a' => 'Yes. Every website we build is responsive, fast-loading, and structured with proper headings, meta tags, and clean URLs.'],
                    ['q' => 'Can you redesign an existing website?', 'a' => 'Yes, we regularly transform outdated websites into modern, conversion-focused platforms while preserving existing SEO value.'],
                ],
                'related_slugs' => ['seo', 'lead-generation', 'ecommerce-digital-marketing'],
            ],
            [
                'slug' => 'content-marketing',
                'title' => 'Content Marketing',
                'short_title' => 'Content Marketing',
                'category' => 'Organic Growth',
                'icon' => 'bi-file-earmark-text',
                'hero_headline' => 'Content Marketing That Educates, Ranks, and Converts',
                'hero_subtitle' => 'Strategic blogs, website copy, and thought-leadership content written for real people and search engines.',
                'meta_title' => 'Content Marketing Services | Digital Daur',
                'meta_description' => 'Build authority and organic traffic with Digital Daur content marketing services. SEO blogs, website copywriting, and content strategy.',
                'meta_keywords' => 'Content Marketing, SEO Copywriting, Blog Writing Services, Digital Daur',
                'intro' => 'Great marketing starts with clear communication. Digital Daur creates well-researched, human-written content that answers your customers’ questions, strengthens your SEO, and guides readers toward taking action.',
                'why_it_matters' => 'Generic or thin content fails to rank and fails to persuade. Thoughtful content builds lasting brand authority and supports every stage of the buyer journey.',
                'process' => [
                    ['title' => 'Content Audit & Topic Clustering', 'desc' => 'We identify content gaps and build topic clusters around your core services.'],
                    ['title' => 'Editorial Planning', 'desc' => 'We create a monthly publishing roadmap aligned with search demand.'],
                    ['title' => 'Writing & SEO Structuring', 'desc' => 'We write clear, engaging copy with proper headings, internal links, and FAQs.'],
                    ['title' => 'Distribution & Performance Review', 'desc' => 'We track organic impressions, time on page, and assisted conversions.'],
                ],
                'benefits' => [
                    '100% original, human-written, brand-aligned content',
                    'Stronger topical authority for SEO',
                    'Clearer messaging across landing pages and blogs',
                    'Reusable assets for email and social media',
                ],
                'deliverables' => [
                    'Content Strategy & Topic Clusters',
                    'SEO Blog Articles & Guides',
                    'Website & Landing Page Copywriting',
                    'Internal Linking & FAQ Structuring',
                ],
                'industries' => ['B2B & SaaS', 'Healthcare', 'Education', 'Real Estate', 'E-commerce'],
                'faqs' => [
                    ['q' => 'How often should we publish blog content?', 'a' => 'Consistency matters more than volume. Publishing 2 to 4 well-researched, high-value articles per month is a strong starting point for most businesses.'],
                    ['q' => 'Do you write website copy as well as blogs?', 'a' => 'Yes, we write homepage copy, service pages, landing pages, case studies, and blog articles.'],
                ],
                'related_slugs' => ['seo', 'social-media-marketing', 'email-marketing'],
            ],
            [
                'slug' => 'graphic-design-branding',
                'title' => 'Graphic Design & Branding',
                'short_title' => 'Branding & Design',
                'category' => 'Brand & Engagement',
                'icon' => 'bi-palette',
                'hero_headline' => 'Graphic Design & Branding That Makes Your Business Memorable',
                'hero_subtitle' => 'Cohesive visual identities, ad creatives, and brand collateral that command trust.',
                'meta_title' => 'Graphic Design & Branding Services | Digital Daur',
                'meta_description' => 'Elevate your brand with Digital Daur graphic design and branding services. Logos, brand guidelines, social creatives, and marketing collateral.',
                'meta_keywords' => 'Graphic Design, Branding Agency, Logo Design, Ad Creatives, Digital Daur',
                'intro' => 'First impressions happen in seconds. Digital Daur helps businesses establish a cohesive, modern visual identity across their website, social media, and advertising campaigns.',
                'why_it_matters' => 'Consistent, professional design signals reliability and quality. It helps your ads stand out in crowded feeds and makes your brand instantly recognizable.',
                'process' => [
                    ['title' => 'Brand Discovery', 'desc' => 'We understand your positioning, audience, and visual preferences.'],
                    ['title' => 'Visual Direction', 'desc' => 'We define color palettes, typography, and layout systems.'],
                    ['title' => 'Asset Creation', 'desc' => 'We design logos, social templates, pitch decks, and ad creatives.'],
                    ['title' => 'Brand Guidelines', 'desc' => 'We deliver organized source files and usage guidelines.'],
                ],
                'benefits' => [
                    'Consistent visual identity across all digital touchpoints',
                    'Higher click-through rates on social and display ads',
                    'Professional marketing collateral ready for print and web',
                ],
                'deliverables' => [
                    'Logo & Brand Identity Kit',
                    'Social Media & Ad Creative Templates',
                    'Brochures, Pitch Decks & Banners',
                ],
                'industries' => ['Startups', 'E-commerce', 'Corporate', 'Personal Brands', 'Real Estate'],
                'faqs' => [
                    ['q' => 'Do we get editable source files?', 'a' => 'Yes, we provide final print-ready and web-ready formats along with organized source files.'],
                ],
                'related_slugs' => ['social-media-marketing', 'website-design-development', 'video-editing-reels-marketing'],
            ],
            [
                'slug' => 'video-editing-reels-marketing',
                'title' => 'Video Editing & Reels Marketing',
                'short_title' => 'Video & Reels',
                'category' => 'Brand & Engagement',
                'icon' => 'bi-camera-reels',
                'hero_headline' => 'Video Editing & Reels Marketing Built for Modern Attention',
                'hero_subtitle' => 'Engaging short-form reels, YouTube Shorts, and promotional videos that boost reach and engagement.',
                'meta_title' => 'Video Editing & Reels Marketing Services | Digital Daur',
                'meta_description' => 'Grow your reach with Digital Daur video editing and Reels marketing services for Instagram, YouTube Shorts, and paid ads.',
                'meta_keywords' => 'Video Editing, Reels Marketing, Instagram Reels Agency, Short Form Video, Digital Daur',
                'intro' => 'Short-form video is the fastest way to build organic reach and human connection online. Digital Daur turns your raw footage or product clips into crisp, captioned, high-retention Reels and ad videos.',
                'why_it_matters' => 'Platforms prioritize engaging video content. Well-paced editing, strong hooks, and clear captions dramatically improve watch time and conversions.',
                'process' => [
                    ['title' => 'Hook & Script Guidance', 'desc' => 'We help you structure short, punchy video concepts.'],
                    ['title' => 'Editing & Motion Graphics', 'desc' => 'We add clean cuts, captions, sound design, and brand elements.'],
                    ['title' => 'Platform Formatting', 'desc' => 'We export in optimal aspect ratios for Reels, Shorts, and Ads.'],
                ],
                'benefits' => [
                    'Higher organic reach on Instagram, Facebook, and YouTube',
                    'Better-performing video ads for Meta and Google',
                    'Consistent branded look with clean subtitles',
                ],
                'deliverables' => [
                    'Edited Reels & YouTube Shorts',
                    'Dynamic Captions & Motion Graphics',
                    'Ad-Ready Video Variations',
                ],
                'industries' => ['Personal Brands', 'E-commerce', 'Real Estate', 'Healthcare', 'Startups'],
                'faqs' => [
                    ['q' => 'Can I send raw clips recorded on my phone?', 'a' => 'Yes! Most of our clients send smartphone footage, and we handle color correction, audio cleanup, pacing, and captions.'],
                ],
                'related_slugs' => ['social-media-marketing', 'facebook-instagram-ads', 'graphic-design-branding'],
            ],
            [
                'slug' => 'email-marketing',
                'title' => 'Email Marketing',
                'short_title' => 'Email Marketing',
                'category' => 'Retention & Automation',
                'icon' => 'bi-envelope-paper',
                'hero_headline' => 'Email Marketing That Nurtures Leads and Drives Repeat Sales',
                'hero_subtitle' => 'Targeted newsletters, automated drip sequences, and retention campaigns with measurable ROI.',
                'meta_title' => 'Email Marketing Services | Digital Daur',
                'meta_description' => 'Turn subscribers into loyal customers with Digital Daur email marketing and automation services.',
                'meta_keywords' => 'Email Marketing, Email Automation, Newsletter Marketing, Digital Daur',
                'intro' => 'Your email list is an audience you own. Digital Daur designs, writes, and automates email campaigns that welcome new leads, educate prospects, and bring past customers back.',
                'why_it_matters' => 'Most website visitors are not ready to buy on their first visit. Email marketing keeps your brand in their inbox until they are ready to convert.',
                'process' => [
                    ['title' => 'List & Deliverability Setup', 'desc' => 'We configure SPF, DKIM, and DMARC so your emails land in the primary inbox.'],
                    ['title' => 'Segmentation & Automation', 'desc' => 'We build welcome flows, lead nurture sequences, and abandoned-cart reminders.'],
                    ['title' => 'Design & Copywriting', 'desc' => 'We create clean, mobile-friendly emails with clear calls to action.'],
                    ['title' => 'A/B Testing & Reporting', 'desc' => 'We track open rates, click-through rates, and conversions.'],
                ],
                'benefits' => [
                    'Higher customer lifetime value and repeat purchases',
                    'Automated lead nurturing that saves your sales team time',
                    'Improved inbox placement and sender reputation',
                ],
                'deliverables' => [
                    'Email Automation Flows',
                    'Monthly Newsletter Campaigns',
                    'Deliverability & Domain Authentication',
                    'Performance Analytics',
                ],
                'industries' => ['E-commerce', 'B2B', 'Startups', 'Education', 'Healthcare'],
                'faqs' => [
                    ['q' => 'Which email platforms do you work with?', 'a' => 'We work with Mailchimp, Brevo, Klaviyo, HubSpot, and custom SMTP setups.'],
                ],
                'related_slugs' => ['whatsapp-marketing', 'lead-generation', 'content-marketing'],
            ],
            [
                'slug' => 'whatsapp-marketing',
                'title' => 'WhatsApp Marketing',
                'short_title' => 'WhatsApp Marketing',
                'category' => 'Retention & Automation',
                'icon' => 'bi-whatsapp',
                'hero_headline' => 'WhatsApp Marketing for Instant Customer Engagement',
                'hero_subtitle' => 'Connect with opted-in customers through compliant WhatsApp Business API campaigns and automated follow-ups.',
                'meta_title' => 'WhatsApp Marketing Services | Digital Daur',
                'meta_description' => 'Engage leads faster with Digital Daur WhatsApp Business API marketing, broadcast campaigns, and automated follow-ups.',
                'meta_keywords' => 'WhatsApp Marketing, WhatsApp Business API, Lead Follow-up Automation, Digital Daur',
                'intro' => 'In India and many global markets, WhatsApp is where business conversations happen. Digital Daur helps you set up compliant, high-response WhatsApp marketing workflows that turn enquiries into booked calls and orders.',
                'why_it_matters' => 'Fast response times dramatically improve lead conversion. Automated WhatsApp follow-ups ensure no enquiry goes cold.',
                'process' => [
                    ['title' => 'WhatsApp Business API Setup', 'desc' => 'We help structure your official WhatsApp Business profile and templates.'],
                    ['title' => 'Opt-In & Flow Design', 'desc' => 'We design compliant opt-in journeys and automated welcome/follow-up messages.'],
                    ['title' => 'Campaign Execution', 'desc' => 'We run targeted broadcast updates for offers, reminders, and announcements.'],
                ],
                'benefits' => [
                    'Faster lead response and higher enquiry-to-call rates',
                    'Direct, personal communication with opted-in customers',
                    'Seamless integration with website forms and Meta Click-to-WhatsApp ads',
                ],
                'deliverables' => [
                    'WhatsApp Funnel & Template Strategy',
                    'Click-to-WhatsApp Ad Integration',
                    'Automated Follow-Up Sequences',
                ],
                'industries' => ['Real Estate', 'Healthcare', 'Education', 'E-commerce', 'Local Businesses'],
                'faqs' => [
                    ['q' => 'Is WhatsApp marketing compliant?', 'a' => 'Yes, we follow Meta’s official WhatsApp Business policies and focus strictly on opted-in contacts.'],
                ],
                'related_slugs' => ['lead-generation', 'email-marketing', 'facebook-instagram-ads'],
            ],
            [
                'slug' => 'lead-generation',
                'title' => 'Lead Generation',
                'short_title' => 'Lead Generation',
                'category' => 'Performance Marketing',
                'icon' => 'bi-funnel',
                'hero_headline' => 'Predictable Lead Generation Systems for Growing Businesses',
                'hero_subtitle' => 'Combine targeted ads, high-converting landing pages, and fast follow-up to fill your sales pipeline.',
                'meta_title' => 'B2B & B2C Lead Generation Agency | Digital Daur',
                'meta_description' => 'Generate qualified business enquiries with Digital Daur lead generation systems—landing pages, paid ads, and conversion optimization.',
                'meta_keywords' => 'Lead Generation Agency, B2B Lead Generation, Landing Page Optimization, Digital Daur',
                'intro' => 'Traffic without conversions does not grow your business. Digital Daur builds end-to-end lead generation systems that attract your ideal buyers, capture their details, and route qualified enquiries directly to your sales team.',
                'why_it_matters' => 'A structured lead generation funnel gives you predictable pipeline visibility and lowers your cost per acquisition.',
                'process' => [
                    ['title' => 'Offer & ICP Definition', 'desc' => 'We clarify your ideal customer profile and craft an irresistible lead magnet or consultation offer.'],
                    ['title' => 'Landing Page & Form Optimization', 'desc' => 'We build focused landing pages with minimal friction and clear trust signals.'],
                    ['title' => 'Multi-Channel Traffic', 'desc' => 'We drive targeted traffic via Google Ads, Meta Ads, and SEO.'],
                    ['title' => 'Lead Quality Review', 'desc' => 'We track lead-to-sale feedback and refine targeting for better quality.'],
                ],
                'benefits' => [
                    'Consistent flow of qualified business enquiries',
                    'Higher landing page conversion rates',
                    'Clear attribution across channels',
                ],
                'deliverables' => [
                    'Dedicated Lead Capture Landing Page',
                    'Multi-Channel Paid & Organic Funnel',
                    'Conversion & CRM/Email Notification Setup',
                ],
                'industries' => ['Real Estate', 'Healthcare', 'B2B Services', 'Education', 'Startups'],
                'faqs' => [
                    ['q' => 'How do you improve lead quality, not just lead volume?', 'a' => 'We use qualifying form fields, intent-based keywords, clear pricing/service expectations, and continuous feedback loops with your sales team.'],
                ],
                'related_slugs' => ['google-ads-ppc', 'facebook-instagram-ads', 'website-design-development'],
            ],
            [
                'slug' => 'google-business-profile-optimization',
                'title' => 'Google Business Profile Optimization',
                'short_title' => 'GBP Optimization',
                'category' => 'Organic Growth',
                'icon' => 'bi-shop',
                'hero_headline' => 'Google Business Profile Optimization for More Calls & Visits',
                'hero_subtitle' => 'Turn your Google Business Profile into a local lead-generation engine.',
                'meta_title' => 'Google Business Profile Optimization | Digital Daur',
                'meta_description' => 'Optimize your Google Business Profile with Digital Daur. Improve Maps visibility, customer trust, and inbound local calls.',
                'meta_keywords' => 'Google Business Profile Optimization, GMB SEO, Google Maps Marketing, Digital Daur',
                'intro' => 'For local businesses, your Google Business Profile (GBP) is often the first thing customers see—even before your website. Digital Daur optimizes every detail of your profile to maximize visibility and customer action.',
                'why_it_matters' => 'An incomplete or unverified profile loses clicks to competitors. Regular updates, accurate categories, and authentic reviews build immediate trust.',
                'process' => [
                    ['title' => 'Profile Audit & Category Selection', 'desc' => 'We select the most accurate primary and secondary categories and complete all business attributes.'],
                    ['title' => 'Service, Product & Photo Optimization', 'desc' => 'We add structured service descriptions and high-quality genuine business photos.'],
                    ['title' => 'Posts & Q&A Management', 'desc' => 'We publish regular updates and answer common customer questions.'],
                ],
                'benefits' => [
                    'Increased calls, website clicks, and direction requests',
                    'Accurate business hours, services, and contact details',
                    'Stronger local credibility through active profile management',
                ],
                'deliverables' => [
                    'Complete GBP Audit & Optimization',
                    'Service & Product Catalog Setup',
                    'Monthly Google Posts & Review Strategy',
                ],
                'industries' => ['Clinics & Hospitals', 'Restaurants', 'Retail Stores', 'Real Estate Offices', 'Local Services'],
                'faqs' => [
                    ['q' => 'Can you help if my Google Business Profile is suspended?', 'a' => 'We can guide you through compliance checks and reinstatement documentation based on Google’s official guidelines.'],
                ],
                'related_slugs' => ['local-seo', 'seo', 'lead-generation'],
            ],
            [
                'slug' => 'marketing-strategy-consulting',
                'title' => 'Marketing Strategy & Consulting',
                'short_title' => 'Marketing Consulting',
                'category' => 'Strategy',
                'icon' => 'bi-compass',
                'hero_headline' => 'Marketing Strategy & Consulting for Clear, Measurable Growth',
                'hero_subtitle' => 'Get an actionable digital growth roadmap tailored to your budget, market, and business stage.',
                'meta_title' => 'Digital Marketing Strategy & Consulting | Digital Daur',
                'meta_description' => 'Work with Digital Daur senior strategists to build a clear, ROI-focused digital marketing roadmap for your business.',
                'meta_keywords' => 'Digital Marketing Consulting, Marketing Strategy, Growth Roadmap, Digital Daur',
                'intro' => 'Before spending on ads or content, you need a clear plan. Digital Daur partners with founders and marketing teams to audit current performance, prioritize the right channels, and build a practical execution roadmap.',
                'why_it_matters' => 'Spreading a limited budget across too many channels dilutes results. A focused strategy ensures your resources go where they will have the biggest impact.',
                'process' => [
                    ['title' => 'Business & Funnel Assessment', 'desc' => 'We review your unit economics, customer journey, and current analytics.'],
                    ['title' => 'Channel & Budget Prioritization', 'desc' => 'We identify the highest-leverage channels for your goals.'],
                    ['title' => '90-Day Action Plan', 'desc' => 'We deliver a step-by-step execution roadmap with clear KPIs.'],
                ],
                'benefits' => [
                    'Clarity on which marketing channels to prioritize',
                    'Avoidance of costly trial-and-error ad spend',
                    'Actionable 90-day roadmap for your internal team or agency',
                ],
                'deliverables' => [
                    'Comprehensive Digital Audit',
                    '90-Day Growth Roadmap',
                    'KPI & Budget Allocation Framework',
                ],
                'industries' => ['Startups', 'SMEs', 'Corporate', 'E-commerce', 'Personal Brands'],
                'faqs' => [
                    ['q' => 'Can we hire Digital Daur for strategy only, or also execution?', 'a' => 'Both. Some clients use our consulting to guide their in-house team, while others partner with us for full-service execution.'],
                ],
                'related_slugs' => ['seo', 'google-ads-ppc', 'lead-generation'],
            ],
            [
                'slug' => 'ecommerce-digital-marketing',
                'title' => 'E-commerce Digital Marketing',
                'short_title' => 'E-commerce Marketing',
                'category' => 'Performance Marketing',
                'icon' => 'bi-cart-check',
                'hero_headline' => 'E-commerce Digital Marketing Built to Scale Online Sales',
                'hero_subtitle' => 'Drive profitable traffic, optimize product pages, and increase repeat purchases for your online store.',
                'meta_title' => 'E-commerce Digital Marketing Agency | Digital Daur',
                'meta_description' => 'Grow your online store with Digital Daur e-commerce marketing: Google Shopping, Meta Catalog Ads, SEO, and email retention.',
                'meta_keywords' => 'Ecommerce Digital Marketing, Google Shopping Ads, Meta Catalog Ads, Ecommerce SEO, Digital Daur',
                'intro' => 'E-commerce growth requires more than just clicks—it requires a balanced system of customer acquisition, product page conversion, and repeat-purchase retention. Digital Daur helps online stores scale profitably.',
                'why_it_matters' => 'Rising ad costs mean you cannot rely on single-purchase traffic. Combining Shopping Ads, SEO, and email/WhatsApp retention protects your margins.',
                'process' => [
                    ['title' => 'Store & Feed Audit', 'desc' => 'We optimize your product feed, category structure, and checkout flow.'],
                    ['title' => 'Acquisition Campaigns', 'desc' => 'We launch Google Shopping, Performance Max, and Meta Dynamic Product Ads.'],
                    ['title' => 'Retention & CRO', 'desc' => 'We implement cart-recovery emails, WhatsApp reminders, and product page improvements.'],
                ],
                'benefits' => [
                    'Higher Return on Ad Spend (ROAS)',
                    'Improved product page conversion rates',
                    'Increased repeat customer revenue',
                ],
                'deliverables' => [
                    'Google Merchant Center & Shopping Setup',
                    'Meta Dynamic Catalog Campaigns',
                    'E-commerce SEO & Email Retention Flows',
                ],
                'industries' => ['D2C Brands', 'Fashion & Apparel', 'Health & Wellness', 'Home & Lifestyle', 'Electronics'],
                'faqs' => [
                    ['q' => 'Which e-commerce platforms do you support?', 'a' => 'We work with Shopify, WooCommerce, Laravel-based stores, and custom e-commerce websites.'],
                ],
                'related_slugs' => ['google-ads-ppc', 'facebook-instagram-ads', 'email-marketing'],
            ],
        ];
    }

    /**
     * Find a single service by slug.
     */
    public static function findService(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    /**
     * Get related services for a given service.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function relatedServices(array $service): array
    {
        $slugs = $service['related_slugs'] ?? [];
        $all = self::services();

        return array_values(array_filter($all, fn (array $item) => in_array($item['slug'], $slugs, true)));
    }

    /**
     * Get target industries we serve.
     *
     * @return array<int, array<string, string>>
     */
    public static function industries(): array
    {
        return [
            ['name' => 'Startups', 'icon' => 'bi-rocket-takeoff', 'desc' => 'Go-to-market strategy, brand positioning, and agile lead generation to validate and scale fast.'],
            ['name' => 'Small & Medium Businesses', 'icon' => 'bi-building', 'desc' => 'Cost-effective SEO, Google Ads, and social media systems built for steady, measurable ROI.'],
            ['name' => 'Local Businesses', 'icon' => 'bi-geo-alt', 'desc' => 'Local SEO and Google Business Profile optimization to capture nearby high-intent customers.'],
            ['name' => 'E-commerce Businesses', 'icon' => 'bi-bag-check', 'desc' => 'Google Shopping, Meta catalog ads, and retention flows designed to grow online store revenue.'],
            ['name' => 'Educational Institutions', 'icon' => 'bi-mortarboard', 'desc' => 'Enrollment-focused digital campaigns, local search visibility, and inquiry generation for institutions.'],
            ['name' => 'Real Estate Companies', 'icon' => 'bi-houses', 'desc' => 'High-intent property lead generation, landing pages, and targeted local advertising.'],
            ['name' => 'Healthcare Businesses', 'icon' => 'bi-heart-pulse', 'desc' => 'Compliant patient acquisition, local clinic SEO, and reputation management for doctors and hospitals.'],
            ['name' => 'Corporate Companies', 'icon' => 'bi-briefcase', 'desc' => 'B2B authority building, LinkedIn marketing, enterprise SEO, and conversion-focused web presence.'],
            ['name' => 'Personal Brands & Entrepreneurs', 'icon' => 'bi-person-badge', 'desc' => 'Content strategy, Reels marketing, and personal website design to establish industry authority.'],
        ];
    }

    /**
     * Get homepage FAQs.
     *
     * @return array<int, array<string, string>>
     */
    public static function homeFaqs(): array
    {
        return [
            [
                'q' => 'What services does Digital Daur offer?',
                'a' => 'Digital Daur is a full-service digital marketing agency offering SEO, Local SEO, Google Ads (PPC), Facebook & Instagram Ads, Social Media Marketing, Website Design & Development, Content Marketing, Branding, Video & Reels Marketing, Email & WhatsApp Marketing, Lead Generation, and E-commerce Marketing.',
            ],
            [
                'q' => 'Do you work with clients outside Lucknow?',
                'a' => 'Yes. While our office is in Hazratganj, Lucknow, we partner with startups, SMEs, and growing brands across India and international markets.',
            ],
            [
                'q' => 'How do you price your digital marketing packages?',
                'a' => 'Every business has different goals, competition, and channels. We offer Starter, Growth, and Enterprise retainers—request a custom quote so we can recommend the right scope for your budget.',
            ],
            [
                'q' => 'How soon can we start seeing results?',
                'a' => 'Paid advertising (Google Ads and Meta Ads) can start generating traffic and enquiries within days of launch, while SEO and content marketing typically build compounding momentum over 3 to 6 months.',
            ],
            [
                'q' => 'Do you provide transparent reporting?',
                'a' => 'Yes. You receive clear monthly reports covering traffic, leads, ad spend, and next-step recommendations—no vanity metrics or hidden numbers.',
            ],
        ];
    }
}
