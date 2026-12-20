<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$leadsCount = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn();
$usersCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$projCount = (int)$pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$ticketsCount = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status IN ('open','in_progress')")->fetchColumn();
$recentLeads = $pdo->query("SELECT * FROM leads ORDER BY id DESC LIMIT 5")->fetchAll();

$PAGE_TITLE = 'Admin Dashboard — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">Admin Dashboard</h1>
      <p class="text-xs text-muted">Welcome, <?= e($_SESSION['user_name']) ?> — Leads, clients, projects aur settings manage karein.</p>
    </div>
    
  </div>

  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">New Leads</div>
      <div class="text-3xl font-bold mt-1"><?= $leadsCount ?></div>
    </div>
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">Registered Clients</div>
      <div class="text-3xl font-bold mt-1"><?= $usersCount ?></div>
    </div>
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">Total Projects</div>
      <div class="text-3xl font-bold mt-1"><?= $projCount ?></div>
    </div>
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">Active Tickets</div>
      <div class="text-3xl font-bold mt-1"><?= $ticketsCount ?></div>
    </div>
  </div>

  <div class="liquid-glass rounded-3xl p-6 space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="font-bold text-lg">Recent Leads</h2>
      <a href="/admin/leads.php" class="text-xs underline">Manage All</a>
<div class="flex flex-wrap items-center gap-3 mb-6">
  <a href="/admin/domain-orders.php" class="px-4 py-2 rounded-xl text-xs font-semibold bg-cyan-400 text-slate-950 hover:opacity-90 transition">Domain Orders →</a>
  <a href="/admin/settings.php" class="px-4 py-2 rounded-xl text-xs font-semibold border border-slate-400/30 bg-white/10 hover:bg-white/20 transition">API &amp; Razorpay Settings</a>
  <a href="/domains.php" target="_blank" class="px-4 py-2 rounded-xl text-xs font-semibold border border-slate-400/30 bg-white/10 hover:bg-white/20 transition">View Live Domain Page ↗</a>
</div>
    </div>
    <?php if (empty($recentLeads)): ?>
      <p class="text-xs text-muted">Abhi koi lead nahi aayi hai.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-xs uppercase text-muted border-b border-white/10">
            <tr>
              <th class="p-3">Name</th>
              <th class="p-3">WhatsApp</th>
              <th class="p-3">Service</th>
              <th class="p-3">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            <?php foreach ($recentLeads as $l): ?>
              <tr>
                <td class="p-3 font-semibold"><?= e($l['name']) ?></td>
                <td class="p-3"><a href="https://wa.me/<?= preg_replace('/\D/', '', $l['whatsapp']) ?>" target="_blank" class="underline"><?= e($l['whatsapp']) ?></a></td>
                <td class="p-3 text-xs text-muted"><?= e($l['service_interest']) ?></td>
                <td class="p-3 text-xs uppercase"><?= e($l['status']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
