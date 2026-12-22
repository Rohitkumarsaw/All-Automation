<?php
/**
 * Automated Domain Expiry & Renewal Notification Script
 * Run via cron daily: php /path/to/allautomation/cron/domain_expiry_notify.php
 */
require_once __DIR__ . '/../config/config.php';
$mailerFile = __DIR__ . '/../includes/mailer.php';
if (file_exists($mailerFile)) {
    require_once $mailerFile;
}

$daysWindow = 30;
$sent = 0;

try {
    $stmt = $pdo->query("SELECT id, domain, buyer_name, buyer_email, created_at, period_years, status FROM domain_orders WHERE status IN ('paid', 'registered')");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $now = time();

    foreach ($orders as $o) {
        $years = max(1, (int)($o['period_years'] ?? 1));
        $expiryTs = strtotime($o['created_at'] . " +{$years} years");
        $daysLeft = (int)floor(($expiryTs - $now) / 86400);

        if ($daysLeft <= $daysWindow && $daysLeft >= 0) {
            $domain = htmlspecialchars($o['domain']);
            $name = htmlspecialchars($o['buyer_name']);
            $subject = "Action Required: {$o['domain']} expires in {$daysLeft} days";
            $html = "<div style=\"font-family:sans-serif;max-width:560px;margin:0 auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\">"
                  . "<h2 style=\"color:#0f172a;margin-top:0;\">Domain Renewal Reminder</h2>"
                  . "<p style=\"color:#334155;\">Hi {$name}, your domain <strong>{$domain}</strong> is scheduled to expire in <strong>{$daysLeft} days</strong>.</p>"
                  . "<p style=\"color:#334155;\">Please renew soon to avoid any interruption to your website or email services.</p>"
                  . "<p style=\"color:#475569;font-size:13px;\">Need help? Reply to <a href=\"mailto:hello@allautomation.in\">hello@allautomation.in</a>.</p>"
                  . "</div>";

            if (function_exists('send_agency_email')) {
                @send_agency_email($o['buyer_email'], $o['buyer_name'], $subject, $html);
                $sent++;
            }
        }
    }
    echo "Expiry check complete. Reminders queued/sent: {$sent}\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
