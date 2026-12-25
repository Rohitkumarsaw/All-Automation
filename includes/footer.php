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
      <div>&copy; <?= 2027 ?> <?= e($SITE_NAME ?? 'All Automation') ?>. All rights reserved.</div>
      <div class="flex items-center gap-4"><a href="/privacy.php" class="hover:underline">Privacy Policy</a><a href="/terms.php" class="hover:underline">Terms of Service</a></div>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js?v=17" defer></script>
<?php require_once __DIR__ . '/bottom_nav.php'; ?>
<script type="module" src="/assets/js/light-aurora.js?v=6"></script>
<script type="module" src="/assets/js/dark-3d-engine.js?v=6"></script>
</body>
</html>
