<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Page refresh karke dobara try karein.';
    } elseif (isset($_POST['add_service'])) {
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
        $cat = trim($_POST['category'] ?? 'automation');
        $desc = trim($_POST['short_desc'] ?? '');
        $price = max(0, (float)($_POST['starting_price'] ?? 0));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $featured = isset($_POST['is_featured']) ? 1 : 0;

        if ($title !== '' && $desc !== '') {
            try {
                $pdo->prepare("INSERT INTO services (title, slug, category, short_desc, starting_price, is_featured, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')")
                    ->execute([$title, $slug, $cat, $desc, $price, $featured, $sort]);
                $msg = "Service '$title' add ho gayi!";
            } catch (Exception $e) {
                $err = 'Slug pehle se exist karta hai, alag title ya slug try karein.';
            }
        } else {
            $err = 'Title aur short description zaroori hai.';
        }
    } elseif (isset($_POST['update_service'])) {
        $id = (int)($_POST['service_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $cat = trim($_POST['category'] ?? 'automation');
        $desc = trim($_POST['short_desc'] ?? '');
        $price = max(0, (float)($_POST['starting_price'] ?? 0));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        if ($id > 0 && $title !== '' && $desc !== '') {
            $pdo->prepare("UPDATE services SET title=?, category=?, short_desc=?, starting_price=?, is_featured=?, sort_order=?, status=? WHERE id=?")
                ->execute([$title, $cat, $desc, $price, $featured, $sort, $status, $id]);
            $msg = "Service #$id update ho gayi!";
        }
    } elseif (isset($_POST['delete_service'])) {
        $id = (int)($_POST['service_id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
            $msg = "Service #$id delete ho gayi!";
        }
    }
}

$services = $pdo->query("SELECT * FROM services ORDER BY sort_order ASC, id ASC")->fetchAll();
$PAGE_TITLE = 'Manage Services — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">Services & Pricing Management</h1>
      <p class="text-xs text-muted">Homepage ke service cards aur starting prices yahan se Add, Edit ya Remove karein.</p>
    </div>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>

  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-semibold"><?= e($err) ?></div><?php endif; ?>

  <form method="POST" class="liquid-glass rounded-3xl p-6 space-y-3 text-sm">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="font-bold">Add New Service</div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
      <input type="text" name="title" required placeholder="Service Title" class="input-glass text-xs">
      <input type="text" name="category" value="automation" placeholder="Category (e.g. web, ai, starter)" class="input-glass text-xs">
      <input type="number" step="0.01" min="0" name="starting_price" required placeholder="Starting Price (₹)" class="input-glass text-xs">
      <input type="number" name="sort_order" value="0" placeholder="Sort Order" class="input-glass text-xs">
    </div>
    <input type="text" name="short_desc" required placeholder="Short description (1–2 lines)..." class="input-glass text-xs">
    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
      <label class="flex items-center gap-2 text-xs text-muted cursor-pointer">
        <input type="checkbox" name="is_featured" checked>
        <span>Featured</span>
      </label>
      <button type="submit" name="add_service" class="btn-primary px-5 py-2.5 rounded-xl text-xs cursor-pointer">+ Add Service</button>
    </div>
  </form>

  <div class="space-y-4">
    <?php foreach ($services as $s): ?>
      <div class="liquid-glass rounded-2xl p-5 space-y-3 text-sm">
        <form method="POST" class="space-y-3">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="service_id" value="<?= (int)$s['id'] ?>">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input type="text" name="title" value="<?= e($s['title']) ?>" required class="input-glass text-xs font-semibold lg:col-span-2">
            <input type="text" name="category" value="<?= e($s['category']) ?>" class="input-glass text-xs">
            <input type="number" step="0.01" min="0" name="starting_price" value="<?= e($s['starting_price']) ?>" class="input-glass text-xs">
            <input type="number" name="sort_order" value="<?= (int)$s['sort_order'] ?>" class="input-glass text-xs text-center" title="Sort Order">
          </div>
          <input type="text" name="short_desc" value="<?= e($s['short_desc']) ?>" required class="input-glass text-xs">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4 text-xs text-muted">
              <label class="flex items-center gap-1.5 cursor-pointer">
                <input type="checkbox" name="is_featured" <?= $s['is_featured'] ? 'checked' : '' ?>>
                <span>Featured</span>
              </label>
              <select name="status" class="input-glass w-auto py-1 px-2 text-xs">
                <option value="active" <?= $s['status']==='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $s['status']==='inactive'?'selected':'' ?>>Hidden</option>
              </select>
            </div>
            <button type="submit" name="update_service" class="btn-primary px-4 py-1.5 rounded-lg text-xs cursor-pointer">Save Changes</button>
          </div>
        </form>
        <form method="POST" onsubmit="return confirm('Is service ko delete karna chahte ho?')" class="text-right">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="service_id" value="<?= (int)$s['id'] ?>">
          <button type="submit" name="delete_service" class="text-xs text-red-400 underline cursor-pointer">Delete Service</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
