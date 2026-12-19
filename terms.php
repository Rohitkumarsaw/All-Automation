<?php
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = 'Terms & Conditions — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
  <div class="liquid-glass rounded-3xl p-6 sm:p-10 space-y-5 text-sm leading-relaxed">
    <h1 class="text-2xl sm:text-3xl font-bold">Terms & Conditions</h1>
    <p class="text-xs text-muted">Last updated: <?= date('F Y') ?></p>
    <p>By using <?= e($SITE_NAME) ?> services or this website, you agree to the following terms:</p>
    <ul class="list-disc pl-5 space-y-2 text-muted">
      <li>Project timelines, deliverables, and pricing are confirmed in writing before development begins.</li>
      <li>Once agreed payments are completed, clients receive full ownership of the delivered custom source code and database.</li>
      <li>Domain registration rates shown on this site are approximate starting prices and may vary by registrar and renewal cycle.</li>
      <li>All AI calling/voice automations disclose that the caller is an AI assistant in accordance with applicable guidelines.</li>
    </ul>
    <p class="text-muted">For any questions, contact <a href="mailto:<?= e($BUSINESS_EMAIL) ?>" class="underline"><?= e($BUSINESS_EMAIL) ?></a>.</p>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
