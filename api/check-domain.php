<?php
header('Content-Type: application/json');
require_once __DIR__ . '/domain_helper.php';

if (!domain_rate_limit_ok()) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Rate limit exceeded (60 req/min). Please wait a moment.']);
    exit;
}

$raw = strtolower(trim($_GET['domain'] ?? ''));
$raw = preg_replace('/[^a-z0-9.\-]/', '', $raw);
if ($raw === '' || strlen($raw) < 2) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid domain name.']);
    exit;
}

$parts = explode('.', $raw);
$sld = $parts[0];
$tld = count($parts) > 1 ? end($parts) : 'com';
$primary = $sld . '.' . $tld;

$tlds = ['com', 'in', 'net', 'io', 'co'];
$baseWholesaleInr = [
    'com' => 920,
    'in'  => 550,
    'net' => 1050,
    'io'  => 3600,
    'co'  => 2400,
];

if (DOMAIN_USE_MOCK) {
    $results = [];
    foreach ($tlds as $ext) {
        $d = $sld . '.' . $ext;
        $taken = (crc32($d) % 5 === 0);
        $results[] = [
            'domain' => $d,
            'available' => !$taken,
            'price_inr' => apply_agency_markup($baseWholesaleInr[$ext] ?? 1100),
            'period_years' => 1,
        ];
    }
    echo json_encode([
        'ok' => true,
        'mode' => 'sandbox',
        'query' => $primary,
        'results' => $results,
    ]);
    exit;
}

// Real GoDaddy v3 calls
$availRes = godaddy_request('GET', '/v3/domains/check-availability?domains=' . urlencode($primary));
$suggRes  = godaddy_request('GET', '/v3/domains/suggestions?query=' . urlencode($sld) . '&limit=5');

$results = [];
if ($availRes['status'] === 200 && !empty($availRes['data']['domains'])) {
    foreach ($availRes['data']['domains'] as $item) {
        $d = $item['domain'] ?? $primary;
        $ext = pathinfo($d, PATHINFO_EXTENSION);
        $wholesale = isset($item['price']) ? ((float)$item['price'] / 1000000) * 84 : ($baseWholesaleInr[$ext] ?? 1100);
        $results[] = [
            'domain' => $d,
            'available' => (bool)($item['available'] ?? false),
            'price_inr' => apply_agency_markup($wholesale),
            'period_years' => 1,
        ];
    }
}
if ($suggRes['status'] === 200 && is_array($suggRes['data'])) {
    foreach (array_slice($suggRes['data'], 0, 5) as $s) {
        $d = $s['domain'] ?? '';
        if (!$d || $d === $primary) continue;
        $ext = pathinfo($d, PATHINFO_EXTENSION);
        $results[] = [
            'domain' => $d,
            'available' => true,
            'price_inr' => apply_agency_markup($baseWholesaleInr[$ext] ?? 1100),
            'period_years' => 1,
        ];
    }
}

echo json_encode([
    'ok' => true,
    'mode' => 'live',
    'query' => $primary,
    'results' => $results,
]);
