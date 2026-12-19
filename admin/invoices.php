<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    if (isset($_POST['add_invoice'])) {
        $uid = (int)($_POST['user_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $due = $_POST['due_date'] ?: null;
        $invNo = 'AA-' . date('Ymd') . '-' . rand(100, 999);
        if ($uid > 0 && $amount > 0) {
            $pdo->prepare("INSERT INTO invoices (user_id, invoice_no, amount, due_date) VALUES (?, ?, ?, ?)")
                ->execute([$uid, $invNo, $amount, $due]);
            $msg = "Invoice $invNo created!";
        }
    } elseif (isset($_POST['mark_paid'])) {
        $iid = (int)($_POST['invoice_id'] ?? 0);
        $pdo->prepare("UPDATE invoices SET status='paid', paid_at=NOW() WHERE id=?")->execute([$iid]);
        $msg = 'Invoice marked as paid.';
    }
}

$clients = $pdo->query("SELECT id, name FROM users WHERE role='user' ORDER BY name ASC")->fetchAll();
$invoices = $pdo->query("SELECT i.*, u.name AS client_name FROM invoices i JOIN users u ON i.user_id = u.id ORDER BY i.id DESC")->fetchAll();

$PAGE_TITLE = 'Manage Invoices — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">Invoices Management</h1>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>
  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs"><?= e($msg) ?></div><?php endif; ?>

  <form method="POST" class="liquid-glass rounded-3xl p-6 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end text-sm">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div>
      <label class="block text-xs text-muted mb-1">Client</label>
      <select name="user_id" required class="input-glass text-xs">
        <?php foreach ($clients as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-xs text-muted mb-1">Amount (₹)</label>
      <input type="number" step="0.01" min="1" name="amount" required placeholder="5000" class="input-glass text-xs">
    </div>
    <div>
      <label class="block text-xs text-muted mb-1">Due Date</label>
      <input type="date" name="due_date" class="input-glass text-xs">
    </div>
    <button type="submit" name="add_invoice" class="btn-primary py-2.5 rounded-xl text-xs cursor-pointer">+ Create Invoice</button>
  </form>

  <div class="liquid-glass rounded-3xl overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="text-xs uppercase text-muted border-b border-white/10">
        <tr><th class="p-4">Invoice #</th><th class="p-4">Client</th><th class="p-4">Amount</th><th class="p-4">Status</th><th class="p-4">Action</th>          <th class="p-4 text-right">Download</th>
          </tr>
      </thead>
      <tbody class="divide-y divide-white/10">
        <?php foreach ($invoices as $inv): ?>
          <tr>
            <td class="p-4 font-semibold"><?= e($inv['invoice_no']) ?></td>
            <td class="p-4 text-xs"><?= e($inv['client_name']) ?></td>
            <td class="p-4">₹<?= number_format((float)$inv['amount'], 2) ?></td>
            <td class="p-4 text-xs uppercase"><?= e($inv['status']) ?></td>
            <td class="p-4">
              <?php if ($inv['status'] === 'unpaid'): ?>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="invoice_id" value="<?= (int)$inv['id'] ?>">
                  <button type="submit" name="mark_paid" class="btn-primary px-3 py-1 rounded-lg text-xs cursor-pointer">Mark Paid</button>
                </form>
              <?php else: ?>
                <span class="text-xs text-emerald-400">Paid</span>
              <?php endif; ?></td>
                      <td class="p-4 text-right"><a href="/invoice_pdf.php?id=<?= (int)$c['id'] ?>&print=1&from=admin" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold btn-primary whitespace-nowrap">PDF ↓</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
