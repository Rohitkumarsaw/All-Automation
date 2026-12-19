<?php
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = 'Privacy Policy — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
  <div class="liquid-glass rounded-3xl p-6 sm:p-10 space-y-5 text-sm leading-relaxed">
    <h1 class="text-2xl sm:text-3xl font-bold">Privacy Policy (DPDP Act 2023)</h1>
    <p class="text-xs text-muted">Last updated: <?= date('F Y') ?></p>
    <p><?= e($SITE_NAME) ?> collects only the information you voluntarily submit through our contact form, registration page, or support tickets (such as your name, email address, WhatsApp number, and project details).</p>
    <h2 class="font-bold text-base pt-2">1. How we use your data</h2>
    <p class="text-muted">Your details are used solely to respond to your enquiries, deliver requested projects, send invoices, and provide support. We do not sell your personal data to third parties.</p>
    <h2 class="font-bold text-base pt-2">2. Data security & retention</h2>
    <p class="text-muted">We follow security best practices including password hashing, prepared database queries, and role-based access controls. You may request deletion or correction of your personal data by emailing <a href="mailto:<?= e($BUSINESS_EMAIL) ?>" class="underline"><?= e($BUSINESS_EMAIL) ?></a>.</p>
    <h2 class="font-bold text-base pt-2">3. Contact</h2>
    <p class="text-muted"><?= e($SITE_NAME) ?>, <?= e($LOCATION) ?> · Email: <?= e($BUSINESS_EMAIL) ?></p>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
