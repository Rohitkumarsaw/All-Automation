<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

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
$amountInr = (int)($data['amount_inr'] ?? 0);
$domain = trim($data['domain'] ?? '');

if ($amountInr <= 0 || $domain === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Invalid amount or domain.']);
    exit;
}

$keyId = get_setting('razorpay_key_id', '');
$keySecret = get_setting('razorpay_key_secret', '');

if ($keyId === '' || $keySecret === '') {
    echo json_encode([
        'ok' => true,
        'mode' => 'sandbox',
        'order_id' => 'SANDBOX_ORD_' . strtoupper(bin2hex(random_bytes(4))),
        'amount' => $amountInr * 100,
        'key_id' => ''
    ]);
    exit;
}

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD => $keyId . ':' . $keySecret,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode([
        'amount' => $amountInr * 100,
        'currency' => 'INR',
        'receipt' => 'aa_' . time(),
        'notes' => ['domain' => $domain],
    ]),
]);
$raw = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$res = json_decode($raw ?: '{}', true);
if ($httpCode >= 200 && $httpCode < 300 && !empty($res['id'])) {
    echo json_encode([
        'ok' => true,
        'mode' => 'live',
        'order_id' => $res['id'],
        'amount' => $res['amount'],
        'key_id' => $keyId,
    ]);
    exit;
}

http_response_code(502);
echo json_encode([
    'ok' => false,
    'error' => $res['error']['description'] ?? 'Could not create Razorpay order. Check your keys in Admin Settings.'
]);
