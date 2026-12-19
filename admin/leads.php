<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['lead_id'] ?? 0);
    if (isset($_POST['update_status'])) {
        $allowed = ['new','contacted','proposal','won','lost'];
        $st = in_array($_POST['status'] ?? '', $allowed) ? $_POST['status'] : 'new';
        $pdo->prepare("UPDATE leads SET status=? WHERE id=?")->execute([$st, $id]);
        $msg = 'Lead status updated.';
    } elseif (isset($_POST['delete_lead'])) {
        $pdo->prepare("DELETE FROM leads WHERE id=?")->execute([$id]);
        $msg = 'Lead deleted.';
    }
}

$leads = $pdo->query("SELECT * FROM leads ORDER BY id DESC")->fetchAll();
$PAGE_TITLE = 'Manage Leads — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">Leads Management</h1>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>
  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs"><?= e($msg) ?></div><?php endif; ?>

  <div class="liquid-glass rounded-3xl overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="text-xs uppercase text-muted border-b border-white/10">
        <tr>
          <th class="p-4">Name</th>
          <th class="p-4">WhatsApp</th>
          <th class="p-4">Service & Note</th>
          <th class="p-4">Status</th>
          <th class="p-4">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-white/10">
        <?php if (empty($leads)): ?>
          <tr><td colspan="5" class="p-6 text-center text-xs text-muted">No leads yet.</td></tr>
        <?php else: foreach ($leads as $l): ?>
          <tr>
            <td class="p-4 font-semibold"><?= e($l['name']) ?></td>
            <td class="p-4 text-xs"><a href="https://wa.me/<?= preg_replace('/\D/', '', $l['whatsapp']) ?>" target="_blank" class="underline"><?= e($l['whatsapp']) ?></a></td>
            <td class="p-4 text-xs">
              <div class="font-medium"><?= e($l['service_interest']) ?></div>
              <div class="text-muted"><?= e($l['message'] ?? '') ?></div>
            </td>
            <td class="p-4">
              <form method="POST" class="flex items-center gap-2">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="lead_id" value="<?= (int)$l['id'] ?>">
                <select name="status" class="input-glass text-xs py-1.5 px-2 w-auto">
                  <?php foreach (['new','contacted','proposal','won','lost'] as $st): ?>
                    <option value="<?= $st ?>" <?= $l['status']===$st?'selected':'' ?>><?= ucfirst($st) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" name="update_status" class="btn-primary px-3 py-1.5 rounded-lg text-xs cursor-pointer">Save</button>
              </form>
            </td>
            <td class="p-4">
              <form method="POST" onsubmit="return confirm('Delete this lead?')">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="lead_id" value="<?= (int)$l['id'] ?>">
                <button type="submit" name="delete_lead" class="text-xs text-red-400 underline cursor-pointer">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
