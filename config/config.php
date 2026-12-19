<?php
if (session_status() === PHP_SESSION_NONE) {
    $reqPath = $_SERVER['SCRIPT_NAME'] ?? '';
    if (strpos($reqPath, '/admin/') === 0) {
        session_name('AA_ADMIN_SESS');
    } else {
        session_name('AA_USER_SESS');
    }
    session_start();
}

require_once __DIR__ . '/db.php';

function getSetting($key, $default = '') {
    global $pdo;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
            foreach ($stmt->fetchAll() as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Exception $e) {}
    }
    return $cache[$key] ?? $default;
}

function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn() || isAdmin()) {
        redirect('/login.php');
    }
}

function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        redirect('/admin/login.php');
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function logActivity($action, $details = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'] ?? null, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (Exception $e) {}
}

$SITE_NAME = getSetting('site_name', 'All Automation');
$WHATSAPP_NUM = getSetting('whatsapp_number', '919257796174');
$BUSINESS_EMAIL = getSetting('business_email', 'info@allautomation.in');
$LOCATION = getSetting('location', 'Patna, Bihar, India');
$GSTIN = getSetting('gstin_udyam', '');
