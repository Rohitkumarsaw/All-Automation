<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn() && !isAdmin()) {
    redirect('/user/dashboard.php');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'user' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $err = 'Invalid client email or password.';
        } elseif ($user['status'] !== 'active') {
            $err = 'Your account is blocked. Please contact support.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = 'user';
            logActivity('user_login', 'Client logged in');
            redirect('/user/dashboard.php');
        }
    }
}

$PAGE_TITLE = 'Client Login — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-md mx-auto px-4 py-14">
  <div class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-5">
    <div class="text-center space-y-1">
      <div class="inline-block text-[10px] uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 font-semibold">Client Portal</div>
      <h1 class="text-2xl font-bold">Client Login</h1>
      <p class="text-xs text-muted">Apne projects, invoices aur tickets track karein.</p>
    </div>

    <?php if ($err): ?>
      <div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4 text-sm">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted mb-1">Email</label>
        <input type="email" name="email" required value="demo@allautomation.in" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Password</label>
        <input type="password" name="password" required placeholder="••••••••" class="input-glass text-sm">
      </div>
      <button type="submit" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Login to Client Portal →</button>
    </form>

    <div class="text-center text-xs text-muted pt-2 border-t border-white/10">
      Naya account chahiye? <a href="/register.php" class="underline font-semibold">Register karein</a>
    </div>
    <div class="text-[11px] text-muted text-center">
      Demo Client: <code>demo@allautomation.in</code> / <code>password</code>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
