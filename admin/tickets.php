<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $tid = (int)($_POST['ticket_id'] ?? 0);
    if (isset($_POST['reply_ticket'])) {
        $reply = trim($_POST['reply'] ?? '');
        $status = in_array($_POST['status'] ?? '', ['open','in_progress','resolved','closed']) ? $_POST['status'] : 'in_progress';
        if ($tid > 0 && $reply !== '') {
            $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_id, message) VALUES (?, ?, ?)")->execute([$tid, $_SESSION['user_id'], $reply]);
        }
        $pdo->prepare("UPDATE tickets SET status=? WHERE id=?")->execute([$status, $tid]);
        $msg = "Ticket #$tid updated!";
    }
}

$tickets = $pdo->query("SELECT t.*, u.name AS client_name FROM tickets t JOIN users u ON t.user_id = u.id ORDER BY t.id DESC")->fetchAll();
$PAGE_TITLE = 'Support Tickets — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">Support Tickets</h1>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>
  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>

  <div class="space-y-4">
    <?php if (empty($tickets)): ?>
      <div class="liquid-glass rounded-2xl p-6 text-center text-xs text-muted">Abhi koi support ticket nahi hai.</div>
    <?php else: foreach ($tickets as $t):
      $repStmt = $pdo->prepare("SELECT r.*, u.name AS sender_name, u.role AS sender_role FROM ticket_replies r JOIN users u ON r.user_id = u.id WHERE r.ticket_id = ? ORDER BY r.id ASC");
      $repStmt->execute([$t['id']]);
      $replies = $repStmt->fetchAll();
    ?>
      <form method="POST" class="liquid-glass rounded-2xl p-5 space-y-4 text-sm">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="ticket_id" value="<?= (int)$t['id'] ?>">
        <div class="flex flex-wrap justify-between items-center gap-2 pb-3 border-b border-white/10">
          <div>
            <div class="font-bold">#<?= (int)$t['id'] ?> — <?= e($t['subject']) ?></div>
            <div class="text-xs text-muted">Client: <?= e($t['client_name']) ?> · Priority: <?= e($t['priority']) ?></div>
          </div>
          <select name="status" class="input-glass w-auto py-1 px-2 text-xs">
            <?php foreach (['open','in_progress','resolved','closed'] as $st): ?>
              <option value="<?= $st ?>" <?= $t['status']===$st?'selected':'' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
          <?php foreach ($replies as $r):
            $isAdminMsg = ($r['sender_role'] === 'admin');
          ?>
            <div class="flex <?= $isAdminMsg ? 'justify-end' : 'justify-start' ?>">
              <div class="max-w-[85%] rounded-2xl px-4 py-2 text-xs leading-relaxed <?= $isAdminMsg ? 'bg-cyan-500/15 border border-cyan-500/30' : 'liquid-glass' ?>">
                <div class="font-semibold mb-0.5 <?= $isAdminMsg ? 'text-cyan-400' : 'text-emerald-400' ?>">
                  <?= $isAdminMsg ? 'You (Admin)' : e($r['sender_name']) ?>
                  <span class="font-normal text-[10px] text-muted ml-2"><?= e($r['created_at']) ?></span>
                </div>
                <div><?= nl2br(e($r['message'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-white/10">
          <input type="text" name="reply" placeholder="Reply likhein (optional)..." class="input-glass text-xs flex-1">
          <button type="submit" name="reply_ticket" class="btn-primary px-4 py-2 rounded-xl text-xs cursor-pointer">Send / Update</button>
        </div>
      </form>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
