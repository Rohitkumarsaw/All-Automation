<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Page refresh karke dobara try karein.';
    } elseif (isset($_POST['add_faq'])) {
        $q = trim($_POST['question'] ?? '');
        $a = trim($_POST['answer'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        if ($q !== '' && $a !== '') {
            $pdo->prepare("INSERT INTO faqs (question, answer, sort_order, is_active) VALUES (?, ?, ?, 1)")
                ->execute([$q, $a, $sort]);
            $msg = 'Naya FAQ add ho gaya!';
        } else {
            $err = 'Question aur Answer dono zaroori hain.';
        }
    } elseif (isset($_POST['update_faq'])) {
        $id = (int)($_POST['faq_id'] ?? 0);
        $q = trim($_POST['question'] ?? '');
        $a = trim($_POST['answer'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($id > 0 && $q !== '' && $a !== '') {
            $pdo->prepare("UPDATE faqs SET question=?, answer=?, sort_order=?, is_active=? WHERE id=?")
                ->execute([$q, $a, $sort, $active, $id]);
            $msg = "FAQ #$id update ho gaya!";
        }
    } elseif (isset($_POST['delete_faq'])) {
        $id = (int)($_POST['faq_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM faqs WHERE id=?")->execute([$id]);
            $msg = "FAQ #$id delete ho gaya!";
        }
    }
}

$faqs = $pdo->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC")->fetchAll();
$PAGE_TITLE = 'Manage FAQs — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">FAQ Management</h1>
      <p class="text-xs text-muted">Homepage ke FAQs yahan se Add, Edit ya Remove karein.</p>
    </div>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>

  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-semibold"><?= e($err) ?></div><?php endif; ?>

  <form method="POST" class="liquid-glass rounded-3xl p-6 space-y-3 text-sm">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="font-bold">Add New FAQ</div>
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
      <input type="text" name="question" required placeholder="Question likhein..." class="input-glass sm:col-span-3 text-sm">
      <input type="number" name="sort_order" value="0" placeholder="Order" class="input-glass text-sm">
    </div>
    <textarea name="answer" rows="2" required placeholder="Answer likhein..." class="input-glass text-sm"></textarea>
    <button type="submit" name="add_faq" class="btn-primary px-5 py-2.5 rounded-xl text-xs cursor-pointer">+ Add FAQ</button>
  </form>

  <div class="space-y-4">
    <?php foreach ($faqs as $f): ?>
      <div class="liquid-glass rounded-2xl p-5 space-y-3 text-sm">
        <form method="POST" class="space-y-3">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="faq_id" value="<?= (int)$f['id'] ?>">
          <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            <input type="text" name="question" value="<?= e($f['question']) ?>" required class="input-glass sm:col-span-4 text-sm font-semibold">
            <input type="number" name="sort_order" value="<?= (int)$f['sort_order'] ?>" class="input-glass text-sm text-center" title="Sort Order">
          </div>
          <textarea name="answer" rows="2" required class="input-glass text-xs"><?= e($f['answer']) ?></textarea>
          <div class="flex flex-wrap items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
              <input type="checkbox" name="is_active" <?= $f['is_active'] ? 'checked' : '' ?>>
              <span>Show on Homepage</span>
            </label>
            <div class="flex items-center gap-2">
              <button type="submit" name="update_faq" class="btn-primary px-4 py-1.5 rounded-lg text-xs cursor-pointer">Save Changes</button>
            </div>
          </div>
        </form>
        <form method="POST" onsubmit="return confirm('Is FAQ ko delete karna chahte ho?')" class="text-right">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="faq_id" value="<?= (int)$f['id'] ?>">
          <button type="submit" name="delete_faq" class="text-xs text-red-400 underline cursor-pointer">Delete FAQ</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
