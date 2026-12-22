<?php
header('Content-Type: application/json');
require_once __DIR__ . '/domain_helper.php';
require_once __DIR__ . '/../includes/resellerclub_api.php';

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
if (!in_array($tld, $tlds, true)) {
    array_unshift($tlds, $tld);
}

$baseWholesaleInr = [
    'com' => 920,
    'in'  => 550,
    'net' => 1050,
    'io'  => 3600,
    'co'  => 2400,
    'org' => 1100,
    'ai'  => 6500,
];

$rc = new ResellerClubAPI();

// Sandbox / Mock fallback when ResellerClub API keys are not configured yet
if (!$rc->isConfigured()) {
    $results = [];
    foreach ($tlds as $ext) {
        $d = $sld . '.' . $ext;
        $taken = (crc32($d) % 5 === 0);
        $results[] = [
            'domain'       => $d,
            'available'    => !$taken,
            'price_inr'    => apply_agency_markup($baseWholesaleInr[$ext] ?? 1100),
            'period_years' => 1,
        ];
    }
    echo json_encode([
        'ok'      => true,
        'mode'    => 'sandbox',
        'query'   => $primary,
        'results' => $results,
    ]);
    exit;
}

// Live ResellerClub Availability API call
$availRes = $rc->checkAvailability($sld, $tlds);
$results = [];

if ($availRes['ok'] && is_array($availRes['data'])) {
    foreach ($tlds as $ext) {
        $d = $sld . '.' . $ext;
        $status = strtolower($availRes['data'][$d]['status'] ?? 'unknown');
        $available = ($status === 'available');
        $results[] = [
            'domain'       => $d,
            'available'    => $available,
            'status'       => $status,
            'price_inr'    => apply_agency_markup($baseWholesaleInr[$ext] ?? 1100),
            'period_years' => 1,
        ];
    }
    echo json_encode([
        'ok'      => true,
        'mode'    => strtolower($rc->getEnv()),
        'query'   => $primary,
        'results' => $results,
    ]);
    exit;
}

// Graceful API error handling
http_response_code(502);
echo json_encode([
    'ok'    => false,
    'error' => $availRes['error'] ?? 'Could not check domain availability right now.',
]);
