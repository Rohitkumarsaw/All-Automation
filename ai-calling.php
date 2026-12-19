<?php
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = 'AI Calling (Coming Soon) — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-3xl mx-auto px-4 sm:px-6 py-20">
  <div class="liquid-glass rounded-3xl p-8 sm:p-12 text-center space-y-5">
    <div class="inline-flex items-center gap-2 text-[11px] uppercase tracking-widest px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 font-semibold">
      Coming Soon
    </div>
    <h1 class="text-3xl sm:text-4xl font-bold">AI Voice &amp; Calling Agent</h1>
    <p class="text-sm text-muted max-w-xl mx-auto leading-relaxed">
      We are currently building automated voice reminders, lead follow-up calls, and multilingual appointment confirmations. This feature will launch soon.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
      <a href="/index.php" class="liquid-glass px-5 py-2.5 rounded-xl text-xs font-semibold">← Back to Home</a>
      <?php if ($WHATSAPP_NUM !== ''): ?>
        <a href="https://wa.me/<?= e($WHATSAPP_NUM) ?>?text=Hi%20All%20Automation%2C%20I%20want%20early%20access%20updates%20for%20AI%20Calling." target="_blank" rel="noopener" class="btn-primary px-5 py-2.5 rounded-xl text-xs font-semibold">Notify Me on WhatsApp</a>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
