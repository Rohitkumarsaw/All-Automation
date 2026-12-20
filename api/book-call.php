<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// Load DB config
if (file_exists(__DIR__ . '/../config/config.php')) {
    require_once __DIR__ . '/../config/config.php';
} elseif (file_exists(__DIR__ . '/../config/db.php')) {
    require_once __DIR__ . '/../config/db.php';
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name     = trim((string)($data['name'] ?? $data['full_name'] ?? 'Website Lead'));
$whatsapp = trim((string)($data['whatsapp'] ?? $data['phone'] ?? $data['mobile'] ?? ''));
$email    = trim((string)($data['email'] ?? ''));
$service  = trim((string)($data['project_type'] ?? $data['service_interest'] ?? $data['service'] ?? 'General Inquiry'));
$budget   = trim((string)($data['budget'] ?? $data['budget_tier'] ?? ''));
$timeline = trim((string)($data['timeline'] ?? ''));
$notes    = trim((string)($data['message'] ?? $data['notes'] ?? $data['brief'] ?? ''));
$source   = trim((string)($data['source_page'] ?? '4-step-wizard'));

$messageParts = [];
if ($timeline !== '') $messageParts[] = "Timeline: " . $timeline;
if ($notes !== '')    $messageParts[] = $notes;
$finalMessage = implode("\n", $messageParts);

// 1) Save backup copy locally in uploads/leads.log
$logDir = __DIR__ . '/../uploads';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0775, true);
}
$logLine = date('Y-m-d H:i:s') . ' | ' . json_encode([
    'name' => $name,
    'whatsapp' => $whatsapp,
    'email' => $email,
    'service_interest' => $service,
    'budget_tier' => $budget,
    'message' => $finalMessage,
    'source_page' => $source,
], JSON_UNESCAPED_UNICODE) . PHP_EOL;
@file_put_contents($logDir . '/leads.log', $logLine, FILE_APPEND | LOCK_EX);

// 2) Insert directly into MySQL `leads` table
$dbSaved = false;
$leadId = null;
$dbError = null;

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmt = $pdo->prepare(
            "INSERT INTO leads (name, whatsapp, email, service_interest, budget_tier, message, source_page, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'new')"
        );
        $stmt->execute([
            $name !== '' ? $name : 'Website Lead',
            $whatsapp !== '' ? $whatsapp : 'N/A',
            $email !== '' ? $email : null,
            $service !== '' ? $service : null,
            $budget !== '' ? $budget : null,
            $finalMessage !== '' ? $finalMessage : null,
            $source !== '' ? $source : '4-step-wizard',
        ]);
        $leadId = (int)$pdo->lastInsertId();
        $dbSaved = true;
    } catch (Throwable $e) {
        $dbError = $e->getMessage();
    }
}

echo json_encode([
    'ok' => true,
    'saved_to_db' => $dbSaved,
    'lead_id' => $leadId,
    'message' => 'Brief received and saved!',
    'error' => $dbError,
]);
