<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || strlen($password) < 6) {
            $err = 'Naam, valid email aur kam se kam 6 characters ka password zaroori hai.';
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $check->execute([$email]);
            if ($check->fetch()) {
                $err = 'Ye email pehle se registered hai. Please login.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, company, password_hash, role) VALUES (?, ?, ?, ?, ?, 'user')");
                $stmt->execute([$name, $email, $phone, $company, $hash]);
                $uid = (int)$pdo->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['user_id'] = $uid;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                logActivity('register', 'New client registered: ' . $email);
                redirect('/user/dashboard.php');
            }
        }
    }
}

$PAGE_TITLE = 'Register — ' . $SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>
<section class="max-w-md mx-auto px-4 py-14">
  <div class="liquid-glass rounded-3xl p-6 sm:p-8 space-y-5">
    <div class="text-center space-y-1">
      <h1 class="text-2xl font-bold">Client Account Banayein</h1>
      <p class="text-xs text-muted">Apne projects, invoices aur support tickets ek jagah track karein.</p>
    </div>

    <?php if ($err): ?>
      <div class="p-3 rounded-xl bg-red-500/15 border border-red-500/30 text-xs"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-3 text-sm">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted mb-1">Full Name *</label>
        <input type="text" name="name" required class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Email *</label>
        <input type="email" name="email" required class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">WhatsApp / Phone</label>
        <input type="tel" name="phone" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Company / School Name</label>
        <input type="text" name="company" class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Password (min 6 chars) *</label>
        <input type="password" name="password" required minlength="6" class="input-glass text-sm">
      </div>
      <button type="submit" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Create Account →</button>
    </form>

    <div class="text-center text-xs text-muted pt-2 border-t border-white/10">
      Already have an account? <a href="/login.php" class="underline font-semibold">Login</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
