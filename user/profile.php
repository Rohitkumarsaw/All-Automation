<?php
require_once __DIR__ . '/../config/config.php';
requireLogin();

$userId = (int)($_SESSION['user_id'] ?? 0);
$msg = '';
$err = '';

// Fetch current user
$stmt = $pdo->prepare("SELECT id, name, email, phone, company, password_hash FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: /logout.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');

        if ($name === '') {
            $err = 'Name cannot be empty.';
        } else {
            $upd = $pdo->prepare("UPDATE users SET name = ?, phone = ?, company = ? WHERE id = ?");
            $upd->execute([$name, $phone, $company, $userId]);
            $_SESSION['user_name'] = $name;
            $msg = 'Profile details updated successfully.';
        }
    } elseif ($action === 'update_credentials') {
        $newEmail = trim($_POST['email'] ?? '');
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (!password_verify($currentPass, $user['password_hash'])) {
            $err = 'Current password is incorrect.';
        } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $err = 'Please enter a valid email address.';
        } else {
            // Check duplicate email
            $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            $chk->execute([$newEmail, $userId]);
            if ($chk->fetch()) {
                $err = 'This email address is already in use by another account.';
            } elseif ($newPass !== '' && strlen($newPass) < 6) {
                $err = 'New password must be at least 6 characters long.';
            } elseif ($newPass !== '' && $newPass !== $confirmPass) {
                $err = 'New password and confirm password do not match.';
            } else {
                if ($newPass !== '') {
                    $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare("UPDATE users SET email = ?, password_hash = ? WHERE id = ?");
                    $upd->execute([$newEmail, $newHash, $userId]);
                    $msg = 'Email and password updated successfully.';
                } else {
                    $upd = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
                    $upd->execute([$newEmail, $userId]);
                    $msg = 'Email address updated successfully.';
                }
                $_SESSION['user_email'] = $newEmail;
            }
        }
    }

    // Refresh user data
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

$PAGE_TITLE = 'Profile & Account Settings — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/header.php';
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold">Profile &amp; Account Settings</h1>
      <p class="text-sm text-muted mt-1">Manage your personal details, login email, and password.</p>
    </div>
    <a href="/user/dashboard.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">← Back to Dashboard</a>
  </div>

  <?php if ($msg): ?>
    <div class="liquid-glass border border-emerald-500/40 bg-emerald-500/10 text-emerald-400 px-4 py-3 rounded-xl text-sm"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($err): ?>
    <div class="liquid-glass border border-red-500/40 bg-red-500/10 text-red-400 px-4 py-3 rounded-xl text-sm"><?= e($err) ?></div>
  <?php endif; ?>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Profile Info -->
    <form method="POST" class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-4">
      <input type="hidden" name="action" value="update_profile">
      <h2 class="text-lg font-bold">Personal Details</h2>

      <div>
        <label class="block text-xs text-muted mb-1">Full Name *</label>
        <input type="text" name="name" value="<?= e($user['name']) ?>" required class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Phone / WhatsApp</label>
        <input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>" class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Company / Organization</label>
        <input type="text" name="company" value="<?= e($user['company'] ?? '') ?>" class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>

      <button type="submit" class="btn-primary px-5 py-2.5 rounded-xl text-xs font-semibold">Save Profile Details</button>
    </form>

    <!-- Email & Password Update -->
    <form method="POST" class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-4">
      <input type="hidden" name="action" value="update_credentials">
      <h2 class="text-lg font-bold">Email &amp; Password</h2>

      <div>
        <label class="block text-xs text-muted mb-1">Login Email *</label>
        <input type="email" name="email" value="<?= e($user['email']) ?>" required class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Current Password *</label>
        <input type="password" name="current_password" required placeholder="Enter current password to confirm" class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">New Password (leave blank to keep current)</label>
        <input type="password" name="new_password" minlength="6" placeholder="Minimum 6 characters" class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Confirm New Password</label>
        <input type="password" name="confirm_password" minlength="6" placeholder="Re-enter new password" class="input-glass w-full px-3.5 py-2.5 rounded-xl text-sm">
      </div>

      <button type="submit" class="btn-primary px-5 py-2.5 rounded-xl text-xs font-semibold">Update Email &amp; Password</button>
    </form>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
