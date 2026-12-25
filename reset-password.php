<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn() && !isAdmin()) {
    redirect('/user/dashboard.php');
}

$rawToken  = trim($_GET['token'] ?? $_POST['token'] ?? '');
$tokenHash = $rawToken !== '' ? hash('sha256', $rawToken) : '';
$err = '';
$msg = '';
$validRow = null;

if ($tokenHash !== '') {
    $stmt = $pdo->prepare("
        SELECT id, email, expires_at, used
        FROM password_resets
        WHERE token_hash = ? AND used = 0 AND expires_at > NOW()
        LIMIT 1
    ");
    $stmt->execute([$tokenHash]);
    $validRow = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } elseif (!$validRow) {
        $err = 'This reset link is invalid or has expired. Please request a new one.';
    } else {
        $newPass     = $_POST['password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 8) {
            $err = 'Password must be at least 8 characters long.';
        } elseif ($newPass !== $confirmPass) {
            $err = 'Passwords do not match.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ? AND role = 'user' LIMIT 1");
            $upd->execute([$newHash, $validRow['email']]);

            // Mark token as used
            $pdo->prepare("UPDATE password_resets SET used = 1 WHERE id = ?")->execute([$validRow['id']]);
            $validRow = null;
            $msg = 'Your password has been updated successfully! You can now log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password • ALL AUTOMATION</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    (function () {
      const saved = localStorage.getItem('aa_theme') || 'dark';
      document.documentElement.setAttribute('data-theme', saved);
      document.documentElement.classList.toggle('dark', saved === 'dark');
    })();
  </script>
  <style>
    :root {
      --bg: linear-gradient(135deg, #e0f2fe 0%, #f5f3ff 50%, #ecfeff 100%);
      --card-bg: rgba(255, 255, 255, 0.72);
      --card-border: rgba(15, 23, 42, 0.12);
      --text-main: #0f172a;
      --text-muted: #475569;
      --input-bg: rgba(255, 255, 255, 0.85);
      --input-border: rgba(15, 23, 42, 0.15);
      --toggle-bg: rgba(15, 23, 42, 0.08);
      --link: #0e7490;
      --msg-ok-text: #065f46;
      --msg-ok-bg: rgba(16, 185, 129, 0.14);
      --msg-ok-border: rgba(5, 150, 105, 0.35);
      --msg-err-text: #991b1b;
      --msg-err-bg: rgba(239, 68, 68, 0.12);
      --msg-err-border: rgba(220, 38, 38, 0.35);
    }
    html[data-theme="dark"] {
      --bg: radial-gradient(circle at top left, #083344 0%, #090d16 45%, #2e1065 100%);
      --card-bg: rgba(15, 23, 42, 0.62);
      --card-border: rgba(255, 255, 255, 0.14);
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
      --input-bg: rgba(2, 6, 23, 0.6);
      --input-border: rgba(255, 255, 255, 0.15);
      --toggle-bg: rgba(255, 255, 255, 0.08);
      --link: #67e8f9;
      --msg-ok-text: #6ee7b7;
      --msg-ok-bg: rgba(16, 185, 129, 0.12);
      --msg-ok-border: rgba(52, 211, 153, 0.35);
      --msg-err-text: #fca5a5;
      --msg-err-bg: rgba(239, 68, 68, 0.12);
      --msg-err-border: rgba(248, 113, 113, 0.35);
    }
    body {
      background: var(--bg);
      color: var(--text-main);
      min-height: 100vh;
      font-family: system-ui, -apple-system, sans-serif;
    }
    .auth-card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    }
    .auth-input {
      background: var(--input-bg);
      border: 1px solid var(--input-border);
      color: var(--text-main);
      border-radius: 0.75rem;
      padding: 0.75rem 1rem;
      width: 100%;
      outline: none;
      transition: border-color 0.2s;
    }
    .auth-input:focus { border-color: #22d3ee; }
    .theme-btn {
      background: var(--toggle-bg);
      border: 1px solid var(--card-border);
      color: var(--text-main);
    }
    .text-muted-custom { color: var(--text-muted); }
    .link-custom { color: var(--link); }
  </style>
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=47">
</head>
<body class="min-h-screen flex items-center justify-center p-4">
  <div class="relative w-full max-w-md auth-card rounded-3xl p-8 space-y-6">
    <button type="button" onclick="toggleAuthTheme()" title="Toggle Light / Dark Theme" aria-label="Toggle Theme"
      class="theme-btn absolute top-5 right-5 w-9 h-9 rounded-xl flex items-center justify-center text-base cursor-pointer transition hover:scale-105">
      <span id="themeIcon">🌙</span>
    </button>

    <div class="text-center space-y-1 pr-6 pl-6">
      <h1 class="text-2xl font-bold">Set New Password</h1>
      <p class="text-xs text-muted-custom">Choose a strong password (minimum 8 characters).</p>
    </div>

    <?php if ($err): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-err-text); background: var(--msg-err-bg); border: 1px solid var(--msg-err-border);"><?= e($err) ?></div>
    <?php endif; ?>

    <?php if ($msg): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-ok-text); background: var(--msg-ok-bg); border: 1px solid var(--msg-ok-border);"><?= e($msg) ?></div>
      <a href="/login.php" class="block text-center w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition shadow-lg">
        Go to Login →
      </a>
    <?php elseif (!$validRow): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-err-text); background: var(--msg-err-bg); border: 1px solid var(--msg-err-border);">
        This reset link is invalid or has expired. Please request a new reset link.
      </div>
      <a href="/forgot-password.php" class="block text-center w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition shadow-lg">
        Request New Link →
      </a>
    <?php else: ?>
      <form method="POST" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="token" value="<?= e($rawToken) ?>">
        <div>
          <label class="block text-xs text-muted-custom mb-1.5">New Password</label>
          <input type="password" name="password" minlength="8" required placeholder="••••••••" class="auth-input text-sm">
        </div>
        <div>
          <label class="block text-xs text-muted-custom mb-1.5">Confirm Password</label>
          <input type="password" name="confirm_password" minlength="8" required placeholder="••••••••" class="auth-input text-sm">
        </div>
        <button type="submit" class="w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition cursor-pointer shadow-lg">
          Update Password →
        </button>
      </form>
    <?php endif; ?>

    <div class="text-center text-xs text-muted-custom">
      <a href="/login.php" class="link-custom hover:underline font-medium">Back to Login</a>
    </div>
  </div>

  <script>
    function updateThemeIcon() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      document.getElementById('themeIcon').textContent = isDark ? '☀️' : '🌙';
    }
    function toggleAuthTheme() {
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      document.documentElement.classList.toggle('dark', next === 'dark');
      localStorage.setItem('aa_theme', next);
      updateThemeIcon();
    }
    updateThemeIcon();
  </script>
<script type="module" src="/assets/js/light-aurora.js?v=6"></script>
<script type="module" src="/assets/js/dark-3d-engine.js?v=6"></script>
</body>
</html>
