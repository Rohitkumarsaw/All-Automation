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
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — All Automation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: "class" };</script>
  <link rel="stylesheet" href="/assets/css/style.css?v=1797664087">
  <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=1797664552">
  <link rel="stylesheet" href="/assets/css/premium-dark.css?v=1797667974">
  <link rel="stylesheet" href="/assets/css/premium-light.css?v=1797668056">
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=47">
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4">
<?php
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
<script>
(function() {
  const root = document.documentElement;
  const oldBtn = document.getElementById("aaLoginThemeToggle");
  if (oldBtn) oldBtn.remove();

  const card = document.querySelector(".liquid-glass, form")?.closest(".liquid-glass, div[class*=\"rounded-\"]") || document.querySelector("form");
  if (!card) return;

  if (getComputedStyle(card).position === "static") {
    card.style.position = "relative";
  }

  const btn = document.createElement("button");
  btn.type = "button";
  btn.id = "aaLoginThemeToggle";
  btn.setAttribute("aria-label", "Toggle Light/Dark Theme");
  btn.title = "Switch Light / Dark Theme";
  btn.style.cssText = "position:absolute;top:14px;right:14px;z-index:20;width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;cursor:pointer;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(148,163,184,0.35);background:rgba(255,255,255,0.65);box-shadow:0 4px 12px -4px rgba(0,0,0,0.15);font-size:14px;line-height:1;transition:all 0.2s ease;";

  const icon = document.createElement("span");
  icon.id = "aaLoginThemeIcon";
  btn.appendChild(icon);
  card.appendChild(btn);

  function applyTheme(t) {
    const isDark = t === "dark";
    root.setAttribute("data-theme", t);
    root.classList.toggle("dark", isDark);
    if (document.body) document.body.classList.toggle("dark", isDark);
    icon.textContent = isDark ? "☀️" : "🌙";
    btn.style.background = isDark ? "rgba(15, 23, 42, 0.72)" : "rgba(255, 255, 255, 0.75)";
    btn.style.borderColor = isDark ? "rgba(255, 255, 255, 0.2)" : "rgba(148, 163, 184, 0.35)";
  }

  const saved = localStorage.getItem("theme") || localStorage.getItem("aa_theme") || (root.classList.contains("dark") || root.getAttribute("data-theme") === "dark" ? "dark" : "light");
  applyTheme(saved);

  btn.addEventListener("click", function() {
    const next = (root.classList.contains("dark") || root.getAttribute("data-theme") === "dark") ? "light" : "dark";
    localStorage.setItem("theme", next);
    localStorage.setItem("aa_theme", next);
    if (typeof window.toggleTheme === "function") {
      try { window.toggleTheme(); } catch (e) {}
    }
    applyTheme(next);
  });
})();
</script>
<script type="module" src="/assets/js/light-aurora.js?v=6"></script>
<script type="module" src="/assets/js/dark-3d-engine.js?v=6"></script>
</body>
</html>
