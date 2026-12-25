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
?><!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE ?? "Login — " . ($SITE_NAME ?? "All Automation")) ?></title>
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
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=54">
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4"><?php
?>
<section class="max-w-lg w-full mx-auto px-4 py-14">
  <div class="liquid-glass rounded-3xl p-8 sm:p-10 sm:p-8 space-y-5">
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
        <input type="email" name="email" required class="input-glass text-sm">
      </div>
      <div>
        <label class="block text-xs text-muted mb-1">Password</label>
        <div class="relative">
          <input type="password" name="password" required placeholder="••••••••" class="input-glass text-sm pr-10">
          <button type="button" onclick="togglePassword(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white transition" aria-label="Toggle password visibility"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg></button>
        </div>
      </div>
      <div class="flex justify-end -mt-1">
        <a href="/forgot-password.php" class="text-xs font-medium text-cyan-600 dark:text-cyan-300 hover:underline">Forgot password?</a>
      </div>
      <button type="submit" class="w-full btn-primary py-3 rounded-xl text-sm cursor-pointer">Login to Client Portal →</button>
    </form>

    <div class="text-center text-xs text-muted pt-2 border-t border-white/10">
      Create new account: <a href="/register.php" class="underline font-semibold">Register now</a></p><p class="text-center text-xs text-slate-400 mt-2">Are you an admin? <a href="/admin/login.php" class="text-sky-400 hover:underline font-medium">Admin Login</a>
    </div>
    <div class="text-[11px] text-muted text-center">
    </div>
  </div>
</section>
<script>
function togglePassword(btn) {
  const input = btn.parentElement.querySelector("input");
  const isPass = input.type === "password";
  input.type = isPass ? "text" : "password";
  btn.innerHTML = isPass
    ? `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>`
    : `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>`;
}
</script>
<script>
(function() {
  const root = document.documentElement;
  // Remove old floating button if present
  const oldBtn = document.getElementById("aaLoginThemeToggle");
  if (oldBtn) oldBtn.remove();

  // Locate the main login card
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

