<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/resellerclub_api.php';

if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = ''): string {
        global $pdo;
        try {
            $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1");
            $stmt->execute([$key]);
            $val = $stmt->fetchColumn();
            return ($val !== false && $val !== '') ? (string)$val : $default;
        } catch (Throwable $e) {
            return $default;
        }
    }
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$domain = strtolower(trim($data['domain'] ?? ''));
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$phone = preg_replace('/[^0-9]/', '', $data['phone'] ?? '9999999999');
$amountInr = (float)($data['amount_inr'] ?? 0);
$orderId = trim($data['orderId'] ?? '');
$paymentId = trim($data['paymentId'] ?? '');
$signature = trim($data['signature'] ?? '');
$quoteToken = trim($data['quoteToken'] ?? '');

if ($domain === '' || $name === '' || $email === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Domain, name, and billing email are required.']);
    exit;
}

$keySecret = get_setting('razorpay_key_secret', '');
$rc = new ResellerClubAPI();
$apiMode = ($rc->isConfigured() && $rc->getEnv() === 'LIVE') ? 'live' : 'sandbox';

// 1. Verify Razorpay signature if live/test keys are configured and it's not a sandbox payment
if ($keySecret !== '' && strpos($paymentId, 'SANDBOX_') !== 0) {
    $expectedSig = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
    if (!hash_equals($expectedSig, $signature)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Payment verification failed. Please contact support.']);
        exit;
    }
}

$status = 'paid';
$msg = 'Domain order received in sandbox mode. Connect live registrar & payment keys in Admin Settings for real-time registration.';

// 2. Automated ResellerClub Customer Creation + Domain Registration + Default DNS
if ($rc->isConfigured()) {
    $custRes = $rc->createCustomer([
        'email'   => $email,
        'name'    => $name,
        'company' => 'N/A',
        'address' => trim($data['address'] ?? 'India'),
        'city'    => trim($data['city'] ?? 'Kolkata'),
        'state'   => trim($data['state'] ?? 'West Bengal'),
        'country' => 'IN',
        'zipcode' => trim($data['zipcode'] ?? '700001'),
        'phone'   => $phone ?: '9999999999',
    ]);

    $customerId = 0;
    if ($custRes['ok'] && is_numeric($custRes['data'])) {
        $customerId = (int)$custRes['data'];
    } elseif ($custRes['ok'] && isset($custRes['data']['customerid'])) {
        $customerId = (int)$custRes['data']['customerid'];
    }

    if ($customerId > 0) {
        // Default contact ID (can be mapped to a dedicated contact lookup/create call in live setup)
        $contactId = (int)($data['contact_id'] ?? $customerId);
        $regRes = $rc->registerDomain($domain, 1, $customerId, $contactId);

        if ($regRes['ok']) {
            $status = 'registered';
            $msg = "Domain {$domain} has been registered successfully with default DNS configured!";
        } else {
            $status = 'paid';
            $msg = "Payment received. Domain registration is queued for verification.";
        }
    } else {
        $status = 'paid';
        $msg = "Payment received. Customer provisioning is queued for manual verification.";
    }
}

// 3. Save order to domain_orders table
try {
    $stmt = $pdo->prepare("INSERT INTO domain_orders (domain, buyer_name, buyer_email, amount_inr, period_years, quote_token, razorpay_order_id, razorpay_payment_id, status, api_mode, notes) VALUES (?, ?, ?, ?, 1, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$domain, $name, $email, $amountInr, $quoteToken, $orderId, $paymentId ?: ('SANDBOX_PAY_' . time()), $status, $apiMode, $msg]);
    $dbOrderId = 'AA-DOM-' . strtoupper(substr(md5($pdo->lastInsertId() . $domain), 0, 8));
} catch (Throwable $e) {
    $dbOrderId = 'AA-DOM-' . strtoupper(substr(md5(time() . $domain), 0, 8));
}

// 4. Send white-label confirmation email from hello@allautomation.in
$mailerFile = __DIR__ . '/../includes/mailer.php';
if (file_exists($mailerFile)) {
    require_once $mailerFile;
    $emailSubject = "Domain Order Confirmed: {$domain} ({$dbOrderId})";
    $emailHtml = "<div style=\"font-family:sans-serif;max-width:560px;margin:0 auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\">"
               . "<h2 style=\"color:#0f172a;margin-top:0;\">Thank you for your order, " . htmlspecialchars($name) . "!</h2>"
               . "<p style=\"color:#334155;\">Your domain order with <strong>ALL AUTOMATION</strong> has been received.</p>"
               . "<table style=\"width:100%;border-collapse:collapse;margin:16px 0;font-size:14px;\">"
               . "<tr><td style=\"padding:8px;border-bottom:1px solid #e2e8f0;color:#64748b;\">Order ID</td><td style=\"padding:8px;border-bottom:1px solid #e2e8f0;font-weight:bold;\">{$dbOrderId}</td></tr>"
               . "<tr><td style=\"padding:8px;border-bottom:1px solid #e2e8f0;color:#64748b;\">Domain</td><td style=\"padding:8px;border-bottom:1px solid #e2e8f0;font-weight:bold;\">" . htmlspecialchars($domain) . "</td></tr>"
               . "<tr><td style=\"padding:8px;border-bottom:1px solid #e2e8f0;color:#64748b;\">Amount Paid</td><td style=\"padding:8px;border-bottom:1px solid #e2e8f0;font-weight:bold;\">&#8377;" . number_format($amountInr, 0) . "</td></tr>"
               . "<tr><td style=\"padding:8px;color:#64748b;\">Status</td><td style=\"padding:8px;font-weight:bold;color:#059669;\">" . ucfirst($status) . "</td></tr>"
               . "</table>"
               . "<p style=\"color:#475569;font-size:13px;\">Need help? Reply directly to <a href=\"mailto:hello@allautomation.in\">hello@allautomation.in</a>.</p>"
               . "</div>";
    @send_agency_email($email, $name, $emailSubject, $emailHtml);
}

echo json_encode([
    'ok'        => true,
    'order_ref' => $dbOrderId,
    'order_id'  => $dbOrderId,
    'status'    => $status,
    'mode'      => $apiMode,
    'message'   => $msg . " (Order: {$dbOrderId})"
]);
