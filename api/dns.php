<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/resellerclub_api.php';

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$action = strtolower(trim($data['action'] ?? $_GET['action'] ?? 'list'));
$domain = strtolower(trim($data['domain'] ?? $_GET['domain'] ?? ''));

if ($domain === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Domain name is required.']);
    exit;
}

$rc = new ResellerClubAPI();

// Sandbox / Mock fallback when ResellerClub API keys are not configured yet
if (!$rc->isConfigured()) {
    if ($action === 'list') {
        echo json_encode([
            'ok' => true,
            'mode' => 'sandbox',
            'domain' => $domain,
            'whois_privacy' => true,
            'records' => [
                ['type' => 'A', 'host' => '@', 'value' => '198.51.100.42', 'ttl' => 14400],
                ['type' => 'CNAME', 'host' => 'www', 'value' => $domain, 'ttl' => 14400],
                ['type' => 'MX', 'host' => '@', 'value' => 'mail.' . $domain, 'ttl' => 14400],
            ],
        ]);
        exit;
    }
    if ($action === 'add') {
        $type = strtoupper(trim($data['type'] ?? 'A'));
        if (!in_array($type, ['A', 'CNAME', 'MX'], true)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'error' => 'Only A, CNAME, and MX records are supported.']);
            exit;
        }
        echo json_encode([
            'ok' => true,
            'mode' => 'sandbox',
            'message' => "{$type} record saved in sandbox mode for {$domain}.",
        ]);
        exit;
    }
    if ($action === 'whois') {
        $enabled = !empty($data['enabled']);
        echo json_encode([
            'ok' => true,
            'mode' => 'sandbox',
            'whois_privacy' => $enabled,
            'message' => 'WHOIS privacy ' . ($enabled ? 'enabled' : 'disabled') . ' (sandbox mode).',
        ]);
        exit;
    }
}

// Live ResellerClub DNS / WHOIS Privacy calls
if ($action === 'list') {
    $res = $rc->request('GET', 'dns/manage/search-records.json', [
        'domain-name' => $domain,
        'type' => 'A',
        'no-of-records' => 50,
        'page-no' => 1,
    ]);
    echo json_encode($res);
    exit;
}

if ($action === 'add') {
    $type = strtoupper(trim($data['type'] ?? 'A'));
    $host = trim($data['host'] ?? '@');
    $value = trim($data['value'] ?? '');
    $ttl = max(300, (int)($data['ttl'] ?? 14400));

    $endpointMap = [
        'A'     => 'dns/manage/add-ipv4-record.json',
        'CNAME' => 'dns/manage/add-cname-record.json',
        'MX'    => 'dns/manage/add-mx-record.json',
    ];
    if (!isset($endpointMap[$type]) || $value === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'error' => 'Invalid DNS record type or value.']);
        exit;
    }
    $res = $rc->request('POST', $endpointMap[$type], [
        'domain-name' => $domain,
        'host'        => $host,
        'value'       => $value,
        'ttl'         => $ttl,
    ]);
    echo json_encode($res);
    exit;
}

if ($action === 'whois') {
    $orderId = (int)($data['order_id'] ?? 0);
    $enabled = !empty($data['enabled']) ? 'true' : 'false';
    $res = $rc->request('POST', 'domains/modify-privacy-protection.json', [
        'order-id'        => $orderId,
        'protect-privacy' => $enabled,
        'reason'          => 'Customer portal preference',
    ]);
    echo json_encode($res);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Unknown action.']);
