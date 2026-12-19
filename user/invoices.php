<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM invoices WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$uid]);
$invoices = $stmt->fetchAll();

$PAGE_TITLE = 'My Invoices — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">My Invoices</h1>
    <a href="/user/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Dashboard</a>
  </div>

  <div class="liquid-glass rounded-3xl overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="text-xs uppercase text-muted border-b border-white/10">
        <tr>
          <th class="p-4">Invoice #</th>
          <th class="p-4">Amount</th>
          <th class="p-4">Status</th>
          <th class="p-4">Due Date</th>
          <th class="p-4 text-right">Download</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-white/10">
        <?php if (empty($invoices)): ?>
          <tr><td colspan="5" class="p-6 text-center text-muted text-xs">No invoices yet.</td></tr>
        <?php else: foreach ($invoices as $inv): ?>
          <tr>
            <td class="p-4 font-semibold"><?= e($inv['invoice_no']) ?></td>
            <td class="p-4">₹<?= number_format((float)$inv['amount'], 2) ?></td>
            <td class="p-4 uppercase text-xs"><?= e($inv['status']) ?></td>
            <td class="p-4 text-xs text-muted"><?= e($inv['due_date'] ?? '-') ?></td>
            <td class="p-4 text-right">
              <a href="/invoice_pdf.php?id=<?= (int)$inv['id'] ?>&print=1&from=user" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold btn-primary whitespace-nowrap">PDF ↓</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
