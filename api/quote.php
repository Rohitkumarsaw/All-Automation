<?php
header('Content-Type: application/json');
require_once __DIR__ . '/domain_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$domain = strtolower(trim($data['domain'] ?? ''));
$period = max(1, min(10, (int)($data['period'] ?? 1)));

if ($domain === '' || strpos($domain, '.') === false) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Invalid domain for quote.']);
    exit;
}

$ext = pathinfo($domain, PATHINFO_EXTENSION);
$baseWholesaleInr = ['com' => 920, 'in' => 550, 'net' => 1050, 'io' => 3600, 'co' => 2400];

if (DOMAIN_USE_MOCK) {
    $price = apply_agency_markup(($baseWholesaleInr[$ext] ?? 1100) * $period);
    echo json_encode([
        'ok' => true,
        'mode' => 'sandbox',
        'domain' => $domain,
        'period_years' => $period,
        'price_inr' => $price,
        'quoteToken' => 'aa_qt_' . bin2hex(random_bytes(8)),
        'expires_at' => date('c', time() + 600),
        'requiredAgreements' => ['DOMAIN_REGISTRATION_AGREEMENT', 'WHOIS_PRIVACY_POLICY'],
    ]);
    exit;
}

$res = godaddy_request('POST', '/v3/domains/registration-quotes', [
    'domain' => $domain,
    'period' => $period,
]);

if ($res['status'] >= 200 && $res['status'] < 300) {
    $d = $res['data'];
    $wholesale = isset($d['total']) ? ((float)$d['total'] / 1000000) * 84 : ($baseWholesaleInr[$ext] ?? 1100) * $period;
    echo json_encode([
        'ok' => true,
        'mode' => 'live',
        'domain' => $domain,
        'period_years' => $period,
        'price_inr' => apply_agency_markup($wholesale),
        'quoteToken' => $d['quoteToken'] ?? '',
        'expires_at' => date('c', time() + 600),
        'requiredAgreements' => $d['requiredAgreements'] ?? [],
    ]);
    exit;
}

http_response_code(502);
echo json_encode(['ok' => false, 'error' => 'Unable to lock domain quote right now.']);
