<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['ajax_update'])) {
        header('Content-Type: application/json');
        $pid = (int)($_POST['project_id'] ?? 0);
        $prog = isset($_POST['progress']) ? max(0, min(100, (int)$_POST['progress'])) : null;
        $status = in_array($_POST['status'] ?? '', ['planning','in_progress','review','completed','paused']) ? $_POST['status'] : 'planning';

        if ($status === 'completed' && ($prog === null || $prog < 100)) {
            $prog = 100;
        }

        if ($pid > 0 && $prog !== null) {
            $stmt = $pdo->prepare("UPDATE projects SET progress = ?, status = ? WHERE id = ?");
            $stmt->execute([$prog, $status, $pid]);
            echo json_encode(['ok' => true, 'progress' => $prog, 'status' => $status, 'msg' => "Saved: {$prog}% ({$status})"]);
        } else {
            echo json_encode(['ok' => false, 'msg' => 'Invalid data']);
        }
        exit;
    }

    if (isset($_POST['add_project'])) {
        $uid = (int)($_POST['user_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $service = trim($_POST['service_type'] ?? '');
        $staging = trim($_POST['staging_url'] ?? '');
        $prog = max(0, min(100, (int)($_POST['progress'] ?? 0)));
        if ($uid > 0 && $title !== '') {
            $stmt = $pdo->prepare("INSERT INTO projects (user_id, title, service_type, staging_url, progress) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$uid, $title, $service, $staging, $prog]);
            $msg = "Project '$title' created ({$prog}%)!";
        } else {
            $err = 'Client aur Project Title zaroori hai.';
        }
    } elseif (isset($_POST['update_project'])) {
        $pid = (int)($_POST['project_id'] ?? 0);
        $prog = max(0, min(100, (int)($_POST['progress'] ?? 0)));
        $status = in_array($_POST['status'] ?? '', ['planning','in_progress','review','completed','paused']) ? $_POST['status'] : 'planning';
        if ($status === 'completed' && $prog < 100) {
            $prog = 100;
        }
        if ($pid > 0) {
            $stmt = $pdo->prepare("UPDATE projects SET progress = ?, status = ? WHERE id = ?");
            $stmt->execute([$prog, $status, $pid]);
            $msg = "Project #$pid updated to {$prog}% ({$status})!";
        }
    }
}

$clients = $pdo->query("SELECT id, name, email FROM users WHERE role='user' ORDER BY name ASC")->fetchAll();
$projects = $pdo->query("SELECT p.*, u.name AS client_name FROM projects p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC")->fetchAll();

$PAGE_TITLE = 'Manage Projects — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold">Projects Management (Live Sync)</h1>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>
  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-semibold"><?= e($err) ?></div><?php endif; ?>

  <form method="POST" action="/admin/projects.php" class="liquid-glass rounded-3xl p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-sm items-end">
    <div>
      <label class="block text-xs text-muted mb-1">Client</label>
      <select name="user_id" required class="input-glass text-xs">
        <?php foreach ($clients as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-xs text-muted mb-1">Project Title</label>
      <input type="text" name="title" required placeholder="e.g. School Portal" class="input-glass text-xs">
    </div>
    <div>
      <label class="block text-xs text-muted mb-1">Service Type</label>
      <input type="text" name="service_type" placeholder="Web / Automation" class="input-glass text-xs">
    </div>
    <div>
      <label class="block text-xs text-muted mb-1">Demo / Staging URL</label>
      <input type="url" name="staging_url" placeholder="https://demo.allautomation.in" class="input-glass text-xs">
    </div>
    <div>
      <label class="block text-xs text-muted mb-1">Progress (%)</label>
      <input type="number" name="progress" min="0" max="100" value="0" class="input-glass text-xs">
    </div>
    <button type="submit" name="add_project" class="btn-primary py-2.5 rounded-xl text-xs cursor-pointer">+ Add Project</button>
  </form>

  <div class="space-y-3">
    <?php foreach ($projects as $p): ?>
      <div class="liquid-glass rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4 text-sm" data-project-card="<?= (int)$p['id'] ?>">
        <div>
          <div class="font-bold"><?= e($p['title']) ?> <span class="text-xs font-normal text-muted">(#<?= (int)$p['id'] ?>)</span></div>
          <div class="text-xs text-muted">
            Client: <?= e($p['client_name']) ?> · <?= e($p['service_type']) ?> · Live: <strong id="live-pct-<?= (int)$p['id'] ?>"><?= (int)$p['progress'] ?>%</strong>
          </div>
          <div id="save-msg-<?= (int)$p['id'] ?>" class="text-[11px] text-emerald-400 font-semibold mt-1 hidden"></div>
        </div>

        <form method="POST" action="/admin/projects.php" class="flex flex-wrap items-center gap-3 text-xs" onsubmit="return saveProjectLive(event, <?= (int)$p['id'] ?>)">
          <input type="hidden" name="project_id" value="<?= (int)$p['id'] ?>">
          <input type="range" id="range-<?= (int)$p['id'] ?>" min="0" max="100" value="<?= (int)$p['progress'] ?>" class="w-28 accent-cyan-400 cursor-pointer"
                 oninput="document.getElementById('num-<?= (int)$p['id'] ?>').value=this.value">
          <input type="number" id="num-<?= (int)$p['id'] ?>" name="progress" min="0" max="100" value="<?= (int)$p['progress'] ?>" class="input-glass w-16 py-1.5 px-2 text-xs text-center"
                 oninput="document.getElementById('range-<?= (int)$p['id'] ?>').value=this.value">
          <select id="status-<?= (int)$p['id'] ?>" name="status" class="input-glass w-auto py-1.5 px-2 text-xs">
            <?php foreach (['planning','in_progress','review','completed','paused'] as $st): ?>
              <option value="<?= $st ?>" <?= $p['status']===$st?'selected':'' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" name="update_project" class="btn-primary px-3.5 py-1.5 rounded-lg text-xs cursor-pointer">Update</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<script>
async function saveProjectLive(e, pid) {
  e.preventDefault();
  const prog = document.getElementById('num-' + pid).value;
  const status = document.getElementById('status-' + pid).value;
  const msgEl = document.getElementById('save-msg-' + pid);
  const liveEl = document.getElementById('live-pct-' + pid);

  const fd = new FormData();
  fd.append('ajax_update', '1');
  fd.append('project_id', pid);
  fd.append('progress', prog);
  fd.append('status', status);

  try {
    const res = await fetch('/admin/projects.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.ok) {
      document.getElementById('num-' + pid).value = data.progress;
      document.getElementById('range-' + pid).value = data.progress;
      document.getElementById('status-' + pid).value = data.status;
      liveEl.textContent = data.progress + '%';
      msgEl.textContent = '✓ ' + data.msg;
      msgEl.classList.remove('hidden', 'text-red-400');
      msgEl.classList.add('text-emerald-400');
      setTimeout(() => msgEl.classList.add('hidden'), 2500);
    } else {
      msgEl.textContent = '✗ ' + data.msg;
      msgEl.classList.remove('hidden', 'text-emerald-400');
      msgEl.classList.add('text-red-400');
    }
  } catch (err) {
    msgEl.textContent = '✗ Network error';
    msgEl.classList.remove('hidden');
  }
  return false;
}
</script>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
