<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php'; ?>

<section class="max-w-5xl mx-auto px-4 sm:px-6 pt-14 pb-20 space-y-10">
  <div class="text-center space-y-3">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-cyan-500/10 border border-cyan-500/20 text-cyan-400">
      ALL AUTOMATION • Branded Domain Suite
    </div>
    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight">
      Find &amp; Register Your <span class="bg-gradient-to-r from-cyan-400 to-purple-400 bg-clip-text text-transparent">Perfect Domain</span>
    </h1>
    <p class="text-sm sm:text-base opacity-75 max-w-2xl mx-auto">
      Instant availability check across .com, .in, .net, .io, and .co with transparent pricing and guided DNS setup.
    </p>
  </div>

  <!-- Search Bar -->
  <form onsubmit="searchDomain(event)" class="max-w-2xl mx-auto flex flex-col sm:flex-row gap-3">
    <input id="domain-input" type="text" placeholder="Enter your brand name (e.g. mybrand.com)" required
      class="flex-1 rounded-2xl px-5 py-4 text-sm sm:text-base border border-slate-300/30 bg-white/10 backdrop-blur-md focus:outline-none focus:border-cyan-400">
    <button id="domain-search-btn" type="submit"
      class="px-7 py-4 rounded-2xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 transition">
      Search Domain
    </button>
  </form>

  <!-- Results -->
  <div id="domain-results" class="space-y-3"></div>

  <!-- Cart / Checkout Drawer -->
  <div id="domain-cart" class="hidden rounded-3xl border border-cyan-400/40 bg-slate-900/80 backdrop-blur-xl p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div>
        <div class="text-xs uppercase tracking-wider text-cyan-300">ALL AUTOMATION Checkout</div>
        <div id="cart-domain" class="text-xl font-bold text-white"></div>
      </div>
      <div class="text-right">
        <div class="text-xs text-slate-400">1-Year Price (Locked 10 min)</div>
        <div id="cart-price" class="text-2xl font-bold text-emerald-400"></div>
      </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <input id="buyer-name" type="text" placeholder="Full Name" class="rounded-xl px-4 py-3 text-sm bg-slate-950/70 border border-white/15 text-white">
      <input id="buyer-email" type="email" placeholder="Billing Email" class="rounded-xl px-4 py-3 text-sm bg-slate-950/70 border border-white/15 text-white">
    </div>
    <button id="checkout-btn" type="button" onclick="completeDomainOrder()"
      class="w-full py-3.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-95 transition">
      Confirm Payment &amp; Register Domain
    </button>
    <div id="checkout-msg" class="hidden text-xs text-center"></div>
  </div>
</section>

<script>
let selectedQuote = null;

async function searchDomain(e) {
  e.preventDefault();
  const q = document.getElementById('domain-input').value.trim();
  const resBox = document.getElementById('domain-results');
  const btn = document.getElementById('domain-search-btn');
  if (!q) return;

  btn.disabled = true;
  btn.textContent = 'Checking...';
  resBox.innerHTML = '<div class="text-center text-sm opacity-70 py-6">Checking availability...</div>';

  try {
    const r = await fetch('api/check-domain.php?domain=' + encodeURIComponent(q));
    const data = await r.json();
    if (!data.ok) throw new Error(data.error || 'Search failed');

    resBox.innerHTML = data.results.map(item => `
      <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-300/20 bg-white/5 backdrop-blur-md p-4">
        <div class="flex items-center gap-3">
          <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold ${item.available ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/25' : 'bg-rose-500/15 text-rose-400 border border-rose-500/25'}">
            ${item.available ? 'Available' : 'Taken'}
          </span>
          <span class="font-semibold text-base">${item.domain}</span>
        </div>
        <div class="flex items-center gap-4">
          <span class="font-bold text-base">₹${Number(item.price_inr).toLocaleString('en-IN')}<span class="text-xs font-normal opacity-60">/yr</span></span>
          ${item.available
            ? `<button onclick="lockQuote('${item.domain}')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-cyan-400 text-slate-950 hover:opacity-90 transition">Select</button>`
            : `<button disabled class="px-4 py-2 rounded-xl text-xs font-semibold opacity-40 border border-current cursor-not-allowed">Unavailable</button>`
          }
        </div>
      </div>
    `).join('');
  } catch (err) {
    resBox.innerHTML = `<div class="rounded-xl bg-rose-500/15 border border-rose-500/30 p-4 text-xs text-rose-300">${err.message}</div>`;
  } finally {
    btn.disabled = false;
    btn.textContent = 'Search Domain';
  }
}

async function lockQuote(domain) {
  const cart = document.getElementById('domain-cart');
  const msg = document.getElementById('checkout-msg');
  msg.classList.add('hidden');

  const r = await fetch('api/quote.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ domain, period: 1 })
  });
  const q = await r.json();
  if (!q.ok) { alert(q.error || 'Could not lock price'); return; }

  selectedQuote = q;
  document.getElementById('cart-domain').textContent = q.domain;
  document.getElementById('cart-price').textContent = '₹' + Number(q.price_inr).toLocaleString('en-IN');
  cart.classList.remove('hidden');
  cart.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

async function completeDomainOrder() {
  if (!selectedQuote) return;
  const name = document.getElementById('buyer-name').value.trim();
  const email = document.getElementById('buyer-email').value.trim();
  const msg = document.getElementById('checkout-msg');
  const btn = document.getElementById('checkout-btn');

  if (!name || !email) {
    msg.className = 'text-xs text-center text-rose-300';
    msg.textContent = 'Please enter your name and billing email.';
    msg.classList.remove('hidden');
    return;
  }

  const amountInr = Number(selectedQuote.priceInr || selectedQuote.price_inr || selectedQuote.amount_inr || selectedQuote.finalPriceInr || 999);
  btn.disabled = true;
  btn.textContent = 'Creating Payment Order...';

  async function finalizeRegistration(orderId, paymentId, signature) {
    btn.textContent = 'Registering Domain...';
    const r = await fetch('api/register.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        domain: selectedQuote.domain,
        quoteToken: selectedQuote.quoteToken,
        amount_inr: amountInr,
        orderId,
        paymentId,
        signature,
        name,
        email
      })
    });
    const out = await r.json();
    if (!out.ok) throw new Error(out.error || 'Registration failed');
    msg.className = 'text-xs text-center text-emerald-400';
    msg.textContent = `✓ ${out.message}`;
    msg.classList.remove('hidden');
  }

  try {
    const ordRes = await fetch('api/create-order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        domain: selectedQuote.domain,
        amount_inr: amountInr
      })
    });
    const ord = await ordRes.json();
    if (!ord.ok) throw new Error(ord.error || 'Could not initiate payment');

    // Sandbox fallback if Razorpay keys are empty in Admin Settings
    if (ord.mode === 'sandbox' || !ord.key_id) {
      await finalizeRegistration(ord.order_id, 'SANDBOX_PAY_' + Date.now(), '');
      btn.disabled = false;
      btn.textContent = 'Confirm Payment & Register Domain';
      return;
    }

    // Real Razorpay Checkout Popup
    const rzp = new Razorpay({
      key: ord.key_id,
      amount: ord.amount,
      currency: 'INR',
      name: 'ALL AUTOMATION',
      description: 'Domain Registration: ' + selectedQuote.domain,
      order_id: ord.order_id,
      prefill: { name, email },
      theme: { color: '#06b6d4' },
      handler: async function (resp) {
        try {
          await finalizeRegistration(resp.razorpay_order_id, resp.razorpay_payment_id, resp.razorpay_signature);
        } catch (err) {
          msg.className = 'text-xs text-center text-rose-300';
          msg.textContent = err.message;
          msg.classList.remove('hidden');
        } finally {
          btn.disabled = false;
          btn.textContent = 'Confirm Payment & Register Domain';
        }
      },
      modal: {
        ondismiss: function () {
          btn.disabled = false;
          btn.textContent = 'Confirm Payment & Register Domain';
        }
      }
    });
    rzp.open();
  } catch (err) {
    msg.className = 'text-xs text-center text-rose-300';
    msg.textContent = err.message;
    msg.classList.remove('hidden');
    btn.disabled = false;
    btn.textContent = 'Confirm Payment & Register Domain';
  }
}
</script>

<?php ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php
require_once __DIR__ . '/includes/footer.php'; ?>
