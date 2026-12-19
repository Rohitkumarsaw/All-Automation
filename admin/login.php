<?php
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn() && isAdmin()) {
    redirect('/admin/dashboard.php');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $err = 'Invalid admin email or password.';
        } elseif ($user['status'] !== 'active') {
            $err = 'Admin account is blocked.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = 'admin';
            logActivity('admin_login', 'Admin logged in');
            redirect('/admin/dashboard.php');
        }
    }
}

$PAGE_TITLE = 'Admin Login — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-md mx-auto px-4 py-20">
  <div class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-5">
    <div class="text-center space-y-1">
      <div class="inline-block text-[10px] uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 font-semibold">Admin Control</div>
      <h1 class="text-2xl font-bold">Admin Sign In</h1>
      <p class="text-xs text-muted">Sirf authorized administrators ke liye.</p>
    </div>

    <?php if ($err): ?>
      <div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4 text-sm">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted mb-1">Admin Email</label>
        <input type="email" name="email" required value="admin@allautomation.in" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Password</label>
        <input type="password" name="password" required placeholder="••••••••" class="input-glass text-sm">
      </div>
      <button type="submit" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Login to Admin Panel →</button>
    </form>

    <div class="text-[11px] text-muted text-center pt-2 border-t border-white/10">
      Demo Admin: <code>admin@allautomation.in</code> / <code>password</code>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
