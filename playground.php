<?php
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = 'Demo Workflow Preview — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-12 space-y-6">
  <div class="space-y-2">
    <span class="inline-block text-[11px] px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 font-semibold">Sample / Demo Dashboard</span>
    <h1 class="text-2xl sm:text-3xl font-bold">Workflow Automation Preview</h1>
    <p class="text-sm text-muted">Ye ek sample preview hai jo dikhata hai ki ek lead aane se WhatsApp follow-up aur invoice tak ka flow kaise chalta hai.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
    <div class="liquid-glass rounded-2xl p-5 space-y-1">
      <div class="text-xs text-muted">Step 1 · Lead Capture</div>
      <div class="font-bold">Website Form / WhatsApp</div>
      <p class="text-xs text-muted">Naam aur WhatsApp number seedha MySQL database mein save hota hai.</p>
    </div>
    <div class="liquid-glass rounded-2xl p-5 space-y-1">
      <div class="text-xs text-muted">Step 2 · Admin Follow-up</div>
      <div class="font-bold">Admin Panel Pipeline</div>
      <p class="text-xs text-muted">Status update (New → Contacted → Won) aur client account create hota hai.</p>
    </div>
    <div class="liquid-glass rounded-2xl p-5 space-y-1">
      <div class="text-xs text-muted">Step 3 · Client Portal</div>
      <div class="font-bold">Milestones & Invoices</div>
      <p class="text-xs text-muted">Client apna project progress, tickets aur invoices live dekh sakta hai.</p>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
