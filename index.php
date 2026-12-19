<?php
require_once __DIR__ . '/config/config.php';

$lead_msg = '';
$lead_err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_lead'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $lead_err = 'Security token mismatch. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $whatsapp = trim($_POST['whatsapp'] ?? '');
        $service = trim($_POST['service_interest'] ?? 'General Inquiry');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $whatsapp === '') {
            $lead_err = 'Please enter both your name and WhatsApp number.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO leads (name, whatsapp, service_interest, message, source_page) VALUES (?, ?, ?, ?, 'home')");
            $stmt->execute([$name, $whatsapp, $service, $message]);
            $lead_msg = 'Thanks! Aapki request mil gayi hai. Hum jaldi WhatsApp par contact karenge.';
        }
    }
}

$services = $pdo->query("SELECT * FROM services WHERE status = 'active' ORDER BY sort_order ASC")->fetchAll();
$faqs = $pdo->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

$PAGE_TITLE = ($SITE_NAME ?? 'All Automation') . ' — Simple, Fast Websites & Business Automation';
require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-12 sm:pt-20 pb-14">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
    <div class="lg:col-span-7 space-y-6">
      <div class="inline-flex items-center gap-2 liquid-glass px-3.5 py-1.5 rounded-full text-xs font-medium">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span>Built for Indian businesses, schools & teams</span>
      </div>
      <h1 class="text-3xl sm:text-5xl font-bold leading-tight tracking-tight">
        Automate your business’s manual work — with fast and simple software.
      </h1>
      <p class="text-muted text-base sm:text-lg max-w-2xl leading-relaxed">
        We build responsive websites, WhatsApp automation, AI calling reminders (Coming Soon), and custom PHP/MySQL admin dashboards. Starting plans from <strong>₹5,000</strong>.
      </p>
      <div class="flex flex-wrap gap-3">
        <a href="#contact" class="btn-primary px-6 py-3 rounded-xl text-sm">Book Free Consultation</a>
        <a href="#services" class="liquid-glass px-6 py-3 rounded-xl text-sm font-semibold">View Services & Pricing</a>
      </div>
      <div class="grid grid-cols-3 gap-3 pt-2 max-w-lg text-xs">
        <div class="liquid-glass rounded-xl p-3">
          <div class="font-bold text-base">₹5,000+</div>
          <div class="text-muted">Starter Plans</div>
        </div>
        <div class="liquid-glass rounded-xl p-3">
          <div class="font-bold text-base">Mobile-First</div>
          <div class="text-muted">Fast Loading</div>
        </div>
        <div class="liquid-glass rounded-xl p-3">
          <div class="font-bold text-base">99.9% Target</div>
          <div class="text-muted">Uptime Goal</div>
        </div>
      </div>
    </div>

    <!-- QUICK LEAD FORM (Step 1: Sirf Naam + WhatsApp) -->
    <div id="contact" class="lg:col-span-5">
      <div class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-4">
        <div>
          <h2 class="text-xl font-bold">Quick Callback Request</h2>
          <p class="text-xs text-muted mt-1">Just enter your name and WhatsApp number — we will discuss your requirements and share an exact quote.</p>
        </div>

        <?php if ($lead_msg): ?>
          <div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-medium"><?= e($lead_msg) ?></div>
        <?php endif; ?>
        <?php if ($lead_err): ?>
          <div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-medium"><?= e($lead_err) ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-3 text-sm">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div>
            <label class="block text-xs text-muted mb-1">Your Name *</label>
            <input type="text" name="name" required placeholder="e.g. Rohit Kumar" class="input-glass text-sm">
          </div>
          <div>
            <label class="block text-xs text-muted mb-1">WhatsApp Number *</label>
            <input type="tel" name="whatsapp" required placeholder="+91 98765 43210" class="input-glass text-sm">
          </div>
          <div>
            <label class="block text-xs text-muted mb-1">What do you need help with?</label>
            <select name="service_interest" class="input-glass text-sm">
              <option value="Starter Website (₹5,000+)">Starter Website (₹5,000+)</option>
              <option value="AI Voice / Calling Agent (Coming Soon)">AI Voice / Calling Agent (Coming Soon)</option>
              <option value="Custom Web Portal / Dashboard">Custom Web Portal / Dashboard</option>
              <option value="Workflow / WhatsApp Automation">Workflow / WhatsApp Automation</option>
              <option value="Domain & DNS Setup">Domain & DNS Setup</option>
            </select>
          </div>
          <div>
            <label class="block text-xs text-muted mb-1">Short Requirement (Optional)</label>
            <textarea name="message" rows="2" placeholder="Apne kaam ke baare mein 1–2 line likhein..." class="input-glass text-sm"></textarea>
          </div>
          <button type="submit" name="submit_lead" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Request Call Back →</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES & STARTER PLANS -->
<section id="services" class="max-w-7xl mx-auto px-4 sm:px-6 py-12 space-y-8">
  <div class="max-w-2xl">
    <h2 class="text-2xl sm:text-3xl font-bold">Services & Starting Prices</h2>
    <p class="text-muted text-sm mt-1">From small businesses to custom portals — transparent pricing with no hidden fees.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <?php foreach ($services as $s): ?>
      <div class="liquid-glass rounded-2xl p-6 flex flex-col justify-between space-y-4">
        <div class="space-y-2">
          <span class="inline-block text-[11px] uppercase tracking-wider text-muted"><?= e($s['category']) ?></span>
          <h3 class="font-bold text-lg"><?= e($s['title']) ?></h3>
          <p class="text-xs text-muted leading-relaxed"><?= e($s['short_desc']) ?></p>
        </div>
        <div class="pt-4 border-t border-white/10 flex items-center justify-between">
          <div class="text-sm font-bold">From ₹<?= number_format((float)$s['starting_price'], 0) ?></div>
          <a href="#contact" class="text-xs font-semibold underline">Enquire</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/our_works_section.php'; ?>


<!-- AI VOICE / CALLING AGENT SECTION -->
<section id="ai-calling" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
  <div class="liquid-glass rounded-3xl p-8 sm:p-12 text-center space-y-4">
    <div class="inline-flex items-center gap-2 text-[11px] uppercase tracking-widest px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 font-semibold">
      Coming Soon
    </div>
    <h2 class="text-2xl sm:text-3xl font-bold">AI Voice &amp; Calling Agent</h2>
    <p class="text-sm text-muted max-w-2xl mx-auto">
      We are currently building automated voice reminders, lead follow-up calls, and multilingual appointment confirmations. This feature will launch soon.
    </p>
  </div>
</section>


      </div>

<!-- FAQ -->
<section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 py-12 space-y-6">
  <h2 class="text-2xl sm:text-3xl font-bold text-center">Frequently Asked Questions</h2>
  <div class="space-y-3">
    <?php foreach ($faqs as $f): ?>
      <details class="liquid-glass rounded-2xl p-5 group">
        <summary class="font-semibold text-sm cursor-pointer list-none flex justify-between items-center">
          <span><?= e($f['question']) ?></span>
          <span class="text-muted group-open:rotate-45 transition-transform">+</span>
        </summary>
        <p class="text-xs sm:text-sm text-muted mt-3 leading-relaxed"><?= e($f['answer']) ?></p>
      </details>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
