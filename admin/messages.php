<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = ''): string {
        global $pdo;
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $cache[$row['setting_key']] = (string)$row['setting_value'];
                }
            } catch (Throwable $e) {
                $cache = [];
            }
        }
        return (array_key_exists($key, $cache) && $cache[$key] !== '') ? $cache[$key] : $default;
    }
}

// Ensure contact_messages table exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        email VARCHAR(190) NOT NULL,
        service VARCHAR(160) DEFAULT '',
        message TEXT NOT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh the page.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'save_contact_details') {
            $keys = [
                'contact_badge',
                'contact_title',
                'contact_subtitle',
                'business_email',
                'contact_sla',
                'social_instagram_handle',
                'contact_call_text'
            ];
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            foreach ($keys as $k) {
                if (array_key_exists($k, $_POST)) {
                    $stmt->execute([$k, trim($_POST[$k])]);
                }
            }
            $msg = 'Contact section details updated successfully!';
        } elseif ($action === 'toggle_read') {
            $id = (int)($_POST['id'] ?? 0);
            $newState = (int)($_POST['is_read'] ?? 1);
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = ? WHERE id = ?");
                $stmt->execute([$newState, $id]);
                $msg = $newState ? 'Message marked as read.' : 'Message marked as unread.';
            }
        } elseif ($action === 'delete_message') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
                $stmt->execute([$id]);
                $msg = 'Message deleted.';
            }
        }
    }
}

// Fetch messages
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$unreadCount = 0;
foreach ($messages as $m) {
    if (!(int)$m['is_read']) $unreadCount++;
}

$PAGE_TITLE = 'Contact Messages & Details — ' . $SITE_NAME;
include __DIR__ . '/../includes/admin_header.php';
?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 space-y-8">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Contact Messages & Details</h1>
      <p class="text-sm text-muted mt-1">Home page ke #contact section ki details update karo aur form submissions manage karo.</p>
    </div>
    <div class="flex items-center gap-3">
      <span class="liquid-glass rounded-full px-4 py-1.5 text-xs font-semibold">
        Total: <?= count($messages) ?>
      </span>
      <span class="liquid-glass rounded-full px-4 py-1.5 text-xs font-semibold <?= $unreadCount > 0 ? 'text-amber-400' : '' ?>">
        Unread: <?= $unreadCount ?>
      </span>
    </div>
  </div>

  <?php if ($msg): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 text-sm font-semibold text-emerald-400 border border-emerald-500/30">
      <?= e($msg) ?>
    </div>
  <?php endif; ?>
  <?php if ($err): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 text-sm font-semibold text-red-400 border border-red-500/30">
      <?= e($err) ?>
    </div>
  <?php endif; ?>

  <!-- Section 1: Edit Contact Section Details -->
  <section class="liquid-glass rounded-3xl p-6 sm:p-7">
    <h2 class="text-lg font-bold mb-4">Edit #contact Section Details</h2>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save_contact_details">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Top Badge Text</label>
          <input type="text" name="contact_badge" value="<?= e(get_setting('contact_badge', 'ALL AUTOMATION • Get In Touch')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Section Heading</label>
          <input type="text" name="contact_title" value="<?= e(get_setting('contact_title', "Let’s Build Something Smart Together")) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold mb-1.5 text-muted">Subtitle</label>
        <textarea name="contact_subtitle" rows="2" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400"><?= e(get_setting('contact_subtitle', 'Custom web apps, mobile apps, ya AI automation workflows ke liye message drop karo—24 hours ke andar reply mil jayega.')) ?></textarea>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Email Address</label>
          <input type="email" name="business_email" value="<?= e(get_setting('business_email', 'contact@allautomation.in')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Response SLA Text</label>
          <input type="text" name="contact_sla" value="<?= e(get_setting('contact_sla', 'Usually within 24 hours (Mon – Sat)')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Instagram Handle (without @)</label>
          <input type="text" name="social_instagram_handle" value="<?= e(get_setting('social_instagram_handle', 'rs_studioz_14')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold mb-1.5 text-muted">Discovery Call Card Text</label>
        <input type="text" name="contact_call_text" value="<?= e(get_setting('contact_call_text', 'Apne project ki requirements share karo aur free technical roadmap pao.')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
      </div>

      <button type="submit" class="btn-gradient rounded-full px-6 py-2.5 text-sm font-semibold cursor-pointer">
        Save Contact Details
      </button>
    </form>
  </section>

  <!-- Section 2: Inbox / Submitted Messages -->
  <section class="liquid-glass rounded-3xl p-6 sm:p-7">
    <h2 class="text-lg font-bold mb-4">Contact Form Submissions</h2>

    <?php if (empty($messages)): ?>
      <p class="text-sm text-muted py-8 text-center">Abhi tak koi message nahi aaya hai.</p>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($messages as $item): ?>
          <div class="rounded-2xl p-4 sm:p-5 border <?= !(int)$item['is_read'] ? 'border-amber-400/50 bg-amber-500/5' : 'border-white/10 bg-black/15' ?>">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-2">
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="font-bold text-sm"><?= e($item['name']) ?></span>
                  <?php if (!(int)$item['is_read']): ?>
                    <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 font-semibold">New</span>
                  <?php endif; ?>
                  <?php if (!empty($item['service'])): ?>
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-white/10 text-muted"><?= e($item['service']) ?></span>
                  <?php endif; ?>
                </div>
                <div class="text-xs text-muted mt-0.5">
                  <a href="mailto:<?= e($item['email']) ?>" class="hover:underline"><?= e($item['email']) ?></a>
                  <span class="mx-1.5">•</span>
                  <?= e(date('d M Y, h:i A', strtotime($item['created_at']))) ?>
                </div>
              </div>

              <div class="flex items-center gap-2">
                <form method="POST" class="inline">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="toggle_read">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <input type="hidden" name="is_read" value="<?= (int)$item['is_read'] ? 0 : 1 ?>">
                  <button type="submit" class="liquid-glass rounded-full px-3 py-1 text-xs font-semibold cursor-pointer">
                    <?= (int)$item['is_read'] ? 'Mark Unread' : 'Mark Read' ?>
                  </button>
                </form>

                <form method="POST" class="inline" onsubmit="return confirm('Delete this message?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_message">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <button type="submit" class="liquid-glass rounded-full px-3 py-1 text-xs font-semibold text-red-400 cursor-pointer">
                    Delete
                  </button>
                </form>
              </div>
            </div>

            <p class="text-sm leading-relaxed whitespace-pre-line opacity-90"><?= e($item['message']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
