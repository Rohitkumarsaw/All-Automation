<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
if (isAdmin()) redirect('/admin/dashboard.php');

$uid = (int)$_SESSION['user_id'];
$projCount = (int)$pdo->query("SELECT COUNT(*) FROM projects WHERE user_id = $uid")->fetchColumn();
$ticketCount = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE user_id = $uid AND status != 'closed'")->fetchColumn();
$unpaidSum = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM invoices WHERE user_id = $uid AND status = 'unpaid'")->fetchColumn();
$projects = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC LIMIT 5");
$projects->execute([$uid]);
$projects = $projects->fetchAll();

$PAGE_TITLE = 'Client Dashboard — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/header.php';

?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">Welcome, <?= e($_SESSION['user_name']) ?></h1>
      <p class="text-xs text-muted">Client Portal — Apne projects, support tickets aur invoices yahan track karein.</p>
  <!-- PC-only Quick Navigation Pill Bar -->
  <div class="hidden md:flex flex-wrap items-center gap-2 pt-2">
    <a href="/domains.php" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-gradient-to-r from-cyan-400 to-purple-500 text-slate-950 hover:opacity-90 transition">🔍 Search Domain</a>
    <a href="/user/projects.php" class="liquid-glass px-4 py-2 rounded-full text-xs font-semibold">Projects</a>
    <a href="/user/invoices.php" class="liquid-glass px-4 py-2 rounded-full text-xs font-semibold">Invoices</a>
    <a href="/user/tickets.php" class="liquid-glass px-4 py-2 rounded-full text-xs font-semibold">Tickets</a>
    <a href="/user/profile.php" class="liquid-glass px-4 py-2 rounded-full text-xs font-semibold">Profile</a>
    <a href="/logout.php" class="liquid-glass px-4 py-2 rounded-full text-xs font-semibold text-red-400">Logout</a>
  </div>
    </div>
    
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">Active Projects</div>
      <div class="text-3xl font-bold mt-1"><?= $projCount ?></div>
    </div>
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">Open Tickets</div>
      <div class="text-3xl font-bold mt-1"><?= $ticketCount ?></div>
    </div>
    <div class="liquid-glass rounded-2xl p-5">
      <div class="text-xs text-muted">Pending Balance</div>
      <div class="text-3xl font-bold mt-1">₹<?= number_format($unpaidSum, 0) ?></div>
    </div>
  </div>

  <div class="liquid-glass rounded-3xl p-6 space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="font-bold text-lg">Recent Projects</h2>
      <a href="/user/projects.php" class="text-xs underline">View All</a>
    </div>
    <?php if (empty($projects)): ?>
      <p class="text-xs text-muted">Abhi koi project assign nahi hua hai. Naya project start karne ke liye WhatsApp par message karein.</p>
    <?php else: ?>
      <div class="space-y-3">
        <?php foreach ($projects as $p): ?>
          <div class="liquid-glass rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
            <div>
              <div class="font-semibold"><?= e($p['title']) ?></div>
              <div class="text-xs text-muted"><?= e($p['service_type'] ?? 'Custom') ?> · Status: <?= e($p['status']) ?></div>
            </div>
            <div class="flex items-center gap-3 min-w-[160px]">
              <div class="flex-1 h-2 rounded-full bg-white/10 overflow-hidden">
                <div class="h-full bg-emerald-400" style="width: <?= (int)$p['progress'] ?>%"></div>
              </div>
              <span class="text-xs font-bold"><?= (int)$p['progress'] ?>%</span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
