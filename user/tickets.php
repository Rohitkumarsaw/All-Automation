<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh.';
    } elseif (isset($_POST['create_ticket'])) {
        $subject = trim($_POST['subject'] ?? '');
        $priority = in_array($_POST['priority'] ?? '', ['low','medium','high']) ? $_POST['priority'] : 'medium';
        $body = trim($_POST['message'] ?? '');
        if ($subject !== '' && $body !== '') {
            $pdo->prepare("INSERT INTO tickets (user_id, subject, priority) VALUES (?, ?, ?)")->execute([$uid, $subject, $priority]);
            $tid = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_id, message) VALUES (?, ?, ?)")->execute([$tid, $uid, $body]);
            $msg = 'Ticket submitted successfully!';
        } else {
            $err = 'Subject aur message dono zaroori hain.';
        }
    } elseif (isset($_POST['reply_ticket'])) {
        $tid = (int)($_POST['ticket_id'] ?? 0);
        $reply = trim($_POST['reply_message'] ?? '');
        $own = $pdo->prepare("SELECT id, status FROM tickets WHERE id = ? AND user_id = ? LIMIT 1");
        $own->execute([$tid, $uid]);
        $tRow = $own->fetch();

        if ($tRow && $reply !== '') {
            $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_id, message) VALUES (?, ?, ?)")->execute([$tid, $uid, $reply]);
            if ($tRow['status'] === 'resolved') {
                $pdo->prepare("UPDATE tickets SET status='open' WHERE id=?")->execute([$tid]);
            }
            $msg = "Reply sent on Ticket #$tid!";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$uid]);
$tickets = $stmt->fetchAll();

$PAGE_TITLE = 'Support Tickets — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">Support Tickets</h1>
    <a href="/user/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Dashboard</a>
  </div>

  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-semibold"><?= e($err) ?></div><?php endif; ?>

  <div class="liquid-glass rounded-3xl p-6 space-y-4">
    <h2 class="font-bold">Create New Ticket</h2>
    <form method="POST" class="space-y-3 text-sm">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="subject" required placeholder="Subject" class="input-glass sm:col-span-2 text-sm">
        <select name="priority" class="input-glass text-sm">
          <option value="low">Low Priority</option>
          <option value="medium" selected>Medium Priority</option>
          <option value="high">High Priority</option>
        </select>
      </div>
      <textarea name="message" rows="3" required placeholder="Apni problem ya request likhein..." class="input-glass text-sm"></textarea>
      <button type="submit" name="create_ticket" class="btn-primary px-5 py-2.5 rounded-xl text-xs cursor-pointer">Submit Ticket</button>
    </form>
  </div>

  <div class="space-y-4">
    <?php if (empty($tickets)): ?>
      <div class="liquid-glass rounded-2xl p-6 text-center text-xs text-muted">Abhi koi ticket nahi banaya gaya hai.</div>
    <?php else: foreach ($tickets as $t):
      $repStmt = $pdo->prepare("SELECT r.*, u.name AS sender_name, u.role AS sender_role FROM ticket_replies r JOIN users u ON r.user_id = u.id WHERE r.ticket_id = ? ORDER BY r.id ASC");
      $repStmt->execute([$t['id']]);
      $replies = $repStmt->fetchAll();
    ?>
      <div class="liquid-glass rounded-2xl p-5 space-y-4 text-sm">
        <div class="flex flex-wrap justify-between items-center gap-3 pb-3 border-b border-white/10">
          <div>
            <div class="font-bold">#<?= (int)$t['id'] ?> — <?= e($t['subject']) ?></div>
            <div class="text-xs text-muted">Priority: <?= e($t['priority']) ?> · Created: <?= e($t['created_at']) ?></div>
          </div>
          <span class="text-xs px-3 py-1 rounded-full liquid-glass uppercase"><?= e($t['status']) ?></span>
        </div>

        <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
          <?php foreach ($replies as $r):
            $isAdminMsg = ($r['sender_role'] === 'admin');
          ?>
            <div class="flex <?= $isAdminMsg ? 'justify-start' : 'justify-end' ?>">
              <div class="max-w-[85%] rounded-2xl px-4 py-2.5 text-xs leading-relaxed <?= $isAdminMsg ? 'bg-cyan-500/15 border border-cyan-500/30' : 'liquid-glass' ?>">
                <div class="font-semibold mb-0.5 <?= $isAdminMsg ? 'text-cyan-400' : 'text-emerald-400' ?>">
                  <?= $isAdminMsg ? 'Admin Support' : e($r['sender_name']) ?>
                  <span class="font-normal text-[10px] text-muted ml-2"><?= e($r['created_at']) ?></span>
                </div>
                <div><?= nl2br(e($r['message'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($t['status'] !== 'closed'): ?>
          <form method="POST" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-white/10">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="ticket_id" value="<?= (int)$t['id'] ?>">
            <input type="text" name="reply_message" required placeholder="Reply likhein..." class="input-glass text-xs flex-1">
            <button type="submit" name="reply_ticket" class="btn-primary px-4 py-2 rounded-xl text-xs cursor-pointer">Send Reply</button>
          </form>
        <?php else: ?>
          <div class="text-[11px] text-muted text-center">Ye ticket closed hai. Nayi query ke liye upar se naya ticket create karein.</div>
        <?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
