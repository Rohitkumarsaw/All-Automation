<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/mailer.php';

if (isLoggedIn() && !isAdmin()) {
    redirect('/user/dashboard.php');
}

// Auto-create password_resets table if missing
$pdo->exec("
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(160) NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$err = '';
$msg = '';
$devResetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh and try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err = 'Please enter a valid email address.';
        } else {
            $stmt = $pdo->prepare("SELECT id, name, email, status FROM users WHERE email = ? AND role = 'user' LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && $user['status'] === 'active') {
                $pdo->prepare("UPDATE password_resets SET used = 1 WHERE email = ? AND used = 0")->execute([$email]);

                $rawToken  = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $rawToken);
                $expiresAt = date('Y-m-d H:i:s', time() + 1800);

                $ins = $pdo->prepare("INSERT INTO password_resets (email, token_hash, expires_at) VALUES (?, ?, ?)");
                $ins->execute([$email, $tokenHash, $expiresAt]);

                $scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $resetUrl = $scheme . '://' . $host . '/reset-password.php?token=' . urlencode($rawToken);

                $subject = 'Reset Your Password - ALL AUTOMATION';
                $html = '
                <div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;">
                  <h2 style="margin:0 0 12px;color:#0f172a;">Password Reset Request</h2>
                  <p style="color:#334155;font-size:14px;line-height:1.6;">
                    Hi ' . htmlspecialchars($user['name']) . ',<br><br>
                    We received a request to reset your Client Portal password. Click the button below to set a new password (valid for <strong>30 minutes</strong>):
                  </p>
                  <p style="margin:24px 0;">
                    <a href="' . htmlspecialchars($resetUrl) . '" style="background:#7c3aed;color:#ffffff;padding:12px 22px;border-radius:8px;text-decoration:none;font-weight:600;display:inline-block;">Reset Password</a>
                  </p>
                  <p style="color:#64748b;font-size:12px;word-break:break-all;">
                    Or copy this link:<br>' . htmlspecialchars($resetUrl) . '
                  </p>
                  <p style="color:#94a3b8;font-size:12px;margin-top:20px;">If you did not request this, you can safely ignore this email.</p>
                </div>';

                @send_agency_email($user['email'], $user['name'], $subject, $html);

                if (in_array($host, ['localhost', '127.0.0.1']) || str_starts_with($host, 'localhost:') || str_starts_with($host, '127.0.0.1:')) {
                    $devResetLink = $resetUrl;
                }
            }

            $msg = 'If that email is registered, a password reset link has been sent. Please check your inbox and spam folder.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password • ALL AUTOMATION</title>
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
    .auth-input:focus {
      border-color: #22d3ee;
    }
    .theme-btn {
      background: var(--toggle-bg);
      border: 1px solid var(--card-border);
      color: var(--text-main);
    }
    .text-muted-custom {
      color: var(--text-muted);
    }
    .link-custom {
      color: var(--link);
    }
  </style>
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=47">
</head>
<body class="min-h-screen flex items-center justify-center p-4">
  <div class="relative w-full max-w-md auth-card rounded-3xl p-8 space-y-6">
    <!-- Theme Toggle inside card (top-right) -->
    <button type="button" onclick="toggleAuthTheme()" title="Toggle Light / Dark Theme" aria-label="Toggle Theme"
      class="theme-btn absolute top-5 right-5 w-9 h-9 rounded-xl flex items-center justify-center text-base cursor-pointer transition hover:scale-105">
      <span id="themeIcon">🌙</span>
    </button>

    <div class="text-center space-y-1 pr-6 pl-6">
      <h1 class="text-2xl font-bold">Forgot Password?</h1>
      <p class="text-xs text-muted-custom">Enter your registered client email to receive a reset link.</p>
    </div>

    <?php if ($err): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-err-text); background: var(--msg-err-bg); border: 1px solid var(--msg-err-border);"><?= e($err) ?></div>
    <?php endif; ?>

    <?php if ($msg): ?>
      <div class="rounded-xl text-xs font-medium px-4 py-3" style="color: var(--msg-ok-text); background: var(--msg-ok-bg); border: 1px solid var(--msg-ok-border);"><?= e($msg) ?></div>
    <?php endif; ?>

    <?php if ($devResetLink): ?>
      <div class="rounded-xl border border-cyan-500/40 bg-cyan-500/10 text-xs px-4 py-3 space-y-1 break-all">
        <div class="font-semibold">Local Dev Test Link (only visible on localhost):</div>
        <a href="<?= e($devResetLink) ?>" class="underline link-custom"><?= e($devResetLink) ?></a>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div>
        <label class="block text-xs text-muted-custom mb-1.5">Registered Email</label>
        <input type="email" name="email" required placeholder="you@example.com" class="auth-input text-sm">
      </div>
      <button type="submit" class="w-full py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-cyan-500 to-purple-600 hover:opacity-95 transition cursor-pointer shadow-lg">
        Send Reset Link →
      </button>
    </form>

    <div class="text-center text-xs text-muted-custom">
      Remember your password? <a href="/login.php" class="link-custom hover:underline font-medium">Back to Login</a>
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
