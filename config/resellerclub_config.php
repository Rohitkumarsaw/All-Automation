<?php
// ResellerClub API Configuration
// Values can be overridden from Admin Settings DB table (get_setting) if available.

$rc_env = function_exists('get_setting') ? get_setting('rc_env', 'TEST') : 'TEST'; // TEST or LIVE
$rc_user_id = function_exists('get_setting') ? get_setting('rc_auth_userid', '') : '';
$rc_api_key = function_exists('get_setting') ? get_setting('rc_api_key', '') : '';

return [
    'env'         => strtoupper($rc_env), // 'TEST' or 'LIVE'
    'auth_userid' => trim($rc_user_id),
    'api_key'     => trim($rc_api_key),
    'base_url'    => strtoupper($rc_env) === 'LIVE'
        ? 'https://httpapi.com/api'
        : 'https://test.httpapi.com/api',
    'timeout'     => 25,
    'log_file'    => __DIR__ . '/../logs/resellerclub_api.log',
    'default_ns'  => ['ns1.example.com', 'ns2.example.com'],
];
