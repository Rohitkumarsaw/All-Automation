<?php
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = 'ROI Calculator (Illustrative) — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-12 space-y-6">
  <div class="space-y-2">
    <span class="inline-block text-[11px] px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 font-semibold">Illustrative / Estimate Only</span>
    <h1 class="text-2xl sm:text-3xl font-bold">Automation ROI Calculator</h1>
    <p class="text-sm text-muted">Andaza lagayein ki manual kaam automate karne se mahine aur saal mein kitna time aur paisa bach sakta hai.</p>
  </div>

  <div class="liquid-glass rounded-3xl p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
    <div class="space-y-5 text-sm">
      <div>
        <div class="flex justify-between mb-1"><span>Team members</span><strong id="tVal">5</strong></div>
        <input type="range" id="tRange" min="1" max="50" value="5" class="w-full" oninput="calcROI()">
      </div>
      <div>
        <div class="flex justify-between mb-1"><span>Manual hours / week (per person)</span><strong id="hVal">10</strong></div>
        <input type="range" id="hRange" min="2" max="35" value="10" class="w-full" oninput="calcROI()">
      </div>
      <div>
        <div class="flex justify-between mb-1"><span>Hourly cost (₹)</span><strong id="rVal">₹250</strong></div>
        <input type="range" id="rRange" min="100" max="2000" step="50" value="250" class="w-full" oninput="calcROI()">
      </div>
    </div>

    <div class="liquid-glass rounded-2xl p-6 space-y-3 text-center">
      <div class="text-xs uppercase tracking-wider text-muted">Estimated Annual Savings (~70% automated)</div>
      <div id="roiOut" class="text-3xl sm:text-4xl font-bold">₹4,55,000</div>
      <div id="roiHours" class="text-xs text-muted">~1,820 hours saved / year</div>
      <a href="/index.php#contact" class="inline-block btn-primary px-5 py-2.5 rounded-xl text-xs mt-2">Discuss Your Project →</a>
    </div>
  </div>
</section>
<script>
function calcROI() {
  const t = +document.getElementById('tRange').value;
  const h = +document.getElementById('hRange').value;
  const r = +document.getElementById('rRange').value;
  document.getElementById('tVal').innerText = t;
  document.getElementById('hVal').innerText = h;
  document.getElementById('rVal').innerText = '₹' + r.toLocaleString('en-IN');
  const hrs = Math.round(t * h * 52 * 0.70);
  const save = hrs * r;
  document.getElementById('roiHours').innerText = '~' + hrs.toLocaleString('en-IN') + ' hours saved / year';
  document.getElementById('roiOut').innerText = '₹' + save.toLocaleString('en-IN');
}
calcROI();
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
