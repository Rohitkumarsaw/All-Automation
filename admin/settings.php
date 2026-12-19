<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh.';
    } else {
        $keys = [
            'site_name', 'business_email', 'whatsapp_number', 'contact_phone',
            'location', 'gstin_udyam', 'office_hours', 'uptime_target',
            'footer_tagline', 'footer_note', 'footer_copyright',
            'social_instagram', 'social_facebook', 'social_youtube',
            'social_telegram', 'social_linkedin', 'social_twitter', 'social_whatsapp_link'
        ];
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        foreach ($keys as $k) {
            if (array_key_exists($k, $_POST)) {
                $stmt->execute([$k, trim($_POST[$k])]);
            }
        }
        $msg = 'Contact, Social Links & Footer settings saved!';
    }
}

$PAGE_TITLE = 'Contact, Social & Footer Settings — ' . $SITE_NAME;

// === Admin Email & Password Update Handler ===
$adminMsg = '';
$adminErr = '';
$adminId = (int)($_SESSION['user_id'] ?? 0);

if ($adminId > 0 && isset($pdo)) {
    $aStmt = $pdo->prepare("SELECT id, email, password_hash FROM users WHERE id = ? LIMIT 1");
    $aStmt->execute([$adminId]);
    $adminUser = $aStmt->fetch(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_admin_credentials' && $adminUser) {
        $newEmail = trim($_POST['admin_email'] ?? '');
        $currentPass = $_POST['admin_current_password'] ?? '';
        $newPass = $_POST['admin_new_password'] ?? '';
        $confirmPass = $_POST['admin_confirm_password'] ?? '';

        if (!password_verify($currentPass, $adminUser['password_hash'])) {
            $adminErr = 'Current password is incorrect.';
        } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $adminErr = 'Please enter a valid email address.';
        } else {
            $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            $chk->execute([$newEmail, $adminId]);
            if ($chk->fetch()) {
                $adminErr = 'This email address is already in use by another account.';
            } elseif ($newPass !== '' && strlen($newPass) < 6) {
                $adminErr = 'New password must be at least 6 characters long.';
            } elseif ($newPass !== '' && $newPass !== $confirmPass) {
                $adminErr = 'New password and confirm password do not match.';
            } else {
                if ($newPass !== '') {
                    $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare("UPDATE users SET email = ?, password_hash = ? WHERE id = ?");
                    $upd->execute([$newEmail, $newHash, $adminId]);
                    $adminMsg = 'Admin email and password updated successfully.';
                } else {
                    $upd = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
                    $upd->execute([$newEmail, $adminId]);
                    $adminMsg = 'Admin email updated successfully.';
                }
                $_SESSION['user_email'] = $newEmail;
                $aStmt->execute([$adminId]);
                $adminUser = $aStmt->fetch(PDO::FETCH_ASSOC);
            }
        }
    }
}
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-3xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">Contact, Social & Footer Settings</h1>
      <p class="text-xs text-muted">Yahan se Contact Details, Social Links aur Footer text live update/remove karein. Jo field khali chhodoge wo website par hide ho jayegi.</p>
    </div>
    <a href="/admin/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Admin Dashboard</a>
  </div>

  <?php if ($msg): ?><div class="p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-xs font-semibold"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs font-semibold"><?= e($err) ?></div><?php endif; ?>

  <form method="POST" class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-6 text-sm">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <!-- Contact Details -->
    <div class="space-y-3">
      <h2 class="font-bold text-base border-b border-white/10 pb-2">Contact Details</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs text-muted mb-1">Site Name</label>
          <input type="text" name="site_name" value="<?= e(getSetting('site_name', 'All Automation')) ?>" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Business Email</label>
          <input type="email" name="business_email" value="<?= e(getSetting('business_email', 'info@allautomation.in')) ?>" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">WhatsApp Number (91 ke saath, bina +)</label>
          <input type="text" name="whatsapp_number" value="<?= e(getSetting('whatsapp_number', '919257796174')) ?>" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Display Phone (optional)</label>
          <input type="text" name="contact_phone" value="<?= e(getSetting('contact_phone', '')) ?>" placeholder="+91 92577 96174" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Location / Address</label>
          <input type="text" name="location" value="<?= e(getSetting('location', 'Patna, Bihar, India')) ?>" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Office Hours (optional)</label>
          <input type="text" name="office_hours" value="<?= e(getSetting('office_hours', '')) ?>" placeholder="Mon–Sat, 10 AM – 7 PM" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">GSTIN / Udyam Number (leave blank to hide)</label>
          <input type="text" name="gstin_udyam" value="<?= e(getSetting('gstin_udyam', '')) ?>" class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Uptime Target</label>
          <input type="text" name="uptime_target" value="<?= e(getSetting('uptime_target', '99.9% target')) ?>" class="input-glass text-sm">
        </div>
      </div>
    </div>

    <!-- Social Media Links -->
    <div class="space-y-3 pt-2">
      <h2 class="font-bold text-base border-b border-white/10 pb-2">Social Media Links</h2>
      <p class="text-[11px] text-muted">Poora URL daalein (e.g. <code>https://instagram.com/allautomation</code>). Jis link ko hatana ho usse khali karke Save karein.</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs text-muted mb-1">Instagram URL</label>
          <input type="url" name="social_instagram" value="<?= e(getSetting('social_instagram', '')) ?>" placeholder="https://instagram.com/..." class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Facebook URL</label>
          <input type="url" name="social_facebook" value="<?= e(getSetting('social_facebook', '')) ?>" placeholder="https://facebook.com/..." class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">WhatsApp Channel / Group URL</label>
          <input type="url" name="social_whatsapp_link" value="<?= e(getSetting('social_whatsapp_link', '')) ?>" placeholder="https://whatsapp.com/channel/..." class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">Telegram URL</label>
          <input type="url" name="social_telegram" value="<?= e(getSetting('social_telegram', '')) ?>" placeholder="https://t.me/..." class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">YouTube URL</label>
          <input type="url" name="social_youtube" value="<?= e(getSetting('social_youtube', '')) ?>" placeholder="https://youtube.com/@..." class="input-glass text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted mb-1">LinkedIn URL</label>
          <input type="url" name="social_linkedin" value="<?= e(getSetting('social_linkedin', '')) ?>" placeholder="https://linkedin.com/in/..." class="input-glass text-sm">
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs text-muted mb-1">X (Twitter) URL</label>
          <input type="url" name="social_twitter" value="<?= e(getSetting('social_twitter', '')) ?>" placeholder="https://x.com/..." class="input-glass text-sm">
        </div>
      </div>
    </div>

    <!-- Footer Content -->
    <div class="space-y-3 pt-2">
      <h2 class="font-bold text-base border-b border-white/10 pb-2">Footer Content</h2>
      <div>
        <label class="block text-xs text-muted mb-1">Footer Tagline / About</label>
        <textarea name="footer_tagline" rows="2" class="input-glass text-sm"><?= e(getSetting('footer_tagline', 'Practical websites, custom PHP/MySQL portals, and workflow automation for growing businesses and institutions in India.')) ?></textarea>
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Footer Security / Small Note (leave blank to hide)</label>
        <input type="text" name="footer_note" value="<?= e(getSetting('footer_note', 'We follow security best practices and respect client data ownership.')) ?>" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Copyright Line</label>
        <input type="text" name="footer_copyright" value="<?= e(getSetting('footer_copyright', '© ' . date('Y') . ' All Automation. All rights reserved.')) ?>" class="input-glass text-sm">
      </div>
    </div>

    <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-xs cursor-pointer">Save All Settings</button>
  </form>
</section>
<section class="max-w-5xl mx-auto px-4 sm:px-6 pb-12">
  <form method="POST" class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-4">
    <input type="hidden" name="action" value="update_admin_credentials">
    <div class="border-b border-white/10 pb-2">
      <h2 class="font-bold text-base">Admin Account — Email &amp; Password</h2>
      <p class="text-xs text-muted mt-0.5">Update your admin login email or password. Enter your current password to confirm changes.</p>
    </div>

    <?php if (!empty($adminMsg)): ?>
      <div class="liquid-glass border border-emerald-500/40 bg-emerald-500/10 text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= e($adminMsg) ?></div>
    <?php endif; ?>
    <?php if (!empty($adminErr)): ?>
      <div class="liquid-glass border border-red-500/40 bg-red-500/10 text-red-400 px-4 py-3 rounded-xl text-sm"><?= e($adminErr) ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs text-muted mb-1">Admin Login Email *</label>
        <input type="email" name="admin_email" value="<?= e($adminUser['email'] ?? '') ?>" required class="input-glass w-full text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Current Password *</label>
        <input type="password" name="admin_current_password" required placeholder="Enter current password" class="input-glass w-full text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">New Password (leave blank to keep current)</label>
        <input type="password" name="admin_new_password" minlength="6" placeholder="Minimum 6 characters" class="input-glass w-full text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Confirm New Password</label>
        <input type="password" name="admin_confirm_password" minlength="6" placeholder="Re-enter new password" class="input-glass w-full text-sm">
      </div>
    </div>

    <button type="submit" class="btn-primary px-6 py-2.5 rounded-xl text-xs cursor-pointer">Update Admin Credentials</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
