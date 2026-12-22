# All Automation — Theme Redesign Handoff Bundle
Repository: https://github.com/Rohitkumarsaw/All-Automation
Stack: PHP + MySQL + Tailwind CSS (CDN) + Custom CSS Variables (`data-theme="dark|light"`)
Note: Database credentials (`config/config.php`) and SMTP/API secrets are intentionally excluded.

## Files Included
- `includes/header.php` (Main navbar, global CSS, light/dark overrides)
- `includes/footer.php` (Footer layout & scripts)
- `includes/admin_header.php` (Admin panel theme & layout)
- `includes/bottom_nav.php` (Mobile bottom navigation)
- `includes/seo-head.php` (Fonts, meta, Tailwind config if any)
- `login.php` (Client login card UI)
- `register.php` (Client registration card UI)
- `forgot-password.php` (Standalone card with theme toggle)
- `reset-password.php` (Standalone card with theme toggle)

---
## File: `includes/seo-head.php`
```php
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

```

---
## File: `includes/header.php`
```php
<?php
if (!isset($PAGE_TITLE)) $PAGE_TITLE = $SITE_NAME . ' — Automation & Custom Web Systems';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE) ?></title>
  <meta name="description" content="Custom websites, workflow automation, AI calling agents, and business dashboards for teams in India.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' };
  </script>
  <link rel="stylesheet" href="/assets/css/style.css?v=1797664087">
    <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="stylesheet" href="/assets/css/premium-dark.css?v=1797667974">
  <link rel="stylesheet" href="/assets/css/premium-light.css?v=1797668056">
<style id="aa-light-contrast-fix">
  /* 1) Light mode: saare dark text classes ko crisp dark banao */
  html:not([data-theme="dark"]):not(.dark) .text-white,
  html[data-theme="light"] .text-white {
    color: #0f172a !important;
  }
  html:not([data-theme="dark"]):not(.dark) .text-slate-100,
  html:not([data-theme="dark"]):not(.dark) .text-slate-200,
  html:not([data-theme="dark"]):not(.dark) .text-slate-300,
  html:not([data-theme="dark"]):not(.dark) .text-slate-400,
  html[data-theme="light"] .text-slate-300,
  html[data-theme="light"] .text-slate-400 {
    color: #334155 !important;
  }

  /* 2) Light mode: koi bhi dark slate/zinc/neutral card ya gradient card ko clean white frosted banao */
  html:not([data-theme="dark"]):not(.dark) [class*="bg-slate-8"],
  html:not([data-theme="dark"]):not(.dark) [class*="bg-slate-9"],
  html:not([data-theme="dark"]):not(.dark) [class*="bg-zinc-9"],
  html:not([data-theme="dark"]):not(.dark) [class*="bg-gray-9"],
  html:not([data-theme="dark"]):not(.dark) [class*="bg-black"],
  html:not([data-theme="dark"]):not(.dark) .bg-white\/5,
  html:not([data-theme="dark"]):not(.dark) .bg-white\/10,
  html[data-theme="light"] [class*="bg-slate-9"],
  html:not([data-theme="dark"]):not(.dark) [class*="from-slate-8"],
  html:not([data-theme="dark"]):not(.dark) [class*="from-slate-9"],
  html:not([data-theme="dark"]):not(.dark) [class*="to-slate-9"],
  html[data-theme="light"] [class*="from-slate-9"],
  html[data-theme="light"] .bg-white\/5 {
    background-color: rgba(255, 255, 255, 0.82) !important;
    background-image: none !important;
    border-color: rgba(15, 23, 42, 0.12) !important;
  }

  html:not([data-theme="dark"]):not(.dark) [class*="border-white/"] {
    border-color: rgba(15, 23, 42, 0.12) !important;
  }

  /* 3) Solid/gradient colored buttons par text white hi rakho */
  html:not([data-theme="dark"]):not(.dark) a[class*="from-"],
  html:not([data-theme="dark"]):not(.dark) button[class*="from-"],
  html:not([data-theme="dark"]):not(.dark) a[class*="bg-violet"],
  html:not([data-theme="dark"]):not(.dark) a[class*="bg-purple"],
  html:not([data-theme="dark"]):not(.dark) a[class*="bg-cyan"],
  html:not([data-theme="dark"]):not(.dark) a[class*="bg-sky"],
  html:not([data-theme="dark"]):not(.dark) a[class*="bg-blue"],
  html:not([data-theme="dark"]):not(.dark) button[class*="bg-violet"],
  html:not([data-theme="dark"]):not(.dark) button[class*="bg-purple"],
  html:not([data-theme="dark"]):not(.dark) button[class*="bg-cyan"],
  html:not([data-theme="dark"]):not(.dark) button[class*="bg-sky"],
  html:not([data-theme="dark"]):not(.dark) button[class*="bg-blue"] {
    color: #ffffff !important;
  }

  /* Light mode: light cyan/sky badge text ko crisp dark cyan banao */
  html:not([data-theme="dark"]):not(.dark) .text-cyan-200,
  html:not([data-theme="dark"]):not(.dark) .text-cyan-300,
  html:not([data-theme="dark"]):not(.dark) .text-cyan-400,
  html[data-theme="light"] .text-cyan-300,
  html[data-theme="light"] .text-cyan-400 {
    color: #0e7490 !important;
  }
  html:not([data-theme="dark"]):not(.dark) .text-sky-300,
  html:not([data-theme="dark"]):not(.dark) .text-sky-400,
  html[data-theme="light"] .text-sky-300,
  html[data-theme="light"] .text-sky-400 {
    color: #0369a1 !important;
  }
</style>
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<header class="sticky top-0 z-50 px-3 sm:px-6 pt-3">
  <div class="max-w-7xl mx-auto liquid-glass rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
    <a href="/index.php" class="flex items-center gap-2.5 font-bold text-lg tracking-tight"><img src="/assets/img/logo.png?v=1797664552" alt="Logo" class="h-7 w-7 rounded-lg object-contain inline-block mr-2 align-middle">
      <span><?= e($SITE_NAME) ?></span>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-muted aa-pill-nav">
      <a href="/index.php#services" class="hover:opacity-80">Services</a>
        <a href="/index.php#our-works">Our Works</a>
      <a href="/ai-calling.php" class="hover:opacity-80">AI Calling</a>
      <a href="/domains.php" class="hover:opacity-80">Domains</a>
  <a href="/#comparison" class="text-sm font-medium hover:text-cyan-500 transition">Why Us</a>

      <a href="/roi.php" class="hover:opacity-80">ROI Calculator</a>
      <a href="/index.php#faq" class="hover:opacity-80">FAQ</a>
      <a href="/index.php#contact" class="hover:opacity-80">Contact</a>
    </nav>

    <div class="flex items-center gap-2">
      <button type="button" onclick="toggleTheme()" class="liquid-glass rounded-xl px-2.5 py-2 text-xs cursor-pointer" title="Toggle Dark / Light Theme" aria-label="Toggle Theme">
        <span class="theme-icon-sun hidden">☀️</span>
        <span class="theme-icon-moon">🌙</span>
      </button>

      <?php if (isLoggedIn()): ?>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php' ?>" class="hidden sm:inline-block btn-primary text-xs px-4 py-2 rounded-xl">Dashboard</a>
      <?php else: ?>
        <a href="/login.php" class="hidden sm:inline-block liquid-glass text-xs font-semibold px-4 py-2 rounded-xl">Login</a>
      <?php endif; ?>

      <button type="button" onclick="toggleMobileNav()" class="md:hidden liquid-glass rounded-xl px-3 py-2 text-xs cursor-pointer" aria-label="Menu">☰</button>
    </div>
  </div>

  <div id="mobileNav" class="hidden md:hidden max-w-7xl mx-auto mt-2 liquid-glass rounded-2xl p-4 space-y-2 text-sm font-medium">
    <a href="/index.php#services" onclick="toggleMobileNav()" class="block py-1.5">Services</a>
      <a href="/ai-calling.php" class="hover:opacity-80">AI Calling</a>
    <a href="/domains.php" class="block py-1.5">Domains</a>
    <a href="/#comparison" class="block py-1.5">Why Us</a>

    <a href="/roi.php" class="block py-1.5">ROI Calculator</a>
    <a href="/index.php#faq" onclick="toggleMobileNav()" class="block py-1.5">FAQ</a>
    <a href="/index.php#contact" onclick="toggleMobileNav()" class="block py-1.5">Contact</a>
    <div class="pt-2 border-t border-white/10">
    <a href="/index.php#our-works" onclick="toggleMobileNav()" class="block py-2 px-3 rounded-xl hover:bg-white/10 transition">Our Works</a>
      <?php if (isLoggedIn()): ?>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php' ?>" class="block text-center btn-primary py-2 rounded-xl text-xs">Dashboard</a>
      <?php else: ?>
        <a href="/login.php" class="block text-center btn-primary py-2 rounded-xl text-xs">Client / Admin Login</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="flex-1">

```

---
## File: `includes/footer.php`
```php
</main>

<footer class="w-full mt-16 px-3 sm:px-6 pb-8">
  <div class="liquid-glass rounded-3xl p-6 sm:p-10 space-y-8">
    <!-- Top Mini CTA Strip -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-black/10 dark:border-white/10">
      <div>
        <h3 class="text-lg sm:text-xl font-bold tracking-tight">Ready to automate your workflow?</h3>
        <p class="text-xs sm:text-sm text-muted mt-1">Fast, reliable websites, custom PHP/MySQL portals &amp; automation built for Indian teams.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="/index.php#contact" class="btn-primary px-5 py-2.5 rounded-xl text-xs font-semibold">Book Free Consultation</a>
        <?php if (!empty($WHATSAPP_NUM)): ?>
          <a href="https://wa.me/<?= e($WHATSAPP_NUM) ?>?text=Hi%20All%20Automation%2C%20I%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener" class="liquid-glass px-5 py-2.5 rounded-xl text-xs font-semibold">WhatsApp Us</a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Main 4-Column Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
      <!-- Brand -->
      <div class="space-y-3">
        <a href="/index.php" class="text-lg font-extrabold tracking-tight inline-block"><?= e($SITE_NAME ?? 'All Automation') ?></a>
        <p class="text-xs text-muted leading-relaxed">
          Practical websites, custom PHP/MySQL portals, and workflow automation for growing businesses and institutions in India.
        </p>
        <div class="text-xs text-muted space-y-1 pt-1">
          <div>Patna, Bihar, India</div>
          <div>GSTIN / Udyam: Add GSTIN / Udyam Number</div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Quick Links</h4>
        <ul class="space-y-2 text-xs">
          <li><a href="/index.php#services" class="hover:underline">Services &amp; Starter Plans</a></li>
          <li><a href="/ai-calling.php" class="hover:underline inline-flex items-center gap-1.5">AI Calling <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-500 font-semibold">Soon</span></a></li>
          <li><a href="/roi.php" class="hover:underline">ROI Calculator (Illustrative)</a></li>
          <li><a href="/playground.php" class="hover:underline">Demo Workflow Preview</a></li>
          <li><a href="/login.php" class="hover:underline">Client Portal Login</a></li>
          <li><a href="/admin/login.php" class="hover:underline">Admin Login</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Contact</h4>
        <ul class="space-y-2 text-xs text-muted">
          <li>Email: <a href="mailto:info@allautomation.in" class="hover:underline text-current font-medium">info@allautomation.in</a></li>
          <?php if (!empty($WHATSAPP_NUM)): ?>
            <li>WhatsApp: <a href="https://wa.me/<?= e($WHATSAPP_NUM) ?>" target="_blank" rel="noopener" class="hover:underline text-current font-medium">+<?= e($WHATSAPP_NUM) ?></a></li>
          <?php else: ?>
            <li>WhatsApp: <a href="https://wa.me/919257796174" target="_blank" rel="noopener" class="hover:underline text-current font-medium">+91 9257796174</a></li>
          <?php endif; ?>
          <li class="pt-1 text-[11px] leading-relaxed">We follow security best practices and respect full client data ownership.</li>
        </ul>
      </div>

      <!-- Social Links -->
      <div class="space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Connect</h4>
        <div class="flex flex-wrap gap-2">
          <a href="#" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">Instagram</a>
          <a href="#" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">Facebook</a>
          <a href="https://wa.me/<?= e(!empty($WHATSAPP_NUM) ? $WHATSAPP_NUM : '919257796174') ?>" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">WhatsApp</a>
          <a href="#" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">Telegram</a>
          <a href="#" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">YouTube</a>
          <a href="#" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">LinkedIn</a>
          <a href="#" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium">X</a>
        </div>
      </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="pt-5 border-t border-black/10 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-muted">
      <div>&copy; <?= date('Y') ?> <?= e($SITE_NAME ?? 'All Automation') ?>. All rights reserved.</div>
      <div class="flex items-center gap-4"><a href="/privacy.php" class="hover:underline">Privacy Policy</a><a href="/terms.php" class="hover:underline">Terms of Service</a></div>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js?v=1797664087" defer></script>
<?php require_once __DIR__ . '/bottom_nav.php'; ?>
</body>
</html>

```

---
## File: `includes/bottom_nav.php`
```php
<?php
$aaCurrentPath = $_SERVER['REQUEST_URI'] ?? '';
$aaIsAdmin = strpos($aaCurrentPath, '/admin/') !== false;

if (!function_exists('aaNavActive')) {
    function aaNavActive(string $needle, string $current): string {
        return strpos($current, $needle) !== false ? 'is-active' : '';
    }
}
?>
<style>
  /* Theme-native Liquid Glass Rectangle Box for + FAB Menu */
  #aaFabWrap { position: relative; }
  #aaFabWrap .aa-fab-rect-box {
    position: fixed;
    left: 50%;
    bottom: 94px;
    transform: translateX(-50%) translateY(14px) scale(0.94);
    width: min(92vw, 316px);
    padding: 12px;
    border-radius: 22px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.22s ease, transform 0.24s cubic-bezier(0.2, 0.9, 0.3, 1);
    z-index: 90;
    background: rgba(255, 255, 255, 0.90);
    /* Inherits your site's frosted glass look */
    backdrop-filter: blur(26px) saturate(190%);
    -webkit-backdrop-filter: blur(26px) saturate(190%);
    box-shadow: 0 22px 48px -12px rgba(0, 0, 0, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.28);
  }
  .dark #aaFabWrap .aa-fab-rect-box,
  [data-theme="dark"] #aaFabWrap .aa-fab-rect-box {
    background: rgba(15, 23, 42, 0.92);
  }
  #aaFabWrap.open .aa-fab-rect-box {
    opacity: 1;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0) scale(1);
  }
  #aaFabWrap .aa-fab-tile {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 11px 6px;
    border-radius: 15px;
    font-size: 10.5px;
    font-weight: 600;
    text-decoration: none;
    color: inherit;
    background: rgba(128, 128, 160, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.14);
    transition: background 0.18s ease, transform 0.18s ease, border-color 0.18s ease;
  }
  #aaFabWrap .aa-fab-tile:hover,
  #aaFabWrap .aa-fab-tile:active {
    background: rgba(0, 229, 255, 0.14);
    border-color: rgba(0, 229, 255, 0.38);
    transform: scale(0.96);
  }
  #aaFabWrap .aa-fab-tile svg {
    width: 19px;
    height: 19px;
    opacity: 0.92;
  }
  #aaFabWrap .aa-fab-tile.is-danger {
    color: #f43f5e;
    background: rgba(244, 63, 94, 0.10);
    border-color: rgba(244, 63, 94, 0.26);
  }
  #aaFabWrap .aa-fab-tile.is-danger:hover,
  #aaFabWrap .aa-fab-tile.is-danger:active {
    background: rgba(244, 63, 94, 0.20);
    border-color: rgba(244, 63, 94, 0.45);
  }
  #aaFabWrap.open .aa-fab-btn svg {
    transform: rotate(45deg);
    transition: transform 0.2s ease;
  }
  #aaFabWrap .aa-fab-btn svg {
    transition: transform 0.2s ease;
  }
</style>

<nav class="aa-bottom-dock md:hidden" aria-label="Bottom Navigation">
  <?php if ($aaIsAdmin): ?>
    <a href="/admin/dashboard.php" class="aa-dock-item <?= aaNavActive('/admin/dashboard.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
      <span>Home</span>
    </a>
    <a href="/admin/leads.php" class="aa-dock-item <?= aaNavActive('/admin/leads.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      <span>Leads</span>
    </a>

    <!-- Floating Quick Actions (+) Rectangle Grid Box (Admin) -->
    <div class="aa-fab-wrap" id="aaFabWrap">
      <div class="aa-fab-rect-box liquid-glass" role="menu">
        <a href="/admin/projects.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
          <span>Projects</span>
        </a>
        <a href="/admin/works.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          <span>Our Works</span>
        </a>
        <a href="/admin/invoices.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
          <span>Invoices</span>
        </a>
        <a href="/admin/tickets.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Tickets</span>
        </a>
        <a href="/admin/faqs.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          <span>FAQs</span>
        </a>
        <a href="/admin/domain-orders.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <span>Domains</span>
        </a>
        <a href="/admin/logout.php" class="aa-fab-tile is-danger">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span>Logout</span>
        </a>
      </div>
      <button type="button" class="aa-fab-btn" onclick="document.getElementById('aaFabWrap').classList.toggle('open')" aria-label="Quick Actions">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </button>
    </div>

    <a href="/admin/services.php" class="aa-dock-item <?= aaNavActive('/admin/services.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      <span>Services</span>
    </a>
    <a href="/admin/settings.php" class="aa-dock-item <?= aaNavActive('/admin/settings.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
      <span>Settings</span>
    </a>
  <?php else: ?>
    <a href="/user/dashboard.php" class="aa-dock-item <?= aaNavActive('/user/dashboard.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V9.5z"/></svg>
      <span>Home</span>
    </a>
    <a href="/user/projects.php" class="aa-dock-item <?= aaNavActive('/user/projects.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
      <span>Projects</span>
    </a>

    <!-- Floating Quick Actions (+) Rectangle Grid Box (User) -->
    <div class="aa-fab-wrap" id="aaFabWrap">
      <div class="aa-fab-rect-box liquid-glass" role="menu">
        <a href="/user/tickets.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Tickets</span>
        </a>
        <a href="/index.php#our-works" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          <span>Our Works</span>
        </a>
        <a href="/index.php#services" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
          <span>Services</span>
        </a>
        <a href="/domains.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <span>Domains</span>
        </a>
        <a href="/#comparison" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          <span>Why Us</span>
        </a>
        <a href="/ai-calling.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>AI Calling</span>
        </a>
        <a href="/user/invoices.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
          <span>Invoices</span>
        </a>
        <a href="/logout.php" class="aa-fab-tile is-danger">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span>Logout</span>
        </a>
      </div>
      <button type="button" class="aa-fab-btn" onclick="document.getElementById('aaFabWrap').classList.toggle('open')" aria-label="Quick Actions">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </button>
    </div>

    <a href="/user/invoices.php" class="aa-dock-item <?= aaNavActive('/user/invoices.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
      <span>Invoices</span>
    </a>
    <a href="/user/profile.php" class="aa-dock-item <?= aaNavActive('/user/profile.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Profile</span>
    </a>
  <?php endif; ?>
</nav>
<script>
document.addEventListener('click', function(e) {
  var wrap = document.getElementById('aaFabWrap');
  if (wrap && wrap.classList.contains('open') && !wrap.contains(e.target)) {
    wrap.classList.remove('open');
  }
});
</script>

```

---
## File: `includes/admin_header.php`
```php
<?php
if (!isset($PAGE_TITLE)) $PAGE_TITLE = 'Admin Panel — ' . $SITE_NAME;
$currentAdminPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: 'class' };</script>
  <link rel="stylesheet" href="/assets/css/style.css?v=1797664087">
    <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="stylesheet" href="/assets/css/premium-dark.css?v=1797667974">
  <link rel="stylesheet" href="/assets/css/premium-light.css?v=1797668056">
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<?php if ($currentAdminPage !== 'login.php'): ?>
<header class="sticky top-0 z-50 px-3 sm:px-6 pt-3">
  <div class="max-w-7xl mx-auto liquid-glass rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
    <a href="/admin/dashboard.php" class="flex items-center gap-2.5 font-bold text-base tracking-tight"><img src="/assets/img/logo.png?v=1797664552" alt="Logo" class="h-7 w-7 rounded-lg object-contain inline-block mr-2 align-middle">
      <span><?= e($SITE_NAME) ?> <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 ml-1">Admin</span></span>
    </a>

    <nav class="hidden md:flex items-center gap-5 text-xs font-semibold text-muted aa-pill-nav">
      <a href="/admin/dashboard.php" class="<?= $currentAdminPage==='dashboard.php'?'text-white':'' ?> hover:opacity-80">Dashboard</a>
      <a href="/admin/leads.php" class="<?= $currentAdminPage==='leads.php'?'text-white':'' ?> hover:opacity-80">Leads</a>
      <a href="/admin/projects.php" class="<?= $currentAdminPage==='projects.php'?'text-white':'' ?> hover:opacity-80">Projects</a>
      <a href="/admin/works.php">Our Works</a>
      <a href="/admin/invoices.php" class="<?= $currentAdminPage==='invoices.php'?'text-white':'' ?> hover:opacity-80">Invoices</a>
      <a href="/admin/services.php" class="hover:opacity-80">Services</a>
      <a href="/admin/faqs.php" class="hover:opacity-80">FAQs</a>
      <a href="/admin/tickets.php" class="<?= $currentAdminPage==='tickets.php'?'text-white':'' ?> hover:opacity-80">Tickets</a>
      <a href="/admin/domain-orders.php" class="px-3 py-1.5 rounded-xl transition hover:bg-white/20 <?= basename($_SERVER["PHP_SELF"])==="domain-orders.php" ? "bg-white/40 font-semibold" : "" ?>">Domain Orders</a>
      <a href="/admin/settings.php" class="<?= $currentAdminPage==='settings.php'?'text-white':'' ?> hover:opacity-80">Settings</a>
    </nav>

    <div class="flex items-center gap-2">
      <button type="button" onclick="toggleTheme()" class="liquid-glass rounded-xl px-2.5 py-2 text-xs cursor-pointer" title="Toggle Theme">
        <span class="theme-icon-sun hidden">☀️</span>
        <span class="theme-icon-moon">🌙</span>
      </button>
      <a href="/admin/logout.php" class="liquid-glass text-xs font-semibold text-red-400 px-3.5 py-2 rounded-xl">Logout</a>
      <button type="button" onclick="toggleMobileNav()" class="md:hidden liquid-glass rounded-xl px-3 py-2 text-xs cursor-pointer">☰</button>
    </div>
  </div>

  <div id="mobileNav" class="hidden md:hidden max-w-7xl mx-auto mt-2 liquid-glass rounded-2xl p-4 space-y-2 text-xs font-semibold">
    <a href="/admin/works.php" onclick="toggleMobileNav()" class="block py-2 px-3 rounded-xl hover:bg-white/10 transition">Our Works</a>
    <a href="/admin/dashboard.php" class="block py-1.5">Dashboard</a>
    <a href="/admin/leads.php" class="block py-1.5">Leads</a>
    <a href="/admin/projects.php" class="block py-1.5">Projects</a>
    <a href="/admin/invoices.php" class="block py-1.5">Invoices</a>
    <a href="/admin/services.php" class="hover:opacity-80">Services</a>
      <a href="/admin/faqs.php" class="hover:opacity-80">FAQs</a>
      <a href="/admin/tickets.php" class="block py-1.5">Tickets</a>
    <a href="/admin/domain-orders.php" class="block py-1.5">Domain Orders</a>
    <a href="/admin/settings.php" class="block py-1.5">Settings</a>
    <a href="/admin/logout.php" class="block py-1.5 text-red-400">Logout</a>
  </div>
</header>
<?php endif; ?>

<main class="flex-1">

```

---
## File: `login.php`
```php
<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn() && !isAdmin()) {
    redirect('/user/dashboard.php');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'user' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $err = 'Invalid client email or password.';
        } elseif ($user['status'] !== 'active') {
            $err = 'Your account is blocked. Please contact support.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = 'user';
            logActivity('user_login', 'Client logged in');
            redirect('/user/dashboard.php');
        }
    }
}

$PAGE_TITLE = 'Client Login — ' . $SITE_NAME;
?><!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE ?? "Login — " . ($SITE_NAME ?? "All Automation")) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: "class" };</script>
  <link rel="stylesheet" href="/assets/css/style.css?v=1797664087">
  <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="stylesheet" href="/assets/css/premium-dark.css?v=1797667974">
  <link rel="stylesheet" href="/assets/css/premium-light.css?v=1797668056">
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4"><?php
?>
<section class="max-w-lg w-full mx-auto px-4 py-14">
  <div class="liquid-glass rounded-3xl p-8 sm:p-10 sm:p-8 space-y-5">
    <div class="text-center space-y-1">
      <div class="inline-block text-[10px] uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 font-semibold">Client Portal</div>
      <h1 class="text-2xl font-bold">Client Login</h1>
      <p class="text-xs text-muted">Apne projects, invoices aur tickets track karein.</p>
    </div>

    <?php if ($err): ?>
      <div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4 text-sm">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted mb-1">Email</label>
        <input type="email" name="email" required class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Password</label>
        <div class="relative">
          <input type="password" name="password" required placeholder="••••••••" class="input-glass text-sm pr-10">
          <button type="button" onclick="togglePassword(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition" aria-label="Toggle password visibility"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
        </div>
      </div>
      <div class="flex justify-end -mt-1">
        <a href="/forgot-password.php" class="text-xs font-medium text-cyan-600 dark:text-cyan-300 hover:underline">Forgot password?</a>
      </div>
      <button type="submit" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Login to Client Portal →</button>
    </form>

    <div class="text-center text-xs text-muted pt-2 border-t border-white/10">
      Create new account: <a href="/register.php" class="underline font-semibold">Register now</a></p><p class="text-center text-xs text-slate-400 mt-2">Are you an admin? <a href="/admin/login.php" class="text-sky-400 hover:underline font-medium">Admin Login</a>
    </div>
    <div class="text-[11px] text-muted text-center">
    </div>
  </div>
</section>
<script>
function togglePassword(btn) {
  const input = btn.parentElement.querySelector("input");
  const isPass = input.type === "password";
  input.type = isPass ? "text" : "password";
  btn.innerHTML = isPass
    ? `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>`
    : `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>`;
}
</script>
<script>
(function() {
  const root = document.documentElement;
  // Remove old floating button if present
  const oldBtn = document.getElementById("aaLoginThemeToggle");
  if (oldBtn) oldBtn.remove();

  // Locate the main login card
  const card = document.querySelector(".liquid-glass, form")?.closest(".liquid-glass, div[class*=\"rounded-\"]") || document.querySelector("form");
  if (!card) return;

  if (getComputedStyle(card).position === "static") {
    card.style.position = "relative";
  }

  const btn = document.createElement("button");
  btn.type = "button";
  btn.id = "aaLoginThemeToggle";
  btn.setAttribute("aria-label", "Toggle Light/Dark Theme");
  btn.title = "Switch Light / Dark Theme";
  btn.style.cssText = "position:absolute;top:14px;right:14px;z-index:20;width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(148,163,184,0.35);background:rgba(255,255,255,0.65);box-shadow:0 4px 12px -4px rgba(0,0,0,0.15);font-size:14px;line-height:1;transition:all 0.2s ease;";

  const icon = document.createElement("span");
  icon.id = "aaLoginThemeIcon";
  btn.appendChild(icon);
  card.appendChild(btn);

  function applyTheme(t) {
    const isDark = t === "dark";
    root.setAttribute("data-theme", t);
    root.classList.toggle("dark", isDark);
    if (document.body) document.body.classList.toggle("dark", isDark);
    icon.textContent = isDark ? "☀️" : "🌙";
    btn.style.background = isDark ? "rgba(15, 23, 42, 0.72)" : "rgba(255, 255, 255, 0.75)";
    btn.style.borderColor = isDark ? "rgba(255, 255, 255, 0.2)" : "rgba(148, 163, 184, 0.35)";
  }

  const saved = localStorage.getItem("theme") || localStorage.getItem("aa_theme") || (root.classList.contains("dark") || root.getAttribute("data-theme") === "dark" ? "dark" : "light");
  applyTheme(saved);

  btn.addEventListener("click", function() {
    const next = (root.classList.contains("dark") || root.getAttribute("data-theme") === "dark") ? "light" : "dark";
    localStorage.setItem("theme", next);
    localStorage.setItem("aa_theme", next);
    if (typeof window.toggleTheme === "function") {
      try { window.toggleTheme(); } catch (e) {}
    }
    applyTheme(next);
  });
})();
</script>
</body>
</html>


```

---
## File: `register.php`
```php
<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || strlen($password) < 6) {
            $err = 'Naam, valid email aur kam se kam 6 characters ka password zaroori hai.';
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->execute([$email]);
            if ($check->fetch()) {
                $err = 'Ye email pehle se registered hai. Please login.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, company, password_hash, role) VALUES (?, ?, ?, ?, ?, 'user')");
                $stmt->execute([$name, $email, $phone, $company, $hash]);
                $uid = (int)$pdo->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['user_id'] = $uid;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                logActivity('register', 'New client registered: ' . $email);
                redirect('/user/dashboard.php');
            }
        }
    }
}

$PAGE_TITLE = 'Register — ' . $SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — All Automation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: "class" };</script>
  <link rel="stylesheet" href="/assets/css/style.css?v=1797664087">
  <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="stylesheet" href="/assets/css/premium-dark.css?v=1797667974">
  <link rel="stylesheet" href="/assets/css/premium-light.css?v=1797668056">
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4">
<?php
?>
<section class="max-w-md mx-auto px-4 py-14">
  <div class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-5">
    <div class="text-center space-y-1">
      <h1 class="text-2xl font-bold">Client Account Banayein</h1>
      <p class="text-xs text-muted">Apne projects, invoices aur support tickets ek jagah track karein.</p>
    </div>

    <?php if ($err): ?>
      <div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-3 text-sm">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted mb-1">Full Name *</label>
        <input type="text" name="name" required class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Email *</label>
        <input type="email" name="email" required class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">WhatsApp / Phone</label>
        <input type="tel" name="phone" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Company / School Name</label>
        <input type="text" name="company" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Password (min 6 chars) *</label>
        <input type="password" name="password" required minlength="6" class="input-glass text-sm">
      </div>
      <button type="submit" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Create Account →</button>
    </form>

    <div class="text-center text-xs text-muted pt-2 border-t border-white/10">
      Already have an account? <a href="/login.php" class="underline font-semibold">Login</a>
    </div>
  </div>
</section>
<script>
(function() {
  const root = document.documentElement;
  const oldBtn = document.getElementById("aaLoginThemeToggle");
  if (oldBtn) oldBtn.remove();

  const card = document.querySelector(".liquid-glass, form")?.closest(".liquid-glass, div[class*=\"rounded-\"]") || document.querySelector("form");
  if (!card) return;

  if (getComputedStyle(card).position === "static") {
    card.style.position = "relative";
  }

  const btn = document.createElement("button");
  btn.type = "button";
  btn.id = "aaLoginThemeToggle";
  btn.setAttribute("aria-label", "Toggle Light/Dark Theme");
  btn.title = "Switch Light / Dark Theme";
  btn.style.cssText = "position:absolute;top:14px;right:14px;z-index:20;width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(148,163,184,0.35);background:rgba(255,255,255,0.65);box-shadow:0 4px 12px -4px rgba(0,0,0,0.15);font-size:14px;line-height:1;transition:all 0.2s ease;";

  const icon = document.createElement("span");
  icon.id = "aaLoginThemeIcon";
  btn.appendChild(icon);
  card.appendChild(btn);

  function applyTheme(t) {
    const isDark = t === "dark";
    root.setAttribute("data-theme", t);
    root.classList.toggle("dark", isDark);
    if (document.body) document.body.classList.toggle("dark", isDark);
    icon.textContent = isDark ? "☀️" : "🌙";
    btn.style.background = isDark ? "rgba(15, 23, 42, 0.72)" : "rgba(255, 255, 255, 0.75)";
    btn.style.borderColor = isDark ? "rgba(255, 255, 255, 0.2)" : "rgba(148, 163, 184, 0.35)";
  }

  const saved = localStorage.getItem("theme") || localStorage.getItem("aa_theme") || (root.classList.contains("dark") || root.getAttribute("data-theme") === "dark" ? "dark" : "light");
  applyTheme(saved);

  btn.addEventListener("click", function() {
    const next = (root.classList.contains("dark") || root.getAttribute("data-theme") === "dark") ? "light" : "dark";
    localStorage.setItem("theme", next);
    localStorage.setItem("aa_theme", next);
    if (typeof window.toggleTheme === "function") {
      try { window.toggleTheme(); } catch (e) {}
    }
    applyTheme(next);
  });
})();
</script>
</body>
</html>

```

---
## File: `forgot-password.php`
```php
<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/mailer.php';

if (isLoggedIn() && !isAdmin()) {
    redirect('/user/dashboard.php');
}

// Auto-create password_resets table if missing
$pdo->exec("
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(160) NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$err = '';
$msg = '';
$devResetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err = 'Please enter a valid email address.';
        } else {
            $stmt = $pdo->prepare("SELECT id, name, email, status FROM users WHERE email = ? AND role = 'user' LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && $user['status'] === 'active') {
                $pdo->prepare("UPDATE password_resets SET used = 1 WHERE email = ? AND used = 0")->execute([$email]);

                $rawToken  = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $rawToken);
                $expiresAt = date('Y-m-d H:i:s', time() + 1800);

                $ins = $pdo->prepare("INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, ?)");
                $ins->execute([$email, $tokenHash, $expiresAt]);

                $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $resetUrl = $scheme . '://' . $host . '/reset-password.php?token=' . urlencode($rawToken);

                $subject = 'Reset Your Password - ALL AUTOMATION';
                $html = '
                <div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;">
                  <h2 style="margin:0 0 12px;color:#0f172a;">Password Reset Request</h2>
                  <p style="color:#334155;font-size:14px;line-height:1.6;">
                    Hi ' . htmlspecialchars($user['name']) . ',<br><br>
                    We received a request to reset your Client Portal password. Click the button below to set a new password (valid for <strong>30 minutes</strong>):
                  </p>
                  <p style="margin:24px 0;">
                    <a href="' . htmlspecialchars($resetUrl) . '" style="background:#7c3aed;color:#ffffff;padding:12px 22px;border-radius:8px;text-decoration:none;font-weight:600;display:inline-block;">Reset Password</a>
                  </p>
                  <p style="color:#64748b;font-size:12px;word-break:break-all;">
                    Or copy this link:<br>' . htmlspecialchars($resetUrl) . '
                  </p>
                  <p style="color:#94a3b8;font-size:12px;margin-top:20px;">If you did not request this, you can safely ignore this email.</p>
                </div>';

                @send_agency_email($user['email'], $user['name'], $subject, $html);

                if (in_array($host, ['localhost', '127.0.0.1']) || str_starts_with($host, 'localhost:') || str_starts_with($host, '127.0.0.1:')) {
                    $devResetLink = $resetUrl;
                }
            }

            $msg = 'If that email is registered, a password reset link has been sent. Please check your inbox and spam folder.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password • ALL AUTOMATION</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    (function () {
      const saved = localStorage.getItem('aa_theme') || 'dark';
      document.documentElement.setAttribute('data-theme', saved);
      document.documentElement.classList.toggle('dark', saved === 'dark');
    })();
  </script>
  <style>
    :root {
      --bg: linear-gradient(135deg, #e0f2fe 0%, #f5f3ff 50%, #ecfeff 100%);
      --card-bg: rgba(255, 255, 255, 0.72);
      --card-border: rgba(15, 23, 42, 0.12);
      --text-main: #0f172a;
      --text-muted: #475569;
      --input-bg: rgba(255, 255, 255, 0.85);
      --input-border: rgba(15, 23, 42, 0.15);
      --toggle-bg: rgba(15, 23, 42, 0.08);
      --link: #0e7490;
      --msg-ok-text: #065f46;
      --msg-ok-bg: rgba(16, 185, 129, 0.14);
      --msg-ok-border: rgba(5, 150, 105, 0.35);
      --msg-err-text: #991b1b;
      --msg-err-bg: rgba(239, 68, 68, 0.12);
      --msg-err-border: rgba(220, 38, 38, 0.35);
    }
    html[data-theme="dark"] {
      --bg: radial-gradient(circle at top left, #083344 0%, #090d16 45%, #2e1065 100%);
      --card-bg: rgba(15, 23, 42, 0.62);
      --card-border: rgba(255, 255, 255, 0.14);
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --input-bg: rgba(2, 6, 23, 0.6);
      --input-border: rgba(255, 255, 255, 0.15);
      --toggle-bg: rgba(255, 255, 255, 0.08);
      --link: #67e8f9;
      --msg-ok-text: #6ee7b7;
      --msg-ok-bg: rgba(16, 185, 129, 0.12);
      --msg-ok-border: rgba(52, 211, 153, 0.35);
      --msg-err-text: #fca5a5;
      --msg-err-bg: rgba(239, 68, 68, 0.12);
      --msg-err-border: rgba(248, 113, 113, 0.35);
    }
    body {
      background: var(--bg);
      color: var(--text-main);
      min-height: 100vh;
      font-family: system-ui, -apple-system, sans-serif;
    }
    .auth-card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    }
    .auth-input {
      background: var(--input-bg);
      border: 1px solid var(--input-border);
      color: var(--text-main);
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      width: 100%;
      outline: none;
      transition: border-color 0.2s;
    }
    .auth-input:focus {
      border-color: #22d3ee;
    }
    .theme-btn {
      background: var(--toggle-bg);
      border: 1px solid var(--card-border);
      color: var(--text-main);
    }
    .text-muted-custom {
      color: var(--text-muted);
    }
    .link-custom {
      color: var(--link);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
  <div class="relative w-full max-w-md auth-card rounded-3xl p-8 space-y-6">
    <!-- Theme Toggle inside card (top-right) -->
    <button type="button" onclick="toggleAuthTheme()" title="Toggle Light / Dark Theme" aria-label="Toggle Theme"
      class="theme-btn absolute top-5 right-5 w-9 h-9 rounded-xl flex items-center justify-center text-base cursor-pointer transition hover:scale-105">
      <span id="themeIcon">🌙</span>
    </button>

    <div class="text-center space-y-1 pr-6 pl-6">
      <h1 class="text-2xl font-bold">Forgot Password?</h1>
      <p class="text-xs text-muted-custom">Enter your registered client email to receive a reset link.</p>
    </div>

    <?php if ($err): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-err-text); background: var(--msg-err-bg); border: 1px solid var(--msg-err-border);"><?= e($err) ?></div>
    <?php endif; ?>

    <?php if ($msg): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-ok-text); background: var(--msg-ok-bg); border: 1px solid var(--msg-ok-border);"><?= e($msg) ?></div>
    <?php endif; ?>

    <?php if ($devResetLink): ?>
      <div class="rounded-xl border border-cyan-500/40 bg-cyan-500/10 text-xs px-4 py-3 space-y-1 break-all">
        <div class="font-semibold">Local Dev Test Link (only visible on localhost):</div>
        <a href="<?= e($devResetLink) ?>" class="underline link-custom"><?= e($devResetLink) ?></a>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted-custom mb-1.5">Registered Email</label>
        <input type="email" name="email" required placeholder="you@example.com" class="auth-input text-sm">
      </div>
      <button type="submit" class="w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition cursor-pointer shadow-lg">
        Send Reset Link →
      </button>
    </form>

    <div class="text-center text-xs text-muted-custom">
      Remember your password? <a href="/login.php" class="link-custom hover:underline font-medium">Back to Login</a>
    </div>
  </div>

  <script>
    function updateThemeIcon() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      document.getElementById('themeIcon').textContent = isDark ? '☀️' : '🌙';
    }
    function toggleAuthTheme() {
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      document.documentElement.classList.toggle('dark', next === 'dark');
      localStorage.setItem('aa_theme', next);
      updateThemeIcon();
    }
    updateThemeIcon();
  </script>
</body>
</html>

```

---
## File: `reset-password.php`
```php
<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn() && !isAdmin()) {
    redirect('/user/dashboard.php');
}

$rawToken  = trim($_GET['token'] ?? $_POST['token'] ?? '');
$tokenHash = $rawToken !== '' ? hash('sha256', $rawToken) : '';
$err = '';
$msg = '';
$validRow = null;

if ($tokenHash !== '') {
    $stmt = $pdo->prepare("
        SELECT id, email, expires_at, used
        FROM password_resets
        WHERE token_hash = ? AND used = 0 AND expires_at > NOW()
        LIMIT 1
    ");
    $stmt->execute([$tokenHash]);
    $validRow = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } elseif (!$validRow) {
        $err = 'This reset link is invalid or has expired. Please request a new one.';
    } else {
        $newPass     = $_POST['password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 8) {
            $err = 'Password must be at least 8 characters long.';
        } elseif ($newPass !== $confirmPass) {
            $err = 'Passwords do not match.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ? AND role = 'user' LIMIT 1");
            $upd->execute([$newHash, $validRow['email']]);

            // Mark token as used
            $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")->execute([$validRow['id']]);
            $validRow = null;
            $msg = 'Your password has been updated successfully! You can now log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password • ALL AUTOMATION</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    (function () {
      const saved = localStorage.getItem('aa_theme') || 'dark';
      document.documentElement.setAttribute('data-theme', saved);
      document.documentElement.classList.toggle('dark', saved === 'dark');
    })();
  </script>
  <style>
    :root {
      --bg: linear-gradient(135deg, #e0f2fe 0%, #f5f3ff 50%, #ecfeff 100%);
      --card-bg: rgba(255, 255, 255, 0.72);
      --card-border: rgba(15, 23, 42, 0.12);
      --text-main: #0f172a;
      --text-muted: #475569;
      --input-bg: rgba(255, 255, 255, 0.85);
      --input-border: rgba(15, 23, 42, 0.15);
      --toggle-bg: rgba(15, 23, 42, 0.08);
      --link: #0e7490;
      --msg-ok-text: #065f46;
      --msg-ok-bg: rgba(16, 185, 129, 0.14);
      --msg-ok-border: rgba(5, 150, 105, 0.35);
      --msg-err-text: #991b1b;
      --msg-err-bg: rgba(239, 68, 68, 0.12);
      --msg-err-border: rgba(220, 38, 38, 0.35);
    }
    html[data-theme="dark"] {
      --bg: radial-gradient(circle at top left, #083344 0%, #090d16 45%, #2e1065 100%);
      --card-bg: rgba(15, 23, 42, 0.62);
      --card-border: rgba(255, 255, 255, 0.14);
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --input-bg: rgba(2, 6, 23, 0.6);
      --input-border: rgba(255, 255, 255, 0.15);
      --toggle-bg: rgba(255, 255, 255, 0.08);
      --link: #67e8f9;
      --msg-ok-text: #6ee7b7;
      --msg-ok-bg: rgba(16, 185, 129, 0.12);
      --msg-ok-border: rgba(52, 211, 153, 0.35);
      --msg-err-text: #fca5a5;
      --msg-err-bg: rgba(239, 68, 68, 0.12);
      --msg-err-border: rgba(248, 113, 113, 0.35);
    }
    body {
      background: var(--bg);
      color: var(--text-main);
      min-height: 100vh;
      font-family: system-ui, -apple-system, sans-serif;
    }
    .auth-card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    }
    .auth-input {
      background: var(--input-bg);
      border: 1px solid var(--input-border);
      color: var(--text-main);
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      width: 100%;
      outline: none;
      transition: border-color 0.2s;
    }
    .auth-input:focus { border-color: #22d3ee; }
    .theme-btn {
      background: var(--toggle-bg);
      border: 1px solid var(--card-border);
      color: var(--text-main);
    }
    .text-muted-custom { color: var(--text-muted); }
    .link-custom { color: var(--link); }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
  <div class="relative w-full max-w-md auth-card rounded-3xl p-8 space-y-6">
    <button type="button" onclick="toggleAuthTheme()" title="Toggle Light / Dark Theme" aria-label="Toggle Theme"
      class="theme-btn absolute top-5 right-5 w-9 h-9 rounded-xl flex items-center justify-center text-base cursor-pointer transition hover:scale-105">
      <span id="themeIcon">🌙</span>
    </button>

    <div class="text-center space-y-1 pr-6 pl-6">
      <h1 class="text-2xl font-bold">Set New Password</h1>
      <p class="text-xs text-muted-custom">Choose a strong password (minimum 8 characters).</p>
    </div>

    <?php if ($err): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-err-text); background: var(--msg-err-bg); border: 1px solid var(--msg-err-border);"><?= e($err) ?></div>
    <?php endif; ?>

    <?php if ($msg): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-ok-text); background: var(--msg-ok-bg); border: 1px solid var(--msg-ok-border);"><?= e($msg) ?></div>
      <a href="/login.php" class="block text-center w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition shadow-lg">
        Go to Login →
      </a>
    <?php elseif (!$validRow): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-err-text); background: var(--msg-err-bg); border: 1px solid var(--msg-err-border);">
        This reset link is invalid or has expired. Please request a new reset link.
      </div>
      <a href="/forgot-password.php" class="block text-center w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition shadow-lg">
        Request New Link →
      </a>
    <?php else: ?>
      <form method="POST" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="token" value="<?= e($rawToken) ?>">
        <div>
          <label class="block text-xs text-muted-custom mb-1.5">New Password</label>
          <input type="password" name="password" minlength="8" required placeholder="••••••••" class="auth-input text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted-custom mb-1.5">Confirm Password</label>
          <input type="password" name="confirm_password" minlength="8" required placeholder="••••••••" class="auth-input text-sm">
        </div>
        <button type="submit" class="w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition cursor-pointer shadow-lg">
          Update Password →
        </button>
      </form>
    <?php endif; ?>

    <div class="text-center text-xs text-muted-custom">
      <a href="/login.php" class="link-custom hover:underline font-medium">Back to Login</a>
    </div>
  </div>

  <script>
    function updateThemeIcon() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      document.getElementById('themeIcon').textContent = isDark ? '☀️' : '🌙';
    }
    function toggleAuthTheme() {
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      document.documentElement.classList.toggle('dark', next === 'dark');
      localStorage.setItem('aa_theme', next);
      updateThemeIcon();
    }
    updateThemeIcon();
  </script>
</body>
</html>

```
