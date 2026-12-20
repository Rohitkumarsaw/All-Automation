<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';
requireAdmin();

// 1) Auto-create domain_orders table if missing
try {
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS domain_orders (
      id INT AUTO_INCREMENT PRIMARY KEY,
      domain VARCHAR(255) NOT NULL,
      buyer_name VARCHAR(150) NOT NULL,
      buyer_email VARCHAR(190) NOT NULL,
      amount_inr DECIMAL(10,2) NOT NULL DEFAULT 0.00,
      period_years INT NOT NULL DEFAULT 1,
      quote_token VARCHAR(255) DEFAULT NULL,
      razorpay_order_id VARCHAR(120) DEFAULT NULL,
      razorpay_payment_id VARCHAR(120) DEFAULT NULL,
      status VARCHAR(30) NOT NULL DEFAULT 'paid',
      api_mode VARCHAR(20) NOT NULL DEFAULT 'sandbox',
      notes TEXT DEFAULT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
} catch (Throwable $ex) {
    $dbErr = $ex->getMessage();
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $csrfOk = function_exists('verify_csrf') ? verify_csrf($_POST['csrf_token'] ?? '') : true;
    if ($csrfOk) {
        $id = (int)($_POST['order_id'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['paid', 'registered', 'failed'], true) ? $_POST['status'] : 'paid';
        $stmt = $pdo->prepare("UPDATE domain_orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $msg = "Order #{$id} status updated to {$status}.";
    }
}

$orders = [];
try {
    $orders = $pdo->query("SELECT * FROM domain_orders ORDER BY id DESC LIMIT 200")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $ex) {
    $dbErr = $ex->getMessage();
}

$totalRev = 0;
foreach ($orders as $o) {
    if ($o['status'] !== 'failed') $totalRev += (float)$o['amount_inr'];
}

$csrfVal = function_exists('csrf_token') ? csrf_token() : ($_SESSION['csrf_token'] ?? '');
$gdPat = function_exists('get_setting') ? get_setting('godaddy_pat', '') : '';
$gdEnv = function_exists('get_setting') ? get_setting('godaddy_env', 'OTE') : 'OTE';

require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold">Domain Orders</h1>
      <p class="text-xs opacity-70">Track white-label domain purchases, Razorpay payment IDs &amp; registration status.</p>
    </div>
    <div class="flex items-center gap-2">
      <a href="/admin/dashboard.php" class="px-4 py-2 rounded-xl text-xs font-semibold border border-slate-300/20 bg-white/5 hover:bg-white/10">← Dashboard</a>
      <a href="/admin/settings.php" class="px-4 py-2 rounded-xl text-xs font-semibold bg-cyan-400 text-slate-950">API &amp; Razorpay Settings</a>
    </div>
  </div>

  <?php if (!empty($dbErr)): ?>
    <div class="rounded-xl bg-rose-500/15 border border-rose-500/30 px-4 py-3 text-xs text-rose-300">DB Error: <?= e($dbErr) ?></div>
  <?php endif; ?>

  <?php if ($msg): ?>
    <div class="rounded-xl bg-emerald-500/15 border border-emerald-500/30 px-4 py-3 text-xs text-emerald-300"><?= e($msg) ?></div>
  <?php endif; ?>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="rounded-2xl border border-slate-300/20 bg-white/5 p-5">
      <div class="text-xs opacity-70">Total Orders</div>
      <div class="text-2xl font-bold mt-1"><?= count($orders) ?></div>
    </div>
    <div class="rounded-2xl border border-slate-300/20 bg-white/5 p-5">
      <div class="text-xs opacity-70">Total Revenue (INR)</div>
      <div class="text-2xl font-bold text-emerald-400 mt-1">₹<?= number_format($totalRev, 0) ?></div>
    </div>
    <div class="rounded-2xl border border-slate-300/20 bg-white/5 p-5">
      <div class="text-xs opacity-70">GoDaddy Mode</div>
      <div class="text-2xl font-bold text-cyan-400 mt-1"><?= e($gdPat ? $gdEnv : 'SANDBOX') ?></div>
    </div>
  </div>

  <div class="overflow-x-auto rounded-2xl border border-slate-300/20 bg-white/5">
    <table class="w-full text-left text-xs sm:text-sm">
      <thead class="border-b border-slate-300/15 opacity-70">
        <tr>
          <th class="p-4">Domain</th>
          <th class="p-4">Buyer</th>
          <th class="p-4">Amount</th>
          <th class="p-4">Payment ID</th>
          <th class="p-4">Status</th>
          <th class="p-4">Date</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-300/10">
        <?php if (empty($orders)): ?>
          <tr><td colspan="6" class="p-6 text-center opacity-60">No domain orders yet. Test a booking on /domains.php.</td></tr>
        <?php else: foreach ($orders as $o): ?>
          <tr>
            <td class="p-4 font-semibold"><?= e($o['domain']) ?></td>
            <td class="p-4"><?= e($o['buyer_name']) ?><br><span class="text-xs opacity-60"><?= e($o['buyer_email']) ?></span></td>
            <td class="p-4 font-semibold">₹<?= number_format((float)$o['amount_inr'], 0) ?></td>
            <td class="p-4 font-mono text-xs"><?= e($o['razorpay_payment_id'] ?: '-') ?></td>
            <td class="p-4">
              <form method="POST" class="flex items-center gap-2">
                <input type="hidden" name="csrf_token" value="<?= e($csrfVal) ?>">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <select name="status" class="rounded-lg bg-slate-900/70 border border-white/15 px-2 py-1 text-xs text-white">
                  <?php foreach (['paid', 'registered', 'failed'] as $st): ?>
                    <option value="<?= $st ?>" <?= $o['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" name="update_status" class="px-2.5 py-1 rounded-lg bg-cyan-500/20 text-cyan-300 text-xs hover:bg-cyan-500/30">Save</button>
              </form>
            </td>
            <td class="p-4 text-xs opacity-70"><?= e($o['created_at']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
