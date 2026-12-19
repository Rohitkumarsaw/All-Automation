<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$uid]);
$projects = $stmt->fetchAll();

$PAGE_TITLE = 'My Projects — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/header.php';
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">My Projects</h1>
    <a href="/user/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Dashboard</a>
  </div>

  <?php if (empty($projects)): ?>
    <div class="liquid-glass rounded-2xl p-8 text-center text-sm text-muted">No projects assigned yet.</div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      <?php foreach ($projects as $p):
        $ms = $pdo->prepare("SELECT * FROM milestones WHERE project_id = ? ORDER BY id ASC");
        $ms->execute([$p['id']]);
        $milestones = $ms->fetchAll();
      ?>
        <div class="liquid-glass rounded-3xl p-6 space-y-4">
          <div class="flex justify-between items-start gap-2">
            <div>
              <h2 class="font-bold text-lg"><?= e($p['title']) ?></h2>
              <div class="text-xs text-muted"><?= e($p['service_type'] ?? 'Custom') ?> · Status: <strong><?= e($p['status']) ?></strong></div>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-400"><?= (int)$p['progress'] ?>%</span>
          </div>
          <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">
            <div class="h-full bg-emerald-400" style="width: <?= (int)$p['progress'] ?>%"></div>
          </div>
          <div class="flex flex-wrap gap-2 text-xs">
            <?php if (!empty($p['staging_url'])): ?>
              <a href="<?= e($p['staging_url']) ?>" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg underline">Staging Link ↗</a>
            <?php endif; ?>
            <?php if (!empty($p['repo_url'])): ?>
              <a href="<?= e($p['repo_url']) ?>" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg underline">Code Repo ↗</a>
            <?php endif; ?>
          </div>
          <?php if (!empty($milestones)): ?>
            <div class="pt-3 border-t border-white/10 space-y-1.5 text-xs">
              <div class="font-semibold text-muted uppercase">Milestones</div>
              <?php foreach ($milestones as $m): ?>
                <div class="flex justify-between">
                  <span><?= e($m['title']) ?></span>
                  <span class="text-muted"><?= e($m['status']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
