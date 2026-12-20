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
<section id="hero" class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-12 sm:pt-20 pb-14 overflow-hidden">
  <!-- Subtle ambient glow -->
  <div class="pointer-events-none absolute -top-24 left-1/4 h-72 w-72 rounded-full bg-cyan-500/15 blur-3xl"></div>
  <div class="pointer-events-none absolute top-10 right-1/4 h-72 w-72 rounded-full bg-purple-500/15 blur-3xl"></div>

  <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
    <!-- Left: Value Proposition & CTAs -->
    <div class="lg:col-span-7 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide bg-white/5 border border-white/10 text-cyan-300 backdrop-blur-md">
        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span>Engineering • Automation • AI Systems</span>
      </div>

      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-[1.08] text-white">
        Custom Web, Mobile Apps &amp;
        <span class="bg-gradient-to-r from-cyan-400 via-sky-300 to-purple-400 bg-clip-text text-transparent">AI Automation</span>
        Built to Scale.
      </h1>

      <p class="text-base sm:text-lg text-slate-700 dark:text-slate-300/90 max-w-2xl leading-relaxed">
        We design and ship high-converting digital products, internal dashboards, and autonomous workflows for ambitious teams—engineered for speed, reliability, and measurable ROI.
      </p>

      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a href="#book-call" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-semibold text-sm bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 shadow-lg shadow-cyan-500/20 transition transform hover:-translate-y-0.5">
          Book a Discovery Call
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
        <a href="#sandbox" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-semibold text-sm text-white bg-white/5 hover:bg-white/10 border border-white/15 backdrop-blur-md transition transform hover:-translate-y-0.5">
          Explore Live Demos
        </a>
      </div>

      <!-- SLA Metrics -->
      <div class="grid grid-cols-3 gap-4 max-w-lg pt-4 border-t border-white/10">
        <div>
          <div class="text-lg sm:text-xl font-bold text-white">&lt;2s</div>
          <div class="text-xs text-slate-400">Load Time</div>
        </div>
        <div>
          <div class="text-lg sm:text-xl font-bold text-white">99.98%</div>
          <div class="text-xs text-slate-400">Uptime SLA</div>
        </div>
        <div>
          <div class="text-lg sm:text-xl font-bold text-white">24h</div>
          <div class="text-xs text-slate-400">Response SLA</div>
        </div>
      </div>
    </div>

    <!-- Right: Animated Glassmorphic Product Preview Card -->
    <div class="lg:col-span-5">
      <div class="relative liquid-glass rounded-2xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-5 sm:p-6 shadow-2xl transition duration-500 hover:-translate-y-1">
        <!-- Top Window Bar -->
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-white/10">
          <div class="flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
            <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
          </div>
          <span class="text-[11px] font-mono text-slate-400">automation.live // cluster-01</span>
          <span class="inline-flex items-center gap-1 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Live
          </span>
        </div>

        <!-- Mini Metrics Grid -->
        <div class="grid grid-cols-2 gap-3 mb-4">
          <div class="rounded-xl bg-white/5 border border-white/10 p-3.5">
            <div class="text-[11px] text-slate-400">Workflows Executed</div>
            <div class="text-xl font-bold text-white mt-1">12,480</div>
            <div class="text-[11px] text-emerald-400 mt-0.5">+38.4% this month</div>
          </div>
          <div class="rounded-xl bg-white/5 border border-white/10 p-3.5">
            <div class="text-[11px] text-slate-400">Avg. Latency</div>
            <div class="text-xl font-bold text-white mt-1">142ms</div>
            <div class="text-[11px] text-cyan-300 mt-0.5">Optimal throughput</div>
          </div>
        </div>

        <!-- Animated Activity Pipeline -->
        <div class="space-y-2.5">
          <div class="flex items-center justify-between rounded-xl bg-white/[0.04] border border-white/10 px-3.5 py-2.5">
            <div class="flex items-center gap-2.5">
              <span class="h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
              <span class="text-xs font-medium text-slate-200">AI Lead Qualification</span>
            </div>
            <span class="text-[11px] font-mono text-cyan-300">Active</span>
          </div>
          <div class="flex items-center justify-between rounded-xl bg-white/[0.04] border border-white/10 px-3.5 py-2.5">
            <div class="flex items-center gap-2.5">
              <span class="h-2 w-2 rounded-full bg-purple-400"></span>
              <span class="text-xs font-medium text-slate-200">Checkout &amp; CRM Sync</span>
            </div>
            <span class="text-[11px] font-mono text-purple-300">99.98%</span>
          </div>
          <div class="flex items-center justify-between rounded-xl bg-white/[0.04] border border-white/10 px-3.5 py-2.5">
            <div class="flex items-center gap-2.5">
              <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
              <span class="text-xs font-medium text-slate-200">WhatsApp &amp; Voice Agent</span>
            </div>
            <span class="text-[11px] font-mono text-emerald-300">Synced</span>
          </div>
        </div>

        <!-- Mini Progress Bar -->
        <div class="mt-4 pt-4 border-t border-white/10">
          <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1.5">
            <span>System Efficiency</span>
            <span class="text-white font-semibold">96%</span>
          </div>
          <div class="h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
            <div class="h-full w-[96%] rounded-full bg-gradient-to-r from-cyan-400 to-purple-500 animate-pulse"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Trust Strip: 5 Client Industry Badges -->
  <div class="mt-14 pt-8 border-t border-white/10">
    <p class="text-center text-xs uppercase tracking-[0.2em] text-slate-400 mb-5">
      Built for high-growth teams across 5 core industries
    </p>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
      <div class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs sm:text-sm font-medium text-slate-200 hover:border-cyan-400/40 transition">
        <span>SaaS &amp; B2B</span>
      </div>
      <div class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs sm:text-sm font-medium text-slate-200 hover:border-cyan-400/40 transition">
        <span>E-Commerce</span>
      </div>
      <div class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs sm:text-sm font-medium text-slate-200 hover:border-cyan-400/40 transition">
        <span>FinTech</span>
      </div>
      <div class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs sm:text-sm font-medium text-slate-200 hover:border-cyan-400/40 transition">
        <span>Healthcare</span>
      </div>
      <div class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs sm:text-sm font-medium text-slate-200 hover:border-cyan-400/40 transition col-span-2 sm:col-span-1">
        <span>Logistics</span>
      </div>
    </div>
  </div>
</section>

<section id="sandbox" class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 space-y-8">
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-cyan-300">
      Interactive Product Demos
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      Explore Our Live <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Architecture &amp; Sandboxes</span>
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Switch between industries to test live dashboards, checkout flows, ROI projections, and our cloud stack.
    </p>
  </div>

  <!-- Industry Switcher Tabs -->
  <div class="flex flex-wrap items-center justify-center gap-2 p-1.5 rounded-2xl bg-white/[0.04] border border-white/10 backdrop-blur-md w-fit mx-auto">
    <button type="button" onclick="switchSandboxTab('saas', this)" class="sandbox-tab active px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950">
      SaaS
    </button>
    <button type="button" onclick="switchSandboxTab('ecommerce', this)" class="sandbox-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5">
      E-Commerce
    </button>
    <button type="button" onclick="switchSandboxTab('fintech', this)" class="sandbox-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5">
      FinTech (ROI Calc)
    </button>
    <button type="button" onclick="switchSandboxTab('architecture', this)" class="sandbox-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5">
      Architecture
    </button>
  </div>

  <!-- Sandbox Panel Container -->
  <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-6 sm:p-8 shadow-2xl">

    <!-- 1. SaaS Tab -->
    <div id="tab-saas" class="sandbox-panel space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div>
          <h3 class="text-lg font-bold text-white">Live MRR &amp; Growth Dashboard</h3>
          <p class="text-xs text-slate-400">Real-time recurring revenue telemetry preview</p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">
          <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span> Live Stream
        </span>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4">
          <div class="text-xs text-slate-400">Monthly Recurring Revenue</div>
          <div class="text-2xl font-bold text-white mt-1">₹18.4L</div>
          <div class="text-xs text-emerald-400 mt-1">↑ +24.6% MoM</div>
        </div>
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4">
          <div class="text-xs text-slate-400">Active Workspaces</div>
          <div class="text-2xl font-bold text-white mt-1">1,284</div>
          <div class="text-xs text-cyan-300 mt-1">98.2% retention</div>
        </div>
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4">
          <div class="text-xs text-slate-400">Net Revenue Churn</div>
          <div class="text-2xl font-bold text-white mt-1">1.1%</div>
          <div class="text-xs text-purple-300 mt-1">Industry best &lt;2%</div>
        </div>
      </div>

      <!-- Growth Curve SVG -->
      <div class="rounded-2xl bg-white/[0.03] border border-white/10 p-5">
        <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
          <span>6-Month MRR Growth Curve</span>
          <span class="text-cyan-300 font-mono">Q1 – Q2 2026</span>
        </div>
        <svg viewBox="0 0 600 180" class="w-full h-44 overflow-visible">
          <defs>
            <linearGradient id="mrrGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#22d3ee" stop-opacity="0.35"/>
              <stop offset="100%" stop-color="#a855f7" stop-opacity="0.02"/>
            </linearGradient>
          </defs>
          <path d="M0,150 C90,145 140,120 220,105 C300,90 360,65 440,50 C510,36 550,25 600,15 L600,180 L0,180 Z" fill="url(#mrrGrad)"/>
          <path d="M0,150 C90,145 140,120 220,105 C300,90 360,65 440,50 C510,36 550,25 600,15" fill="none" stroke="#22d3ee" stroke-width="3" stroke-linecap="round"/>
          <circle cx="220" cy="105" r="4" fill="#22d3ee"/>
          <circle cx="440" cy="50" r="4" fill="#c084fc"/>
          <circle cx="600" cy="15" r="5" fill="#34d399"/>
        </svg>
      </div>
    </div>

    <!-- 2. E-Commerce Tab -->
    <div id="tab-ecommerce" class="sandbox-panel hidden space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div>
          <h3 class="text-lg font-bold text-white">One-Tap Checkout Funnel</h3>
          <p class="text-xs text-slate-400">Interactive conversion steps designed to cut cart abandonment</p>
        </div>
        <button type="button" onclick="simulateCheckout()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 transition">
          Simulate One-Tap Checkout
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div id="ec-step-1" class="ec-step rounded-2xl bg-cyan-500/10 border border-cyan-400/40 p-4 space-y-2 transition">
          <div class="text-xs font-mono text-cyan-300">STEP 01</div>
          <div class="font-semibold text-white">Smart Cart</div>
          <div class="text-xs text-slate-300">2 items • Auto-coupon applied</div>
        </div>
        <div id="ec-step-2" class="ec-step rounded-2xl bg-white/[0.04] border border-white/10 p-4 space-y-2 transition">
          <div class="text-xs font-mono text-slate-400">STEP 02</div>
          <div class="font-semibold text-white">Instant Address</div>
          <div class="text-xs text-slate-400">Auto-filled via mobile OTP</div>
        </div>
        <div id="ec-step-3" class="ec-step rounded-2xl bg-white/[0.04] border border-white/10 p-4 space-y-2 transition">
          <div class="text-xs font-mono text-slate-400">STEP 03</div>
          <div class="font-semibold text-white">UPI / Card Pay</div>
          <div class="text-xs text-slate-400">1-tap Razorpay / Stripe</div>
        </div>
        <div id="ec-step-4" class="ec-step rounded-2xl bg-white/[0.04] border border-white/10 p-4 space-y-2 transition">
          <div class="text-xs font-mono text-slate-400">STEP 04</div>
          <div class="font-semibold text-white">Confirmed</div>
          <div class="text-xs text-slate-400">WhatsApp &amp; Email receipt</div>
        </div>
      </div>

      <div id="ec-status" class="rounded-xl bg-white/[0.04] border border-white/10 px-4 py-3 text-xs text-slate-300">
        Click <strong class="text-white">"Simulate One-Tap Checkout"</strong> to watch the funnel animate in real time.
      </div>
    </div>

    <!-- 3. FinTech Tab (Interactive ROI Calculator) -->
    <div id="tab-fintech" class="sandbox-panel hidden space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div>
          <h3 class="text-lg font-bold text-white">Interactive ROI Calculator</h3>
          <p class="text-xs text-slate-400">Adjust sliders to estimate incremental monthly &amp; annual revenue lift</p>
        </div>
        <!-- Currency Toggle -->
        <div class="inline-flex items-center p-1 rounded-xl bg-white/5 border border-white/10">
          <button type="button" id="curr-inr" onclick="setRoiCurrency('INR')" class="px-3 py-1 rounded-lg text-xs font-semibold bg-cyan-400 text-slate-950 transition">₹ INR</button>
          <button type="button" id="curr-usd" onclick="setRoiCurrency('USD')" class="px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition">$ USD</button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <!-- Sliders -->
        <div class="lg:col-span-6 space-y-5">
          <div class="space-y-2">
            <div class="flex justify-between text-xs">
              <label for="roi-traffic" class="text-slate-300 font-medium">Monthly Traffic / Leads</label>
              <span id="roi-traffic-val" class="text-cyan-300 font-mono font-semibold">25,000</span>
            </div>
            <input id="roi-traffic" type="range" min="1000" max="200000" step="1000" value="25000" oninput="updateRoiCalc()" class="w-full accent-cyan-400 cursor-pointer">
          </div>

          <div class="space-y-2">
            <div class="flex justify-between text-xs">
              <label for="roi-lift" class="text-slate-300 font-medium">Conversion Rate Lift (%)</label>
              <span id="roi-lift-val" class="text-purple-300 font-mono font-semibold">1.5%</span>
            </div>
            <input id="roi-lift" type="range" min="0.2" max="5.0" step="0.1" value="1.5" oninput="updateRoiCalc()" class="w-full accent-purple-400 cursor-pointer">
          </div>

          <div class="space-y-2">
            <div class="flex justify-between text-xs">
              <label for="roi-aov" class="text-slate-300 font-medium">Avg Order Value</label>
              <span id="roi-aov-val" class="text-emerald-300 font-mono font-semibold">₹2,500</span>
            </div>
            <input id="roi-aov" type="range" min="500" max="50000" step="500" value="2500" oninput="updateRoiCalc()" class="w-full accent-emerald-400 cursor-pointer">
          </div>
        </div>

        <!-- Output & Dynamic Chart -->
        <div class="lg:col-span-6 space-y-4">
          <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4">
              <div class="text-xs text-slate-400">Est. Monthly Lift</div>
              <div id="roi-monthly" class="text-xl sm:text-2xl font-bold text-white mt-1">₹9,37,500</div>
            </div>
            <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4">
              <div class="text-xs text-slate-400">Est. Annual Lift</div>
              <div id="roi-annual" class="text-xl sm:text-2xl font-bold text-emerald-400 mt-1">₹1.12 Cr</div>
            </div>
          </div>

          <div class="rounded-2xl bg-white/[0.03] border border-white/10 p-4 space-y-3">
            <div class="flex justify-between text-[11px] text-slate-400">
              <span>Projected Cumulative Growth</span>
              <span>Q1 → Q4</span>
            </div>
            <div class="grid grid-cols-4 gap-3 items-end h-28 pt-2">
              <div class="flex flex-col items-center gap-1 h-full justify-end">
                <div id="bar-q1" class="w-full rounded-t-lg bg-cyan-500/70 transition-all duration-300" style="height: 28%"></div>
                <span class="text-[10px] text-slate-400">Q1</span>
              </div>
              <div class="flex flex-col items-center gap-1 h-full justify-end">
                <div id="bar-q2" class="w-full rounded-t-lg bg-sky-500/80 transition-all duration-300" style="height: 50%"></div>
                <span class="text-[10px] text-slate-400">Q2</span>
              </div>
              <div class="flex flex-col items-center gap-1 h-full justify-end">
                <div id="bar-q3" class="w-full rounded-t-lg bg-purple-500/80 transition-all duration-300" style="height: 75%"></div>
                <span class="text-[10px] text-slate-400">Q3</span>
              </div>
              <div class="flex flex-col items-center gap-1 h-full justify-end">
                <div id="bar-q4" class="w-full rounded-t-lg bg-emerald-400/90 transition-all duration-300" style="height: 100%"></div>
                <span class="text-[10px] text-slate-400">Q4</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. Architecture Tab -->
    <div id="tab-architecture" class="sandbox-panel hidden space-y-6">
      <div class="border-b border-white/10 pb-4">
        <h3 class="text-lg font-bold text-white">Modern Cloud Stack &amp; Compliance</h3>
        <p class="text-xs text-slate-400">Production-grade infrastructure engineered for security and zero-downtime scaling</p>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 text-center hover:border-cyan-400/40 transition">
          <div class="text-lg font-bold text-white">AWS</div>
          <div class="text-xs text-slate-400 mt-1">Cloud Infrastructure</div>
        </div>
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 text-center hover:border-cyan-400/40 transition">
          <div class="text-lg font-bold text-white">Vercel / Netlify</div>
          <div class="text-xs text-slate-400 mt-1">Edge Deployment</div>
        </div>
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 text-center hover:border-cyan-400/40 transition">
          <div class="text-lg font-bold text-white">Node.js</div>
          <div class="text-xs text-slate-400 mt-1">API &amp; Microservices</div>
        </div>
        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-5 text-center hover:border-cyan-400/40 transition">
          <div class="text-lg font-bold text-white">Next.js</div>
          <div class="text-xs text-slate-400 mt-1">SSR / App Router</div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
        <div class="flex items-center gap-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-4">
          <div class="h-10 w-10 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-300 font-bold text-sm">SOC2</div>
          <div>
            <div class="text-sm font-semibold text-white">SOC 2 Ready Architecture</div>
            <div class="text-xs text-slate-400">Encrypted data at rest &amp; in transit, RBAC controls</div>
          </div>
        </div>
        <div class="flex items-center gap-4 rounded-2xl bg-sky-500/10 border border-sky-500/20 p-4">
          <div class="h-10 w-10 rounded-xl bg-sky-500/20 flex items-center justify-center text-sky-300 font-bold text-sm">GDPR</div>
          <div>
            <div class="text-sm font-semibold text-white">GDPR Compliance Ready</div>
            <div class="text-xs text-slate-400">Privacy-first data pipelines &amp; consent handling</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="case-studies" class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 space-y-8">
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-purple-300">
      Quantified Case Studies
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      Measurable Results, <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Engineered to Last</span>
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Real engineering outcomes across high-growth SaaS, E-Commerce, and FinTech platforms. Click any card for the full architecture breakdown.
    </p>
  </div>

  <!-- Filter Buttons -->
  <div class="flex flex-wrap items-center justify-center gap-2 p-1.5 rounded-2xl bg-white/[0.04] border border-white/10 backdrop-blur-md w-fit mx-auto">
    <button type="button" onclick="filterCases('all', this)" class="case-filter active px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950">All</button>
    <button type="button" onclick="filterCases('saas', this)" class="case-filter px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5">SaaS</button>
    <button type="button" onclick="filterCases('ecommerce', this)" class="case-filter px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5">E-Commerce</button>
    <button type="button" onclick="filterCases('fintech', this)" class="case-filter px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5">FinTech</button>
  </div>

  <!-- 3-Column Desktop / 1-Column Mobile Grid -->
  <div id="cases-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Case 1: SaaS -->
    <article onclick="openCaseModal(0)" data-industry="saas" class="case-card group cursor-pointer rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-6 space-y-5 hover:border-cyan-400/50 transition duration-300 hover:-translate-y-1 flex flex-col justify-between">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/20">SaaS</span>
          <span class="text-xs text-slate-400 group-hover:text-cyan-300 transition">View Details →</span>
        </div>
        <h3 class="text-lg font-bold text-white leading-snug">B2B Workflow Automation Portal</h3>
        <div class="space-y-2 text-xs leading-relaxed">
          <p class="text-slate-400"><strong class="text-slate-200">Problem:</strong> Manual onboarding and fragmented ticketing caused 18h+ response delays.</p>
          <p class="text-slate-400"><strong class="text-slate-200">Solution:</strong> Event-driven API hub with role-based dashboards and automated webhook pipelines.</p>
        </div>
        <div class="grid grid-cols-3 gap-2 pt-2">
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-emerald-400">+42%</div>
            <div class="text-[10px] text-slate-400">Conversion</div>
          </div>
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-cyan-300">99.98%</div>
            <div class="text-[10px] text-slate-400">Uptime</div>
          </div>
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-purple-300">3.2x</div>
            <div class="text-[10px] text-slate-400">Faster Load</div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap gap-1.5 pt-3 border-t border-white/10">
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">Next.js</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">Node.js</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">PostgreSQL</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">AWS</span>
      </div>
    </article>

    <!-- Case 2: E-Commerce -->
    <article onclick="openCaseModal(1)" data-industry="ecommerce" class="case-card group cursor-pointer rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-6 space-y-5 hover:border-purple-400/50 transition duration-300 hover:-translate-y-1 flex flex-col justify-between">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-purple-500/15 text-purple-300 border border-purple-500/20">E-Commerce</span>
          <span class="text-xs text-slate-400 group-hover:text-purple-300 transition">View Details →</span>
        </div>
        <h3 class="text-lg font-bold text-white leading-snug">One-Tap Headless Storefront &amp; Checkout</h3>
        <div class="space-y-2 text-xs leading-relaxed">
          <p class="text-slate-400"><strong class="text-slate-200">Problem:</strong> Slow mobile checkout (5.4s) led to high cart abandonment on 4G devices.</p>
          <p class="text-slate-400"><strong class="text-slate-200">Solution:</strong> Edge-cached storefront with instant OTP address autofill and UPI/Card express pay.</p>
        </div>
        <div class="grid grid-cols-3 gap-2 pt-2">
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-emerald-400">+38%</div>
            <div class="text-[10px] text-slate-400">Checkout Lift</div>
          </div>
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-cyan-300">1.3s</div>
            <div class="text-[10px] text-slate-400">Mobile LCP</div>
          </div>
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-purple-300">-44%</div>
            <div class="text-[10px] text-slate-400">Cart Drop-off</div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap gap-1.5 pt-3 border-t border-white/10">
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">React</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">Razorpay</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">Redis</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">Tailwind</span>
      </div>
    </article>

    <!-- Case 3: FinTech -->
    <article onclick="openCaseModal(2)" data-industry="fintech" class="case-card group cursor-pointer rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-6 space-y-5 hover:border-emerald-400/50 transition duration-300 hover:-translate-y-1 flex flex-col justify-between">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">FinTech</span>
          <span class="text-xs text-slate-400 group-hover:text-emerald-300 transition">View Details →</span>
        </div>
        <h3 class="text-lg font-bold text-white leading-snug">Automated Billing &amp; Settlement Engine</h3>
        <div class="space-y-2 text-xs leading-relaxed">
          <p class="text-slate-400"><strong class="text-slate-200">Problem:</strong> Manual invoice reconciliation across multiple gateways created weekly bottlenecks.</p>
          <p class="text-slate-400"><strong class="text-slate-200">Solution:</strong> Idempotent webhook engine with automated GST invoicing and real-time audit logs.</p>
        </div>
        <div class="grid grid-cols-3 gap-2 pt-2">
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-emerald-400">99.98%</div>
            <div class="text-[10px] text-slate-400">Uptime SLA</div>
          </div>
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-cyan-300">12 hrs</div>
            <div class="text-[10px] text-slate-400">Saved / Week</div>
          </div>
          <div class="rounded-xl bg-white/[0.04] border border-white/10 p-2.5 text-center">
            <div class="text-sm font-bold text-purple-300">140ms</div>
            <div class="text-[10px] text-slate-400">API Latency</div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap gap-1.5 pt-3 border-t border-white/10">
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">PHP / Node</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">MySQL</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">Webhooks</span>
        <span class="px-2.5 py-1 rounded-lg text-[10px] font-medium bg-white/5 text-slate-300 border border-white/10">RBAC</span>
      </div>
    </article>

  </div>
</section>

<section id="process" class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 space-y-10">
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-cyan-300">
      Delivery Process
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      5-Stage <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Predictable Engineering</span> Timeline
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Transparent sprints, documented milestones, and clear sign-off criteria from kickoff to post-launch growth.
    </p>
  </div>

  <!-- Horizontal on Desktop, Vertical Stack on Mobile -->
  <div class="relative">
    <!-- Desktop Connecting Line -->
    <div class="hidden lg:block absolute top-7 left-6 right-6 h-0.5 bg-gradient-to-r from-cyan-500/40 via-purple-500/40 to-emerald-500/40"></div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 relative">

      <!-- Stage 1 -->
      <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-5 space-y-4 hover:border-cyan-400/40 transition flex flex-col">
        <div class="flex items-center justify-between lg:flex-col lg:items-start gap-2">
          <div class="h-10 w-10 rounded-2xl bg-cyan-500/15 border border-cyan-400/40 flex items-center justify-center text-cyan-300 font-bold text-sm">01</div>
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/5 text-cyan-300 border border-white/10">Week 1</span>
        </div>
        <h3 class="text-base font-bold text-white leading-snug">Discovery &amp; Strategy</h3>
        <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed flex-1">
          <p><strong class="text-white">Deliverables:</strong> PRD, system architecture blueprint, milestone roadmap.</p>
          <p><strong class="text-white">Touchpoints:</strong> 2x strategy workshops &amp; scope alignment call.</p>
          <p><strong class="text-white">Tools:</strong> Notion, Jira, Lucidchart.</p>
        </div>
        <div class="pt-3 border-t border-white/10 text-[11px] text-emerald-300">
          <strong>Sign-off:</strong> Approved scope, timeline &amp; technical spec.
        </div>
      </div>

      <!-- Stage 2 -->
      <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-5 space-y-4 hover:border-sky-400/40 transition flex flex-col">
        <div class="flex items-center justify-between lg:flex-col lg:items-start gap-2">
          <div class="h-10 w-10 rounded-2xl bg-sky-500/15 border border-sky-400/40 flex items-center justify-center text-sky-300 font-bold text-sm">02</div>
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/5 text-sky-300 border border-white/10">Weeks 1–2</span>
        </div>
        <h3 class="text-base font-bold text-white leading-snug">UX/UI Prototyping</h3>
        <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed flex-1">
          <p><strong class="text-white">Deliverables:</strong> Wireframes, design tokens, interactive clickable prototype.</p>
          <p><strong class="text-white">Touchpoints:</strong> Mid-sprint design review &amp; feedback loop.</p>
          <p><strong class="text-white">Tools:</strong> Figma, FigJam.</p>
        </div>
        <div class="pt-3 border-t border-white/10 text-[11px] text-emerald-300">
          <strong>Sign-off:</strong> Final UI screens &amp; responsive flow approved.
        </div>
      </div>

      <!-- Stage 3 -->
      <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-5 space-y-4 hover:border-purple-400/40 transition flex flex-col">
        <div class="flex items-center justify-between lg:flex-col lg:items-start gap-2">
          <div class="h-10 w-10 rounded-2xl bg-purple-500/15 border border-purple-400/40 flex items-center justify-center text-purple-300 font-bold text-sm">03</div>
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/5 text-purple-300 border border-white/10">Weeks 2–6</span>
        </div>
        <h3 class="text-base font-bold text-white leading-snug">Agile Sprints &amp; Engineering</h3>
        <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed flex-1">
          <p><strong class="text-white">Deliverables:</strong> Production frontend, APIs, database schema &amp; integrations.</p>
          <p><strong class="text-white">Touchpoints:</strong> Weekly sprint demos &amp; staging link previews.</p>
          <p><strong class="text-white">Tools:</strong> Jira, GitHub, GitHub Actions.</p>
        </div>
        <div class="pt-3 border-t border-white/10 text-[11px] text-emerald-300">
          <strong>Sign-off:</strong> Feature-complete staging build passed UAT.
        </div>
      </div>

      <!-- Stage 4 -->
      <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-5 space-y-4 hover:border-amber-400/40 transition flex flex-col">
        <div class="flex items-center justify-between lg:flex-col lg:items-start gap-2">
          <div class="h-10 w-10 rounded-2xl bg-amber-500/15 border border-amber-400/40 flex items-center justify-center text-amber-300 font-bold text-sm">04</div>
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/5 text-amber-300 border border-white/10">Week 6–7</span>
        </div>
        <h3 class="text-base font-bold text-white leading-snug">QA &amp; Security Audit</h3>
        <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed flex-1">
          <p><strong class="text-white">Deliverables:</strong> Core Web Vitals report, cross-device QA &amp; security checklist.</p>
          <p><strong class="text-white">Touchpoints:</strong> Bug-bash review &amp; go-live readiness call.</p>
          <p><strong class="text-white">Tools:</strong> Lighthouse, GitHub Actions, Postman.</p>
        </div>
        <div class="pt-3 border-t border-white/10 text-[11px] text-emerald-300">
          <strong>Sign-off:</strong> Zero critical bugs &amp; green security checks.
        </div>
      </div>

      <!-- Stage 5 -->
      <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-5 space-y-4 hover:border-emerald-400/40 transition flex flex-col">
        <div class="flex items-center justify-between lg:flex-col lg:items-start gap-2">
          <div class="h-10 w-10 rounded-2xl bg-emerald-500/15 border border-emerald-400/40 flex items-center justify-center text-emerald-300 font-bold text-sm">05</div>
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/5 text-emerald-300 border border-white/10">Ongoing</span>
        </div>
        <h3 class="text-base font-bold text-white leading-snug">Launch &amp; Growth Support</h3>
        <div class="space-y-2.5 text-xs text-slate-300 leading-relaxed flex-1">
          <p><strong class="text-white">Deliverables:</strong> Zero-downtime deploy, monitoring, analytics &amp; handoff docs.</p>
          <p><strong class="text-white">Touchpoints:</strong> Monthly SLA review &amp; optimization roadmap.</p>
          <p><strong class="text-white">Tools:</strong> GitHub Actions, Uptime Monitor, GA4.</p>
        </div>
        <div class="pt-3 border-t border-white/10 text-[11px] text-emerald-300">
          <strong>Sign-off:</strong> Live production verification &amp; SLA active.
        </div>
      </div>

    </div>
  </div>
</section>

<section id="pricing" class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 space-y-10">
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-purple-300">
      Service Models
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      Flexible Engagement <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Models</span>
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Choose the delivery model that matches your product stage. Starting prices below are approximate ranges and can be tailored during discovery.
    </p>
  </div>

  <!-- 3-Tier Matrix -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

    <!-- Tier 1: Dedicated Product Squad -->
    <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 hover:border-cyan-400/40 transition">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/20">Tier 01 • Monthly Retainer</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Dedicated Product Squad</h3>
          <p class="text-xs text-slate-400 mt-1">Continuous engineering, scaling, and AI automation for funded or growing products.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹1.5L – ₹3.5L<span class="text-xs font-normal text-slate-400"> / month</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Post-seed startups, SaaS teams, and scaling e-commerce brands.</p>
          <p><strong class="text-white">Team Composition:</strong> Lead Architect, 1–2 Full-Stack Engineers, UI/UX Designer &amp; QA.</p>
          <p><strong class="text-white">Turnaround SLA:</strong> Weekly sprint releases &amp; 24h response SLA.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/15 transition">
        Select Dedicated Squad →
      </a>
    </div>

    <!-- Tier 2: Fixed-Scope MVP Build (Highlighted) -->
    <div class="relative rounded-3xl border border-cyan-400/50 bg-gradient-to-b from-slate-900/90 to-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 shadow-2xl shadow-cyan-500/10">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950">Tier 02 • Most Popular</span>
          <span class="text-[11px] text-cyan-300 font-medium">Milestone-Based</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Fixed-Scope MVP Build</h3>
          <p class="text-xs text-slate-300 mt-1">End-to-end design, build, and launch of a production-ready web or mobile app.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹75K – ₹2.5L<span class="text-xs font-normal text-slate-400"> / project</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-200 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Founders validating an MVP or businesses launching a new platform.</p>
          <p><strong class="text-white">Team Composition:</strong> Product Designer, Full-Stack/Mobile Developer &amp; QA Lead.</p>
          <p><strong class="text-white">Turnaround SLA:</strong> Typically 4–8 weeks with clear milestone sign-offs.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 shadow-lg shadow-cyan-500/20 transition">
        Start Fixed-Scope MVP →
      </a>
    </div>

    <!-- Tier 3: Technical Advisory / Rescue -->
    <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 hover:border-emerald-400/40 transition">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">Tier 03 • Hourly / Sprint Block</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Technical Advisory / Rescue</h3>
          <p class="text-xs text-slate-400 mt-1">Rapid audits, performance fixes, API rescues, or architecture guidance.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹2,500 – ₹6,000<span class="text-xs font-normal text-slate-400"> / hour</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Teams facing slow apps, broken deployments, or technical debt.</p>
          <p><strong class="text-white">Team Composition:</strong> Principal Architect / Senior Debugger (on-demand).</p>
          <p><strong class="text-white">Turnaround SLA:</strong> 24h triage &amp; same-week action plan.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/15 transition">
        Book Rescue Sprint →
      </a>
    </div>

  </div>
</section>

<section id="book-call" class="relative max-w-4xl mx-auto px-4 sm:px-6 py-16 space-y-8">
  <div class="text-center space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-emerald-300">
      Book a Discovery Call
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      Start Your Project in <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">4 Quick Steps</span>
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Tell us what you are building and lock a discovery slot instantly. Average response SLA: under 24 hours.
    </p>
  </div>

  <div class="rounded-3xl border border-white/15 bg-slate-900/70 backdrop-blur-xl p-6 sm:p-8 shadow-2xl space-y-6">
    <!-- Progress Bar -->
    <div class="space-y-2">
      <div class="flex justify-between text-[11px] font-medium text-slate-400">
        <span id="step-label">Step 1 of 4 • Project Type</span>
        <span id="step-percent" class="text-cyan-300">25%</span>
      </div>
      <div class="h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
        <div id="step-progress" class="h-full w-1/4 rounded-full bg-gradient-to-r from-cyan-400 to-purple-500 transition-all duration-300"></div>
      </div>
    </div>

    <div id="lead-error" class="hidden rounded-xl bg-rose-500/15 border border-rose-500/30 px-4 py-2.5 text-xs text-rose-200"></div>

    <!-- Step 1: Project Type Chips -->
    <div id="lead-step-1" class="lead-step space-y-5">
      <h3 class="text-lg font-bold text-white">What are you looking to build?</h3>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <button type="button" onclick="selectProjectType('Custom App', this)" class="project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-white/15 bg-white/[0.04] text-slate-200 hover:border-cyan-400/50 transition">Custom App</button>
        <button type="button" onclick="selectProjectType('Website', this)" class="project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-white/15 bg-white/[0.04] text-slate-200 hover:border-cyan-400/50 transition">Website</button>
        <button type="button" onclick="selectProjectType('AI Automation', this)" class="project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-white/15 bg-white/[0.04] text-slate-200 hover:border-cyan-400/50 transition">AI Automation</button>
        <button type="button" onclick="selectProjectType('White-Label Domain', this)" class="project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-white/15 bg-white/[0.04] text-slate-200 hover:border-cyan-400/50 transition">White-Label Domain</button>
      </div>
      <div class="flex justify-end pt-2">
        <button type="button" onclick="goLeadStep(2)" class="px-6 py-3 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 transition">Continue →</button>
      </div>
    </div>

    <!-- Step 2: Budget & Timeline -->
    <div id="lead-step-2" class="lead-step hidden space-y-5">
      <h3 class="text-lg font-bold text-white">Estimated budget &amp; timeline</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
          <label for="lead-budget" class="block text-xs font-medium text-slate-300">Budget Range</label>
          <select id="lead-budget" class="w-full rounded-xl bg-slate-950/70 border border-white/15 px-4 py-3 text-sm text-white focus:border-cyan-400 focus:outline-none">
            <option value="Under ₹50K">Under ₹50K (~0)</option>
            <option value="₹50K – ₹1.5L" selected>₹50K – ₹1.5L (~0 – <section id="pricing" class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 space-y-10">
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-purple-300">
      Service Models
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      Flexible Engagement <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Models</span>
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Choose the delivery model that matches your product stage. Starting prices below are approximate ranges and can be tailored during discovery.
    </p>
  </div>

  <!-- 3-Tier Matrix -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

    <!-- Tier 1: Dedicated Product Squad -->
    <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 hover:border-cyan-400/40 transition">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/20">Tier 01 • Monthly Retainer</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Dedicated Product Squad</h3>
          <p class="text-xs text-slate-400 mt-1">Continuous engineering, scaling, and AI automation for funded or growing products.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹1.5L – ₹3.5L<span class="text-xs font-normal text-slate-400"> / month</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Post-seed startups, SaaS teams, and scaling e-commerce brands.</p>
          <p><strong class="text-white">Team Composition:</strong> Lead Architect, 1–2 Full-Stack Engineers, UI/UX Designer &amp; QA.</p>
          <p><strong class="text-white">Turnaround SLA:</strong> Weekly sprint releases &amp; 24h response SLA.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/15 transition">
        Select Dedicated Squad →
      </a>
    </div>

    <!-- Tier 2: Fixed-Scope MVP Build (Highlighted) -->
    <div class="relative rounded-3xl border border-cyan-400/50 bg-gradient-to-b from-slate-900/90 to-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 shadow-2xl shadow-cyan-500/10">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950">Tier 02 • Most Popular</span>
          <span class="text-[11px] text-cyan-300 font-medium">Milestone-Based</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Fixed-Scope MVP Build</h3>
          <p class="text-xs text-slate-300 mt-1">End-to-end design, build, and launch of a production-ready web or mobile app.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹75K – ₹2.5L<span class="text-xs font-normal text-slate-400"> / project</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-200 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Founders validating an MVP or businesses launching a new platform.</p>
          <p><strong class="text-white">Team Composition:</strong> Product Designer, Full-Stack/Mobile Developer &amp; QA Lead.</p>
          <p><strong class="text-white">Turnaround SLA:</strong> Typically 4–8 weeks with clear milestone sign-offs.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 shadow-lg shadow-cyan-500/20 transition">
        Start Fixed-Scope MVP →
      </a>
    </div>

    <!-- Tier 3: Technical Advisory / Rescue -->
    <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 hover:border-emerald-400/40 transition">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">Tier 03 • Hourly / Sprint Block</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Technical Advisory / Rescue</h3>
          <p class="text-xs text-slate-400 mt-1">Rapid audits, performance fixes, API rescues, or architecture guidance.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹2,500 – ₹6,000<span class="text-xs font-normal text-slate-400"> / hour</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Teams facing slow apps, broken deployments, or technical debt.</p>
          <p><strong class="text-white">Team Composition:</strong> Principal Architect / Senior Debugger (on-demand).</p>
          <p><strong class="text-white">Turnaround SLA:</strong> 24h triage &amp; same-week action plan.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/15 transition">
        Book Rescue Sprint →
      </a>
    </div>

  </div>
</section>.8K)</option>
            <option value="₹1.5L – ₹5L">₹1.5L – ₹5L (~<section id="pricing" class="relative max-w-7xl mx-auto px-4 sm:px-6 py-16 space-y-10">
  <div class="text-center max-w-3xl mx-auto space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-purple-300">
      Service Models
    </div>
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
      Flexible Engagement <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Models</span>
    </h2>
    <p class="text-sm sm:text-base text-slate-400">
      Choose the delivery model that matches your product stage. Starting prices below are approximate ranges and can be tailored during discovery.
    </p>
  </div>

  <!-- 3-Tier Matrix -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

    <!-- Tier 1: Dedicated Product Squad -->
    <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 hover:border-cyan-400/40 transition">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/20">Tier 01 • Monthly Retainer</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Dedicated Product Squad</h3>
          <p class="text-xs text-slate-400 mt-1">Continuous engineering, scaling, and AI automation for funded or growing products.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹1.5L – ₹3.5L<span class="text-xs font-normal text-slate-400"> / month</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Post-seed startups, SaaS teams, and scaling e-commerce brands.</p>
          <p><strong class="text-white">Team Composition:</strong> Lead Architect, 1–2 Full-Stack Engineers, UI/UX Designer &amp; QA.</p>
          <p><strong class="text-white">Turnaround SLA:</strong> Weekly sprint releases &amp; 24h response SLA.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/15 transition">
        Select Dedicated Squad →
      </a>
    </div>

    <!-- Tier 2: Fixed-Scope MVP Build (Highlighted) -->
    <div class="relative rounded-3xl border border-cyan-400/50 bg-gradient-to-b from-slate-900/90 to-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 shadow-2xl shadow-cyan-500/10">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950">Tier 02 • Most Popular</span>
          <span class="text-[11px] text-cyan-300 font-medium">Milestone-Based</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Fixed-Scope MVP Build</h3>
          <p class="text-xs text-slate-300 mt-1">End-to-end design, build, and launch of a production-ready web or mobile app.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹75K – ₹2.5L<span class="text-xs font-normal text-slate-400"> / project</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-200 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Founders validating an MVP or businesses launching a new platform.</p>
          <p><strong class="text-white">Team Composition:</strong> Product Designer, Full-Stack/Mobile Developer &amp; QA Lead.</p>
          <p><strong class="text-white">Turnaround SLA:</strong> Typically 4–8 weeks with clear milestone sign-offs.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 shadow-lg shadow-cyan-500/20 transition">
        Start Fixed-Scope MVP →
      </a>
    </div>

    <!-- Tier 3: Technical Advisory / Rescue -->
    <div class="rounded-3xl border border-white/15 bg-slate-900/60 backdrop-blur-xl p-7 flex flex-col justify-between space-y-6 hover:border-emerald-400/40 transition">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/20">Tier 03 • Hourly / Sprint Block</span>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-white">Technical Advisory / Rescue</h3>
          <p class="text-xs text-slate-400 mt-1">Rapid audits, performance fixes, API rescues, or architecture guidance.</p>
        </div>
        <div class="pt-2 border-t border-white/10">
          <div class="text-xs text-slate-400">Starting Price Range</div>
          <div class="text-2xl font-bold text-white mt-0.5">~₹2,500 – ₹6,000<span class="text-xs font-normal text-slate-400"> / hour</span></div>
        </div>
        <div class="space-y-3 text-xs text-slate-300 leading-relaxed">
          <p><strong class="text-white">Ideal Stage:</strong> Teams facing slow apps, broken deployments, or technical debt.</p>
          <p><strong class="text-white">Team Composition:</strong> Principal Architect / Senior Debugger (on-demand).</p>
          <p><strong class="text-white">Turnaround SLA:</strong> 24h triage &amp; same-week action plan.</p>
        </div>
      </div>
      <a href="#book-call" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/15 transition">
        Book Rescue Sprint →
      </a>
    </div>

  </div>
</section>.8K – K)</option>
            <option value="₹5L+">₹5L+ (~K+)</option>
          </select>
        </div>
        <div class="space-y-2">
          <label for="lead-timeline" class="block text-xs font-medium text-slate-300">Target Timeline</label>
          <select id="lead-timeline" class="w-full rounded-xl bg-slate-950/70 border border-white/15 px-4 py-3 text-sm text-white focus:border-cyan-400 focus:outline-none">
            <option value="ASAP (2–3 weeks)">ASAP (2–3 weeks)</option>
            <option value="1–2 months" selected>1–2 months</option>
            <option value="3+ months">3+ months</option>
            <option value="Flexible / Advisory">Flexible / Advisory</option>
          </select>
        </div>
      </div>
      <div class="flex items-center justify-between pt-2">
        <button type="button" onclick="goLeadStep(1)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 border border-white/10 transition">← Back</button>
        <button type="button" onclick="goLeadStep(3)" class="px-6 py-3 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 transition">Continue →</button>
      </div>
    </div>

    <!-- Step 3: Name, Email & Optional Brief -->
    <div id="lead-step-3" class="lead-step hidden space-y-5">
      <h3 class="text-lg font-bold text-white">Where should we send your call invite?</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
          <label for="lead-name" class="block text-xs font-medium text-slate-300">Full Name *</label>
          <input id="lead-name" type="text" placeholder="Your name" class="w-full rounded-xl bg-slate-950/70 border border-white/15 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
        </div>
        <div class="space-y-2">
          <label for="lead-email" class="block text-xs font-medium text-slate-300">Work Email *</label>
          <input id="lead-email" type="email" placeholder="you@company.com" class="w-full rounded-xl bg-slate-950/70 border border-white/15 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
        </div>
      </div>
      <div class="space-y-2">
        <label for="lead-brief" class="block text-xs font-medium text-slate-300">Project Brief (Optional)</label>
        <textarea id="lead-brief" rows="3" placeholder="Share goals, links, or key features..." class="w-full rounded-xl bg-slate-950/70 border border-white/15 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-cyan-400 focus:outline-none"></textarea>
      </div>
      <div class="flex items-center justify-between pt-2">
        <button type="button" onclick="goLeadStep(2)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/5 border border-white/10 transition">← Back</button>
        <button id="lead-submit-btn" type="button" onclick="submitLeadForm()" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 transition">
          Confirm &amp; Open Calendar →
        </button>
      </div>
    </div>

    <!-- Step 4: Instant Calendar Embed Confirmation -->
    <div id="lead-step-4" class="lead-step hidden space-y-5 text-center">
      <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-xl mx-auto">✓</div>
      <div class="space-y-1">
        <h3 class="text-xl font-bold text-white">Brief Received! Pick Your Time Slot</h3>
        <p class="text-xs sm:text-sm text-slate-400">
          A summary has been queued for <strong class="text-cyan-300">hello@allautomation.in</strong>. Select a slot below to lock your discovery call:
        </p>
      </div>
      <div class="rounded-2xl border border-white/15 bg-slate-950/80 p-6 space-y-3">
        <p class="text-xs text-slate-400">Calendar Embed Placeholder (replace URL with client's Cal.com / Calendly link):</p>
        <div class="flex flex-wrap justify-center gap-3">
          <a href="mailto:hello@allautomation.in?subject=Discovery%20Call%20Booking" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-cyan-400 text-slate-950 hover:opacity-95 transition">Schedule via Email</a>
          <button type="button" onclick="resetLeadFlow()" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-200 bg-white/5 border border-white/10 hover:bg-white/10 transition">Start Another Inquiry</button>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const leadState = { project_type: "", budget: "", timeline: "", name: "", email: "", brief: "" };

function trackLeadEvent(eventName, payload) {
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({ event: eventName, ...payload });
  if (typeof window.gtag === "function") {
    window.gtag("event", eventName, payload);
  }
}

function showLeadError(msg) {
  const el = document.getElementById("lead-error");
  if (!msg) { el.classList.add("hidden"); el.textContent = ""; return; }
  el.textContent = msg;
  el.classList.remove("hidden");
}

function selectProjectType(type, btn) {
  leadState.project_type = type;
  document.querySelectorAll(".project-chip").forEach(c => {
    c.className = "project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-white/15 bg-white/[0.04] text-slate-200 hover:border-cyan-400/50 transition";
  });
  btn.className = "project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-cyan-400 bg-cyan-500/20 text-white transition";
  showLeadError("");
}

function goLeadStep(step) {
  showLeadError("");
  if (step === 2 && !leadState.project_type) {
    showLeadError("Please select a project type to continue.");
    return;
  }
  if (step === 3) {
    leadState.budget = document.getElementById("lead-budget").value;
    leadState.timeline = document.getElementById("lead-timeline").value;
  }

  document.querySelectorAll(".lead-step").forEach(s => s.classList.add("hidden"));
  document.getElementById("lead-step-" + step).classList.remove("hidden");

  const labels = {
    1: ["Step 1 of 4 • Project Type", "25%", "25%"],
    2: ["Step 2 of 4 • Budget & Timeline", "50%", "50%"],
    3: ["Step 3 of 4 • Your Details", "75%", "75%"],
    4: ["Step 4 of 4 • Book Your Slot", "100%", "100%"]
  };
  document.getElementById("step-label").textContent = labels[step][0];
  document.getElementById("step-percent").textContent = labels[step][1];
  document.getElementById("step-progress").style.width = labels[step][2];

  trackLeadEvent("lead_step_completed", { step: step, project_type: leadState.project_type });
}

async function submitLeadForm() {
  showLeadError("");
  const name = document.getElementById("lead-name").value.trim();
  const email = document.getElementById("lead-email").value.trim();
  const brief = document.getElementById("lead-brief").value.trim();

  if (!name || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showLeadError("Please enter a valid full name and email address.");
    return;
  }

  leadState.name = name;
  leadState.email = email;
  leadState.brief = brief;

  const btn = document.getElementById("lead-submit-btn");
  const oldText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = "Submitting...";

  try {
    const res = await fetch("api/book-call.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(leadState)
    });
    const out = await res.json();
    if (!out.ok) throw new Error(out.error || "Unable to submit right now.");
    trackLeadEvent("lead_form_submitted", { project_type: leadState.project_type, budget: leadState.budget });
    goLeadStep(4);
  } catch (err) {
    showLeadError(err.message || "Network error. Please try again.");
  } finally {
    btn.disabled = false;
    btn.innerHTML = oldText;
  }
}

function resetLeadFlow() {
  leadState.project_type = "";
  document.getElementById("lead-name").value = "";
  document.getElementById("lead-email").value = "";
  document.getElementById("lead-brief").value = "";
  document.querySelectorAll(".project-chip").forEach(c => {
    c.className = "project-chip px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold border border-white/15 bg-white/[0.04] text-slate-200 hover:border-cyan-400/50 transition";
  });
  goLeadStep(1);
}
</script>

<!-- Case Study Detail Modal -->
<div id="case-modal" onclick="if(event.target===this) closeCaseModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-md p-4">
  <div class="relative w-full max-w-2xl rounded-3xl border border-white/15 bg-slate-900/95 p-6 sm:p-8 shadow-2xl space-y-6 max-h-[90vh] overflow-y-auto">
    <button type="button" onclick="closeCaseModal()" aria-label="Close modal" class="absolute right-5 top-5 h-9 w-9 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-300 hover:text-white transition">✕</button>

    <div class="space-y-2 pr-10">
      <span id="modal-industry" class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/20">Industry</span>
      <h3 id="modal-title" class="text-2xl font-bold text-white">Case Study Title</h3>
    </div>

    <div class="space-y-4 text-sm">
      <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 space-y-1.5">
        <div class="text-xs font-semibold uppercase tracking-wider text-cyan-300">Architecture Overview</div>
        <p id="modal-arch" class="text-slate-300 leading-relaxed"></p>
      </div>

      <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 space-y-2">
        <div class="text-xs font-semibold uppercase tracking-wider text-purple-300">Key Deliverables</div>
        <ul id="modal-deliverables" class="list-disc list-inside text-slate-300 space-y-1 text-xs sm:text-sm"></ul>
      </div>

      <div class="rounded-2xl bg-gradient-to-r from-cyan-500/10 to-purple-500/10 border border-white/10 p-4 space-y-1.5">
        <div class="text-xs font-semibold uppercase tracking-wider text-emerald-300">Verified Client Quote</div>
        <p id="modal-quote" class="text-slate-200 italic text-sm leading-relaxed"></p>
        <div class="text-[11px] text-slate-400">— Verified client quote placeholder (to be updated after client sign-off)</div>
      </div>
    </div>
  </div>
</div>

<script>
const caseDetails = [
  {
    industry: "SaaS",
    title: "B2B Workflow Automation Portal",
    arch: "Multi-tenant web application backed by an event-driven REST/Webhook layer, async job queues, encrypted PostgreSQL storage, and CDN edge caching for sub-2-second global page loads.",
    deliverables: [
      "Custom role-based client & admin portal",
      "Automated onboarding & webhook orchestration",
      "Real-time analytics & SLA monitoring dashboard",
      "Automated CI/CD deployment & error tracking"
    ],
    quote: "\"[Insert verified client quote highlighting response-time reduction and onboarding conversion lift.]\""
  },
  {
    industry: "E-Commerce",
    title: "One-Tap Headless Storefront & Checkout",
    arch: "Edge-rendered frontend connected to a headless catalog API, Redis session/cart cache, OTP-based autofill microservice, and signed payment webhooks for instant order confirmation.",
    deliverables: [
      "Mobile-first storefront optimized for Core Web Vitals",
      "One-tap UPI/Card checkout funnel",
      "Automated WhatsApp & email order receipts",
      "Conversion tracking & funnel analytics"
    ],
    quote: "\"[Insert verified client quote highlighting mobile speed gains and checkout conversion lift.]\""
  },
  {
    industry: "FinTech",
    title: "Automated Billing & Settlement Engine",
    arch: "Idempotent webhook processing pipeline with atomic SQL transactions, role-based access control (RBAC), encrypted audit logs, and automated PDF invoice generation.",
    deliverables: [
      "Automated reconciliation across payment gateways",
      "GST-ready PDF invoice generator",
      "Real-time settlement status & dispute alerts",
      "Security audit & rate-limited API layer"
    ],
    quote: "\"[Insert verified client quote highlighting weekly hours saved and settlement accuracy.]\""
  }
];

function filterCases(industry, btn) {
  document.querySelectorAll('.case-filter').forEach(b => {
    b.className = 'case-filter px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5';
  });
  btn.className = 'case-filter active px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950';

  document.querySelectorAll('.case-card').forEach(card => {
    if (industry === 'all' || card.dataset.industry === industry) {
      card.classList.remove('hidden');
    } else {
      card.classList.add('hidden');
    }
  });
}

function openCaseModal(idx) {
  const data = caseDetails[idx];
  document.getElementById('modal-industry').textContent = data.industry;
  document.getElementById('modal-title').textContent = data.title;
  document.getElementById('modal-arch').textContent = data.arch;
  document.getElementById('modal-quote').textContent = data.quote;
  const list = document.getElementById('modal-deliverables');
  list.innerHTML = data.deliverables.map(d => `<li>${d}</li>`).join('');

  const modal = document.getElementById('case-modal');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

function closeCaseModal() {
  const modal = document.getElementById('case-modal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeCaseModal();
});
</script>

<script>
let roiCurrency = 'INR';
const USD_RATE = 84;

function switchSandboxTab(tab, btn) {
  document.querySelectorAll('.sandbox-panel').forEach(p => p.classList.add('hidden'));
  document.getElementById('tab-' + tab).classList.remove('hidden');

  document.querySelectorAll('.sandbox-tab').forEach(b => {
    b.className = 'sandbox-tab px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition text-slate-300 hover:text-white hover:bg-white/5';
  });
  btn.className = 'sandbox-tab active px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950';
}

function setRoiCurrency(curr) {
  roiCurrency = curr;
  const inrBtn = document.getElementById('curr-inr');
  const usdBtn = document.getElementById('curr-usd');
  if (curr === 'INR') {
    inrBtn.className = 'px-3 py-1 rounded-lg text-xs font-semibold bg-cyan-400 text-slate-950 transition';
    usdBtn.className = 'px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition';
  } else {
    usdBtn.className = 'px-3 py-1 rounded-lg text-xs font-semibold bg-cyan-400 text-slate-950 transition';
    inrBtn.className = 'px-3 py-1 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition';
  }
  updateRoiCalc();
}

function formatMoney(amountInr) {
  if (roiCurrency === 'USD') {
    const usd = amountInr / USD_RATE;
    return '$' + Math.round(usd).toLocaleString('en-US');
  }
  return '₹' + Math.round(amountInr).toLocaleString('en-IN');
}

function updateRoiCalc() {
  const traffic = parseFloat(document.getElementById('roi-traffic').value);
  const lift = parseFloat(document.getElementById('roi-lift').value);
  const aov = parseFloat(document.getElementById('roi-aov').value);

  document.getElementById('roi-traffic-val').textContent = traffic.toLocaleString('en-IN');
  document.getElementById('roi-lift-val').textContent = lift.toFixed(1) + '%';
  document.getElementById('roi-aov-val').textContent = formatMoney(aov);

  const monthlyLift = traffic * (lift / 100) * aov;
  const annualLift = monthlyLift * 12;

  document.getElementById('roi-monthly').textContent = formatMoney(monthlyLift);
  document.getElementById('roi-annual').textContent = formatMoney(annualLift);

  const intensity = Math.min(100, Math.max(20, (monthlyLift / 2500000) * 100));
  document.getElementById('bar-q1').style.height = Math.max(18, intensity * 0.35) + '%';
  document.getElementById('bar-q2').style.height = Math.max(28, intensity * 0.58) + '%';
  document.getElementById('bar-q3').style.height = Math.max(40, intensity * 0.80) + '%';
  document.getElementById('bar-q4').style.height = Math.max(55, intensity) + '%';
}

function simulateCheckout() {
  const steps = ['ec-step-1', 'ec-step-2', 'ec-step-3', 'ec-step-4'];
  const status = document.getElementById('ec-status');
  steps.forEach((id, i) => {
    const el = document.getElementById(id);
    el.className = 'ec-step rounded-2xl bg-white/[0.04] border border-white/10 p-4 space-y-2 transition';
    setTimeout(() => {
      el.className = 'ec-step rounded-2xl bg-emerald-500/15 border border-emerald-400/50 p-4 space-y-2 transition';
      if (i === 3) {
        status.innerHTML = '<span class="text-emerald-400 font-semibold">✓ Order confirmed in 1.4 seconds!</span> Automated WhatsApp &amp; Email receipts triggered.';
      }
    }, i * 350);
  });
}

updateRoiCalc();
</script>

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
<?php include __DIR__ . '/includes/aeo-comparison.php'; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

