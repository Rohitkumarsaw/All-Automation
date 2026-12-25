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
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=47">
<script src="/assets/js/star-rain.js?v=36" defer></script>
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<header class="sticky top-0 z-50 px-3 sm:px-6 pt-3">
  <div class="max-w-7xl mx-auto liquid-glass rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
    <a href="/index.php" class="flex items-center gap-2.5 font-bold text-lg tracking-tight"><img src="/assets/img/logo.png?v=1797664552" alt="Logo" class="h-7 w-7 rounded-lg object-contain inline-block mr-2 align-middle">
      <span><?= e($SITE_NAME) ?></span>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-muted aa-pill-nav">
      <a href="/index.php#home" class="aa-nav-home is-active">Home</a>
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
