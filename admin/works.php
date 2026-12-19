<?php
require_once __DIR__ . '/../config/config.php';


// Ensure table exists (auto-setup so no manual SQL import needed)
$pdo->exec("
  CREATE TABLE IF NOT EXISTS our_works (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Website',
    project_type ENUM('real','demo') NOT NULL DEFAULT 'demo',
    description TEXT,
    image_url VARCHAR(500) DEFAULT '',
    demo_url VARCHAR(500) DEFAULT '',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$msg = '';
$err = '';
$editWork = null;

// Delete project
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM our_works WHERE id = ?");
    $stmt->execute([$delId]);
    $msg = "Project deleted successfully.";
}

// Load project for editing
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM our_works WHERE id = ?");
    $stmt->execute([$editId]);
    $editWork = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Save (Add / Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? 'Website');
    $projectType = ($_POST['project_type'] ?? 'demo') === 'real' ? 'real' : 'demo';
    $description = trim($_POST['description'] ?? '');
    $demoUrl     = trim($_POST['demo_url'] ?? '');
    $imageUrl    = trim($_POST['image_url'] ?? '');
    $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;
    $sortOrder   = (int)($_POST['sort_order'] ?? 0);

    // Handle optional image file upload
    if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $newName = 'work_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
            $dest = __DIR__ . '/../assets/img/works/' . $newName;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $dest)) {
                $imageUrl = '/assets/img/works/' . $newName;
            }
        } else {
            $err = "Only JPG, PNG, WEBP, or GIF images are allowed.";
        }
    }

    if (!$err && $title === '') {
        $err = "Project title is required.";
    }

    if (!$err) {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE our_works SET title=?, category=?, project_type=?, description=?, image_url=?, demo_url=?, is_featured=?, sort_order=? WHERE id=?");
            $stmt->execute([$title, $category, $projectType, $description, $imageUrl, $demoUrl, $isFeatured, $sortOrder, $id]);
            $msg = "Project updated successfully.";
            $editWork = null;
        } else {
            $stmt = $pdo->prepare("INSERT INTO our_works (title, category, project_type, description, image_url, demo_url, is_featured, sort_order) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$title, $category, $projectType, $description, $imageUrl, $demoUrl, $isFeatured, $sortOrder]);
            $msg = "New project added to Our Works!";
        }
    }
}

$works = $pdo->query("SELECT * FROM our_works ORDER BY is_featured DESC, sort_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/admin_header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 pb-28">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Our Works Manager</h1>
      <p class="text-sm text-muted mt-1">Add Demo & Real Client projects to showcase on the homepage.</p>
    </div>
    <a href="/index.php#our-works" target="_blank" class="liquid-glass px-4 py-2 rounded-full text-xs font-semibold hover:scale-105 transition">
      View Live Section ↗
    </a>
  </div>

  <?php if ($msg): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 mb-6 text-sm font-medium text-emerald-400 border border-emerald-500/30">
      ✓ <?= htmlspecialchars($msg) ?>
    </div>
  <?php endif; ?>
  <?php if ($err): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 mb-6 text-sm font-medium text-red-400 border border-red-500/30">
      ✕ <?= htmlspecialchars($err) ?>
    </div>
  <?php endif; ?>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Add / Edit Form -->
    <section class="lg:col-span-5">
      <div class="liquid-glass rounded-3xl p-6">
        <h2 class="text-lg font-bold mb-4"><?= $editWork ? 'Edit Project' : 'Add New Project' ?></h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
          <input type="hidden" name="id" value="<?= (int)($editWork['id'] ?? 0) ?>">

          <div>
            <label class="block text-xs font-semibold mb-1.5 text-muted">Project Title *</label>
            <input type="text" name="title" required value="<?= htmlspecialchars($editWork['title'] ?? '') ?>"
              placeholder="e.g. Velveto Gelato 3D Website" class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-semibold mb-1.5 text-muted">Category</label>
              <select name="category" class="input-glass w-full rounded-xl px-3 py-2.5 text-sm">
                <?php foreach (['Website', 'AI Calling', 'Automation', 'App', '3D Motion', 'Branding'] as $cat): ?>
                  <option value="<?= $cat ?>" <?= (($editWork['category'] ?? 'Website') === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold mb-1.5 text-muted">Project Type</label>
              <select name="project_type" class="input-glass w-full rounded-xl px-3 py-2.5 text-sm">
                <option value="demo" <?= (($editWork['project_type'] ?? 'demo') === 'demo') ? 'selected' : '' ?>>Demo Project</option>
                <option value="real" <?= (($editWork['project_type'] ?? '') === 'real') ? 'selected' : '' ?>>Real Client</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold mb-1.5 text-muted">Short Description</label>
            <textarea name="description" rows="3" placeholder="Briefly explain what you built and the result..."
              class="input-glass w-full rounded-xl px-4 py-2.5 text-sm"><?= htmlspecialchars($editWork['description'] ?? '') ?></textarea>
          </div>

          <div>
            <label class="block text-xs font-semibold mb-1.5 text-muted">Live Demo / Preview URL</label>
            <input type="url" name="demo_url" value="<?= htmlspecialchars($editWork['demo_url'] ?? '') ?>"
              placeholder="https://..." class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
          </div>

          <div>
            <label class="block text-xs font-semibold mb-1.5 text-muted">Upload Preview Image (optional)</label>
            <input type="file" name="image_file" accept="image/*" class="input-glass w-full rounded-xl px-3 py-2 text-xs">
          </div>

          <div>
            <label class="block text-xs font-semibold mb-1.5 text-muted">Or Paste Image URL</label>
            <input type="text" name="image_url" value="<?= htmlspecialchars($editWork['image_url'] ?? '') ?>"
              placeholder="/assets/img/works/... or https://..." class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
          </div>

          <div class="flex items-center justify-between gap-4 pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-medium cursor-pointer">
              <input type="checkbox" name="is_featured" value="1" <?= !empty($editWork['is_featured']) ? 'checked' : '' ?> class="rounded">
              Mark as Featured
            </label>
            <div class="flex items-center gap-2">
              <span class="text-xs text-muted">Order:</span>
              <input type="number" name="sort_order" value="<?= (int)($editWork['sort_order'] ?? 0) ?>" class="input-glass w-16 rounded-lg px-2 py-1 text-xs text-center">
            </div>
          </div>

          <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary flex-1 py-2.5 rounded-xl text-sm font-semibold">
              <?= $editWork ? 'Update Project' : 'Add Project' ?>
            </button>
            <?php if ($editWork): ?>
              <a href="/admin/works.php" class="liquid-glass px-4 py-2.5 rounded-xl text-sm font-semibold">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </section>

    <!-- Project List -->
    <section class="lg:col-span-7">
      <div class="liquid-glass rounded-3xl p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-bold">All Projects (<?= count($works) ?>)</h2>
        </div>

        <?php if (empty($works)): ?>
          <p class="text-sm text-muted py-10 text-center">No projects added yet. Use the form on the left to add your first Demo or Real Client work.</p>
        <?php else: ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php foreach ($works as $w): ?>
              <div class="liquid-glass rounded-2xl overflow-hidden flex flex-col">
                <?php if (!empty($w['image_url'])): ?>
                  <img src="<?= htmlspecialchars($w['image_url']) ?>" alt="<?= htmlspecialchars($w['title']) ?>" class="w-full h-36 object-cover">
                <?php else: ?>
                  <div class="w-full h-36 flex items-center justify-center bg-white/5 text-xs text-muted">No Preview Image</div>
                <?php endif; ?>
                <div class="p-4 flex-1 flex flex-col">
                  <div class="flex items-center gap-1.5 mb-2 flex-wrap">
                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full <?= $w['project_type'] === 'real' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-sky-500/20 text-sky-400' ?>">
                      <?= $w['project_type'] === 'real' ? 'Real Client' : 'Demo' ?>
                    </span>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-white/10"><?= htmlspecialchars($w['category']) ?></span>
                    <?php if (!empty($w['is_featured'])): ?>
                      <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400">★ Featured</span>
                    <?php endif; ?>
                  </div>
                  <h3 class="font-bold text-sm mb-1"><?= htmlspecialchars($w['title']) ?></h3>
                  <p class="text-xs text-muted line-clamp-2 mb-3 flex-1"><?= htmlspecialchars($w['description']) ?></p>
                  <div class="flex items-center justify-between gap-2 pt-2 border-t border-white/10 text-xs font-semibold">
                    <a href="?edit=<?= (int)$w['id'] ?>" class="text-sky-400 hover:underline">Edit</a>
                    <?php if (!empty($w['demo_url'])): ?>
                      <a href="<?= htmlspecialchars($w['demo_url']) ?>" target="_blank" class="text-muted hover:text-white">Preview ↗</a>
                    <?php endif; ?>
                    <a href="?delete=<?= (int)$w['id'] ?>" onclick="return confirm('Delete this project?')" class="text-red-400 hover:underline">Delete</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
