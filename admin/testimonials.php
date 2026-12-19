<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Page refresh karke dobara try karein.';
    } elseif (isset($_POST['add_testimonial'])) {
        $name = trim($_POST['client_name'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $quote = trim($_POST['quote'] ?? '');
        $isSample = isset($_POST['is_sample']) ? 1 : 0;

        if ($name !== '' && $quote !== '') {
            $pdo->prepare("INSERT INTO testimonials (client_name, company, quote, is_sample, is_active) VALUES (?, ?, ?, ?, 1)")
                ->execute([$name, $company, $quote, $isSample]);
            $msg = 'Testimonial add ho gaya!';
        } else {
            $err = 'Client Name aur Quote zaroori hai.';
        }
    } elseif (isset($_POST['update_testimonial'])) {
        $id = (int)($_POST['testimonial_id'] ?? 0);
        $name = trim($_POST['client_name'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $quote = trim($_POST['quote'] ?? '');
        $isSample = isset($_POST['is_sample']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id > 0 && $name !== '' && $quote !== '') {
            $pdo->prepare("UPDATE testimonials SET client_name=?, company=?, quote=?, is_sample=?, is_active=? WHERE id=?")
                ->execute([$name, $company, $quote, $isSample, $isActive, $id]);
            $msg = "Testimonial #$id update ho gaya!";
        }
    } elseif (isset($_POST['delete_testimonial'])) {
        $id = (int)($_POST['testimonial_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM testimonials WHERE id=?")->execute([$id]);
            $msg = "Testimonial #$id delete ho gaya!";
        }
    }
}

$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll();
$PAGE_TITLE = 'Manage Testimonials — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">Client Testimonials</h1>
      <p class="text-xs text-muted">Homepage par dikhne wale client feedback yahan se Add, Edit ya Remove karein.</p>
    </div>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>

  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-semibold"><?= e($err) ?></div><?php endif; ?>

  <form method="POST" class="liquid-glass rounded-3xl p-6 space-y-3 text-sm">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="font-bold">Add Client Feedback</div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <input type="text" name="client_name" required placeholder="Client Name" class="input-glass text-xs">
      <input type="text" name="company" placeholder="Company / School (optional)" class="input-glass text-xs">
    </div>
    <textarea name="quote" rows="2" required placeholder="Client feedback quote..." class="input-glass text-xs"></textarea>
    <div class="flex flex-wrap items-center justify-between gap-3">
      <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
        <input type="checkbox" name="is_sample">
        <span>Mark as "Sample / Illustrative"</span>
      </label>
      <button type="submit" name="add_testimonial" class="btn-primary px-5 py-2.5 rounded-xl text-xs cursor-pointer">+ Add Testimonial</button>
    </div>
  </form>

  <div class="space-y-4">
    <?php if (empty($testimonials)): ?>
      <div class="liquid-glass rounded-2xl p-6 text-center text-xs text-muted">Abhi koi testimonial add nahi hai.</div>
    <?php else: foreach ($testimonials as $t): ?>
      <div class="liquid-glass rounded-2xl p-5 space-y-3 text-sm">
        <form method="POST" class="space-y-3">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="testimonial_id" value="<?= (int)$t['id'] ?>">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" name="client_name" value="<?= e($t['client_name']) ?>" required class="input-glass text-xs font-semibold">
            <input type="text" name="company" value="<?= e($t['company']) ?>" placeholder="Company / School" class="input-glass text-xs">
          </div>
          <textarea name="quote" rows="2" required class="input-glass text-xs"><?= e($t['quote']) ?></textarea>
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4 text-xs text-muted">
              <label class="flex items-center gap-1.5 cursor-pointer">
                <input type="checkbox" name="is_sample" <?= $t['is_sample'] ? 'checked' : '' ?>>
                <span>Sample badge</span>
              </label>
              <label class="flex items-center gap-1.5 cursor-pointer">
                <input type="checkbox" name="is_active" <?= $t['is_active'] ? 'checked' : '' ?>>
                <span>Show on Homepage</span>
              </label>
            </div>
            <button type="submit" name="update_testimonial" class="btn-primary px-4 py-1.5 rounded-lg text-xs cursor-pointer">Save Changes</button>
          </div>
        </form>
        <form method="POST" onsubmit="return confirm('Is testimonial ko delete karna chahte ho?')" class="text-right">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="testimonial_id" value="<?= (int)$t['id'] ?>">
          <button type="submit" name="delete_testimonial" class="text-xs text-red-400 underline cursor-pointer">Delete</button>
        </form>
      </div>
    <?php endforeach; endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
