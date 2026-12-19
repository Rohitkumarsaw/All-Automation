<?php
$aaWorks = [];
if (isset($pdo)) {
    try {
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
        $aaWorks = $pdo->query("SELECT * FROM our_works ORDER BY is_featured DESC, sort_order ASC, id DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $aaWorks = [];
    }
}
?>
<section id="our-works" class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
  <div class="text-center max-w-2xl mx-auto mb-10">
    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Our Works & Live Demos</h2>
    <p class="text-sm sm:text-base text-muted mt-3">Explore real client projects and interactive demos built by All Automation.</p>

    <div class="inline-flex items-center gap-2 p-1.5 rounded-full liquid-glass mt-6" id="worksFilterBar">
      <button type="button" data-filter="all" class="works-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold btn-primary">All</button>
      <button type="button" data-filter="real" class="works-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-white/10 transition">Real Client</button>
      <button type="button" data-filter="demo" class="works-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-white/10 transition">Demo</button>
    </div>
  </div>

  <?php if (empty($aaWorks)): ?>
    <div class="liquid-glass rounded-3xl p-10 text-center max-w-xl mx-auto">
      <p class="text-sm text-muted">New projects and live demos are coming soon. Stay tuned!</p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="worksGrid">
      <?php foreach ($aaWorks as $w): ?>
        <article class="work-card liquid-glass rounded-3xl overflow-hidden flex flex-col hover:-translate-y-1 transition" data-type="<?= htmlspecialchars($w['project_type']) ?>">
          <?php if (!empty($w['image_url'])): ?>
            <div class="relative overflow-hidden">
              <img src="<?= htmlspecialchars($w['image_url']) ?>" alt="<?= htmlspecialchars($w['title']) ?>" class="w-full h-48 object-cover">
              <span class="absolute top-3 left-3 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full backdrop-blur-md <?= $w['project_type'] === 'real' ? 'bg-emerald-500/80 text-white' : 'bg-sky-500/80 text-white' ?>">
                <?= $w['project_type'] === 'real' ? 'Real Client' : 'Demo' ?>
              </span>
            </div>
          <?php endif; ?>
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-muted"><?= htmlspecialchars($w['category']) ?></span>
              <?php if (!empty($w['is_featured'])): ?>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400">★ Featured</span>
              <?php endif; ?>
            </div>
            <h3 class="text-lg font-bold mb-2"><?= htmlspecialchars($w['title']) ?></h3>
            <p class="text-sm text-muted flex-1 mb-4"><?= htmlspecialchars($w['description']) ?></p>
            <?php if (!empty($w['demo_url'])): ?>
              <a href="<?= htmlspecialchars($w['demo_url']) ?>" target="_blank" rel="noopener" class="btn-primary inline-flex items-center justify-center gap-1.5 w-full py-2.5 rounded-xl text-xs font-semibold">
                View Live Project ↗
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('.works-filter-btn');
  const cards = document.querySelectorAll('.work-card');
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.dataset.filter;
      buttons.forEach(b => b.classList.remove('btn-primary'));
      btn.classList.add('btn-primary');
      cards.forEach(card => {
        card.style.display = (filter === 'all' || card.dataset.type === filter) ? '' : 'none';
      });
    });
  });
});
</script>