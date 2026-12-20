<?php
require_once __DIR__ . '/../config/domain_config.php';

function domain_rate_limit_ok(): bool {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
    $file = sys_get_temp_dir() . '/aa_dom_rl_' . md5($ip) . '.json';
    $now = time();
    $window = 60;
    $hits = [];
    if (file_exists($file)) {
        $hits = json_decode(file_get_contents($file), true) ?: [];
        $hits = array_values(array_filter($hits, fn($t) => ($now - $t) < $window));
    }
    if (count($hits) >= 60) {
        return false;
    }
    $hits[] = $now;
    @file_put_contents($file, json_encode($hits));
    return true;
}

function apply_agency_markup(float $wholesaleInr): float {
    return round($wholesaleInr * (1 + (AGENCY_MARKUP_PERCENT / 100)));
}

function godaddy_request(string $method, string $path, ?array $body = null, array $extraHeaders = []): array {
    $url = GODADDY_BASE_URL . $path;
    $ch = curl_init($url);
    $headers = array_merge([
        'Authorization: Bearer ' . GODADDY_PAT,
        'Accept: application/json',
        'Content-Type: application/json',
    ], $extraHeaders);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 15,
    ]);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    return [
        'status' => $code,
        'error' => $err,
        'data' => json_decode($raw ?: '{}', true) ?: [],
    ];
}
