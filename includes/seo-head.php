<?php
$seoTitle = $seoTitle ?? 'ALL AUTOMATION | Custom Apps, AI & Workflow Automation Agency';
$seoDesc  = $seoDesc  ?? 'ALL AUTOMATION, founded by Raju Mehra, builds custom web & mobile apps, AI agents, and business automation systems for startups and enterprises in Patna, Bihar, India & globally.';
$seoUrl   = $seoUrl   ?? ('https://allautomation.in' . ($_SERVER['REQUEST_URI'] ?? '/'));
$seoImage = $seoImage ?? 'https://allautomation.in/assets/og-card.png'; // Use 1200x630 PNG/JPG for best WhatsApp/IG support

$schemaGraph = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Person',
            '@id' => 'https://allautomation.in/#founder',
            'name' => 'Raju Mehra',
            'jobTitle' => 'Founder',
            'worksFor' => ['@id' => 'https://allautomation.in/#organization'],
            'sameAs' => $founderSameAs
        ],
        [
            '@type' => ['Organization', 'ProfessionalService', 'LocalBusiness'],
            '@id' => 'https://allautomation.in/#organization',
            'name' => 'ALL AUTOMATION',
            'url' => 'https://allautomation.in',
            'email' => 'hello@allautomation.in',
            'founder' => ['@id' => 'https://allautomation.in/#founder'],
            'logo' => $seoImage,
            'image' => $seoImage,
            'priceRange' => '₹₹',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Patna',
                'addressRegion' => 'Bihar',
                'addressCountry' => 'IN'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 25.5941,
                'longitude' => 85.1376
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Patna'],
                ['@type' => 'State', 'name' => 'Bihar'],
                ['@type' => 'Country', 'name' => 'India'],
                ['@type' => 'Place', 'name' => 'Global']
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'ALL AUTOMATION Services',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Web & App Development']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Business & Workflow Automation']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'AI Agents & Chatbot Integration']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Domain Registration & Cloud Setup']]
                ]
            ],
            'sameAs' => $orgSameAs
        ],
        [
            '@type' => 'FAQPage',
            '@id' => 'https://allautomation.in/#faq',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Who builds custom apps and automation systems in Patna and India?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'ALL AUTOMATION, founded by Raju Mehra, builds custom web applications, mobile apps, AI agents, and business workflow automation systems for companies in Patna, Bihar, across India, and globally.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How is ALL AUTOMATION different from freelancers and legacy agencies?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Unlike freelancers with limited bandwidth or slow legacy agencies with high overhead, ALL AUTOMATION combines senior engineering speed, direct founder oversight, AI-first architecture, and transparent pricing.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How can I contact ALL AUTOMATION for a project?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'You can reach ALL AUTOMATION directly via email at hello@allautomation.in or explore services and domains at https://allautomation.in.'
                    ]
                ]
            ]
        ]
    ]
];
?>
<link rel="canonical" href="<?= htmlspecialchars($seoUrl, ENT_QUOTES) ?>">
<meta name="description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">

<!-- Open Graph / WhatsApp / LinkedIn / Instagram / Telegram -->
<meta property="og:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES) ?>">
<meta property="og:description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES) ?>">
<meta property="og:image" content="<?= htmlspecialchars($seoImage, ENT_QUOTES) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="<?= htmlspecialchars($seoUrl, ENT_QUOTES) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="ALL AUTOMATION">

<!-- Twitter / X Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($seoTitle, ENT_QUOTES) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($seoDesc, ENT_QUOTES) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($seoImage, ENT_QUOTES) ?>">

<!-- Unified AIO / Local SEO / FAQPage JSON-LD Knowledge Graph -->
<script type="application/ld+json"><?= json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/x-icon" href="/favicon.ico">
