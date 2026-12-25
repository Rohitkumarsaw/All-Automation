<?php
$aaCurrentPath = $_SERVER['REQUEST_URI'] ?? '';
$aaIsAdmin = strpos($aaCurrentPath, '/admin/') !== false;

if (!function_exists('aaNavActive')) {
    function aaNavActive(string $needle, string $current): string {
        return strpos($current, $needle) !== false ? 'is-active' : '';
    }
}
?>
<style>
  /* Theme-native Liquid Glass Rectangle Box for + FAB Menu */
  #aaFabWrap { position: relative; }
  #aaFabWrap .aa-fab-rect-box {
    position: fixed;
    left: 50%;
    bottom: 94px;
    transform: translateX(-50%) translateY(14px) scale(0.94);
    width: min(92vw, 316px);
    padding: 12px;
    border-radius: 22px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.22s ease, transform 0.24s cubic-bezier(0.2, 0.9, 0.3, 1);
    z-index: 90;
    background: rgba(255, 255, 255, 0.90);
    /* Inherits your site's frosted glass look */
    backdrop-filter: blur(26px) saturate(190%);
    -webkit-backdrop-filter: blur(26px) saturate(190%);
    box-shadow: 0 22px 48px -12px rgba(0, 0, 0, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.28);
  }
  .dark #aaFabWrap .aa-fab-rect-box,
  [data-theme="dark"] #aaFabWrap .aa-fab-rect-box {
    background: rgba(15, 23, 42, 0.92);
  }
  #aaFabWrap.open .aa-fab-rect-box {
    opacity: 1;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0) scale(1);
  }
  #aaFabWrap .aa-fab-tile {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 11px 6px;
    border-radius: 15px;
    font-size: 10.5px;
    font-weight: 600;
    text-decoration: none;
    color: inherit;
    background: rgba(128, 128, 160, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.14);
    transition: background 0.18s ease, transform 0.18s ease, border-color 0.18s ease;
  }
  #aaFabWrap .aa-fab-tile:hover,
  #aaFabWrap .aa-fab-tile:active {
    background: rgba(0, 229, 255, 0.14);
    border-color: rgba(0, 229, 255, 0.38);
    transform: scale(0.96);
  }
  #aaFabWrap .aa-fab-tile svg {
    width: 19px;
    height: 19px;
    opacity: 0.92;
  }
  #aaFabWrap .aa-fab-tile.is-danger {
    color: #f43f5e;
    background: rgba(244, 63, 94, 0.10);
    border-color: rgba(244, 63, 94, 0.26);
  }
  #aaFabWrap .aa-fab-tile.is-danger:hover,
  #aaFabWrap .aa-fab-tile.is-danger:active {
    background: rgba(244, 63, 94, 0.20);
    border-color: rgba(244, 63, 94, 0.45);
  }
  #aaFabWrap.open .aa-fab-btn svg {
    transform: rotate(45deg);
    transition: transform 0.2s ease;
  }
  #aaFabWrap .aa-fab-btn svg {
    transition: transform 0.2s ease;
  }
</style>

<nav class="aa-bottom-dock md:hidden" aria-label="Bottom Navigation">
  <?php if ($aaIsAdmin): ?>
    <a href="/admin/dashboard.php" class="aa-dock-item <?= aaNavActive('/admin/dashboard.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
      <span>Home</span>
    </a>
    <a href="/admin/leads.php" class="aa-dock-item <?= aaNavActive('/admin/leads.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      <span>Leads</span>
    </a>

    <!-- Floating Quick Actions (+) Rectangle Grid Box (Admin) -->
    <div class="aa-fab-wrap" id="aaFabWrap">
      <div class="aa-fab-rect-box liquid-glass" role="menu">
        <a href="/admin/projects.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
          <span>Projects</span>
        </a>
        <a href="/admin/works.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          <span>Our Works</span>
        </a>
        <a href="/admin/invoices.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
          <span>Invoices</span>
        </a>
        <a href="/admin/tickets.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Tickets</span>
        </a>
        <a href="/admin/messages.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          <span>Messages</span>
        </a>
        <a href="/admin/faqs.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          <span>FAQs</span>
        </a>
        <a href="/admin/domain-orders.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <span>Domains</span>
        </a>
        <a href="/admin/logout.php" class="aa-fab-tile is-danger">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span>Logout</span>
        </a>
      </div>
      <button type="button" class="aa-fab-btn" onclick="document.getElementById('aaFabWrap').classList.toggle('open')" aria-label="Quick Actions">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </button>
    </div>

    <a href="/admin/services.php" class="aa-dock-item <?= aaNavActive('/admin/services.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
      <span>Services</span>
    </a>
    <a href="/admin/settings.php" class="aa-dock-item <?= aaNavActive('/admin/settings.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
      <span>Settings</span>
    </a>
  <?php else: ?>
    <a href="/user/dashboard.php" class="aa-dock-item <?= aaNavActive('/user/dashboard.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V9.5z"/></svg>
      <span>Home</span>
    </a>
    <a href="/user/projects.php" class="aa-dock-item <?= aaNavActive('/user/projects.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
      <span>Projects</span>
    </a>

    <!-- Floating Quick Actions (+) Rectangle Grid Box (User) -->
    <div class="aa-fab-wrap" id="aaFabWrap">
      <div class="aa-fab-rect-box liquid-glass" role="menu">
        <a href="/user/tickets.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Tickets</span>
        </a>
        <a href="/index.php#our-works" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          <span>Our Works</span>
        </a>
        <a href="/index.php#services" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
          <span>Services</span>
        </a>
        <a href="/domains.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <span>Domains</span>
        </a>
        <a href="/#comparison" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
          <span>Why Us</span>
        </a>
        <a href="/ai-calling.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>AI Calling</span>
        </a>
        <a href="/user/invoices.php" class="aa-fab-tile">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
          <span>Invoices</span>
        </a>
        <a href="/logout.php" class="aa-fab-tile is-danger">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span>Logout</span>
        </a>
      </div>
      <button type="button" class="aa-fab-btn" onclick="document.getElementById('aaFabWrap').classList.toggle('open')" aria-label="Quick Actions">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </button>
    </div>

    <a href="/user/invoices.php" class="aa-dock-item <?= aaNavActive('/user/invoices.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
      <span>Invoices</span>
    </a>
    <a href="/user/profile.php" class="aa-dock-item <?= aaNavActive('/user/profile.php', $aaCurrentPath) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Profile</span>
    </a>
  <?php endif; ?>
</nav>
<script>
document.addEventListener('click', function(e) {
  var wrap = document.getElementById('aaFabWrap');
  if (wrap && wrap.classList.contains('open') && !wrap.contains(e.target)) {
    wrap.classList.remove('open');
  }
});
</script>
