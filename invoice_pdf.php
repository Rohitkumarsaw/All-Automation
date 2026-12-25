<?php
require_once __DIR__ . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    die('Invalid invoice ID.');
}

// Check access: either logged-in Admin or owning User
$isAdmin = !empty($_SESSION['admin_id']) || !empty($_SESSION['is_admin']) || (($_SESSION['role'] ?? '') === 'admin');
$userId  = (int)($_SESSION['user_id'] ?? 0);

if (!$isAdmin && $userId <= 0) {
    header('Location: /login.php');
    exit;
}

// Fetch invoice (join user & project gracefully if columns exist)
try {
    $stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $inv = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    http_response_code(500);
    die('Database error while loading invoice.');
}

if (!$inv) {
    http_response_code(404);
    die('Invoice not found.');
}

// Enforce ownership for clients
if (!$isAdmin && isset($inv['user_id']) && (int)$inv['user_id'] !== $userId) {
    http_response_code(403);
    die('Access denied.');
}

// Optional client lookup
$clientName  = $inv['client_name'] ?? 'Valued Client';
$clientEmail = $inv['client_email'] ?? '';
$clientPhone = $inv['client_phone'] ?? '';

if (empty($inv['client_name']) && !empty($inv['user_id'])) {
    try {
        $uStmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $uStmt->execute([(int)$inv['user_id']]);
        if ($u = $uStmt->fetch(PDO::FETCH_ASSOC)) {
            $clientName  = $u['name'] ?? $u['full_name'] ?? $clientName;
            $clientEmail = $u['email'] ?? $clientEmail;
            $clientPhone = $u['phone'] ?? $clientPhone;
        }
    } catch (Throwable $e) {}
}

$invNo    = $inv['invoice_number'] ?? ('AA-' . str_pad((string)$inv['id'], 5, '0', STR_PAD_LEFT));
$status   = strtolower(trim((string)($inv['status'] ?? 'pending')));
$amount   = (float)($inv['amount'] ?? $inv['total_amount'] ?? $inv['subtotal'] ?? 0);
$tax      = (float)($inv['tax'] ?? $inv['tax_amount'] ?? 0);
$discount = (float)($inv['discount'] ?? 0);
$total    = (float)($inv['total'] ?? $inv['total_amount'] ?? ($amount + $tax - $discount));
if ($total <= 0) $total = $amount;

$issueDate = !empty($inv['created_at']) ? date('d M Y', strtotime($inv['created_at'])) : date('d M Y');
$dueDate   = !empty($inv['due_date']) ? date('d M Y', strtotime($inv['due_date'])) : date('d M Y', strtotime('+7 days'));
$title     = $inv['title'] ?? $inv['subject'] ?? $inv['description'] ?? 'Automation & Digital Services';
$notes     = $inv['notes'] ?? 'Thank you for choosing All Automation. For any billing queries, please reply to our support team.';
$siteName  = $SITE_NAME ?? 'All Automation';
$currency  = '₹';

$statusColors = [
    'paid'      => ['bg' => '#dcfce7', 'text' => '#166534', 'border' => '#86efac', 'label' => 'PAID'],
    'pending'   => ['bg' => '#fef9c3', 'text' => '#854d0e', 'border' => '#fde047', 'label' => 'PENDING'],
    'unpaid'    => ['bg' => '#fee2e2', 'text' => '#991b1b', 'border' => '#fca5a5', 'label' => 'UNPAID'],
    'overdue'   => ['bg' => '#fee2e2', 'text' => '#991b1b', 'border' => '#fca5a5', 'label' => 'OVERDUE'],
    'cancelled' => ['bg' => '#f1f5f9', 'text' => '#475569', 'border' => '#cbd5e1', 'label' => 'CANCELLED'],
];
$badge = $statusColors[$status] ?? $statusColors['pending'];
$autoPrint = isset($_GET['print']) && $_GET['print'] === '1';
?>
<?php
$from = $_GET['from'] ?? '';
$ref  = $_SERVER['HTTP_REFERER'] ?? '';
if ($from === 'admin' || strpos($ref, '/admin/') !== false) {
    $backUrl = '/admin/invoices.php';
} elseif ($from === 'user' || strpos($ref, '/user/') !== false) {
    $backUrl = '/user/invoices.php';
} else {
    $backUrl = $isAdmin ? '/admin/invoices.php' : '/user/invoices.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice <?= htmlspecialchars($invNo) ?> — <?= htmlspecialchars($siteName) ?></title>
  <link rel="icon" type="image/png" href="/assets/img/favicon.png">
  <style>
    @page { size: A4; margin: 10mm; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
      background: #0b0f1d;
      color: #0f172a;
      padding: 28px 16px;
      line-height: 1.5;
    }

    /* Top action bar (hidden when printing/PDF) */
    .no-print {
      max-width: 820px;
      margin: 0 auto 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: transform 0.18s ease, opacity 0.18s ease;
    }
    .btn:hover { transform: translateY(-1px); opacity: 0.94; }
    .btn-back { background: rgba(255,255,255,0.12); color: #f8fafc; border: 1px solid rgba(255,255,255,0.2); }
    .btn-pdf {
      background: linear-gradient(135deg, #00d2ff 0%, #6366f1 55%, #a855f7 100%);
      color: #fff;
      box-shadow: 0 8px 24px -6px rgba(99, 102, 241, 0.55);
    }

    /* A4 Invoice Sheet */
    .sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 30px 70px -20px rgba(0, 0, 0, 0.65);
    }
    .accent-bar {
      height: 8px;
      background: linear-gradient(90deg, #00e5ff 0%, #6366f1 48%, #a855f7 80%, #ec4899 100%);
    }
    .sheet-inner {
      padding: 40px 44px;
    }

    /* Header */
    .inv-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 24px;
      padding-bottom: 28px;
      border-bottom: 1px solid #e2e8f0;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .brand img {
      width: 44px;
      height: 44px;
      object-fit: contain;
    }
    .brand h1 {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: #0f172a;
    }
    .brand p {
      font-size: 12px;
      color: #64748b;
    }
    .inv-title-block {
      text-align: right;
    }
    .inv-title-block .label {
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: #6366f1;
    }
    .inv-title-block .inv-no {
      font-size: 20px;
      font-weight: 800;
      color: #0f172a;
      margin: 2px 0 8px;
    }
    .status-pill {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.08em;
      background: <?= $badge['bg'] ?>;
      color: <?= $badge['text'] ?>;
      border: 1px solid <?= $badge['border'] ?>;
    }

    /* Meta grid */
    .meta-grid {
      display: grid;
      grid-template-columns: 1.3fr 1fr;
      gap: 24px;
      margin: 28px 0;
    }
    .meta-card {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 16px 20px;
    }
    .meta-card .eyebrow {
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: #64748b;
      margin-bottom: 6px;
    }
    .meta-card .name {
      font-size: 15px;
      font-weight: 700;
      color: #0f172a;
    }
    .meta-card .sub {
      font-size: 12.5px;
      color: #475569;
      margin-top: 2px;
    }
    .date-row {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      padding: 3px 0;
    }
    .date-row span:first-child { color: #64748b; }
    .date-row span:last-child { font-weight: 700; color: #0f172a; }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 8px 0 28px;
    }
    thead th {
      background: #0f172a;
      color: #f8fafc;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 12px 16px;
      text-align: left;
    }
    thead th:first-child { border-radius: 10px 0 0 10px; }
    thead th:last-child { border-radius: 0 10px 10px 0; text-align: right; }
    tbody td {
      padding: 16px;
      border-bottom: 1px solid #e2e8f0;
      font-size: 13.5px;
      vertical-align: top;
    }
    tbody td:last-child {
      text-align: right;
      font-weight: 700;
      color: #0f172a;
      white-space: nowrap;
    }
    .item-title { font-weight: 700; color: #0f172a; margin-bottom: 3px; }
    .item-desc { font-size: 12px; color: #64748b; }

    /* Totals */
    .summary-wrap {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 32px;
    }
    .summary-box {
      width: 300px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 16px 20px;
    }
    .sum-row {
      display: flex;
      justify-content: space-between;
      font-size: 13px;
      padding: 5px 0;
      color: #475569;
    }
    .sum-row.total {
      margin-top: 8px;
      padding-top: 12px;
      border-top: 2px solid #0f172a;
      font-size: 17px;
      font-weight: 800;
      color: #0f172a;
    }
    .sum-row.total span:last-child {
      color: #4f46e5;
    }

    /* Footer */
    .inv-footer {
      border-top: 1px solid #e2e8f0;
      padding-top: 18px;
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 20px;
      font-size: 12px;
      color: #64748b;
    }
    .inv-footer strong { color: #0f172a; }
    .sign-box { text-align: right; }
    .sign-line {
      width: 140px;
      height: 1px;
      background: #94a3b8;
      margin: 24px 0 6px auto;
    }

    /* Print overrides */
    @media print {
      body { background: #ffffff !important; padding: 0 !important; }
      .no-print { display: none !important; }
      .sheet { box-shadow: none !important; border-radius: 0 !important; max-width: 100% !important; }
      .sheet-inner { padding: 18px 20px !important; }
      * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
    @media (max-width: 640px) {
      .sheet-inner { padding: 24px 20px; }
      .inv-header, .meta-grid, .inv-footer { grid-template-columns: 1fr; flex-direction: column; text-align: left; }
      .inv-title-block, .sign-box { text-align: left; }
      .sign-line { margin-left: 0; }
      .summary-box { width: 100%; }
    }
  </style>
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=54">
</head>
<body>

  <div class="no-print">
    <a href="<?= htmlspecialchars($backUrl) ?>" class="btn btn-back">← Back</a>
    <button onclick="window.print()" class="btn btn-pdf">↓ Download PDF / Print</button>
  </div>

  <div class="sheet">
    <div class="accent-bar"></div>
    <div class="sheet-inner">

      <!-- Header -->
      <div class="inv-header">
        <div class="brand">
          <img src="/assets/img/logo.png" alt="Logo" onerror="this.style.display='none'">
          <div>
            <h1><?= htmlspecialchars($siteName) ?></h1>
            <p>Web Development • AI Calling • Business Automation</p>
          </div>
        </div>
        <div class="inv-title-block">
          <div class="label">Tax Invoice</div>
          <div class="inv-no">#<?= htmlspecialchars($invNo) ?></div>
          <span class="status-pill"><?= htmlspecialchars($badge['label']) ?></span>
        </div>
      </div>

      <!-- Bill To & Dates -->
      <div class="meta-grid">
        <div class="meta-card">
          <div class="eyebrow">Billed To</div>
          <div class="name"><?= htmlspecialchars($clientName) ?></div>
          <?php if ($clientEmail): ?><div class="sub"><?= htmlspecialchars($clientEmail) ?></div><?php endif; ?>
          <?php if ($clientPhone): ?><div class="sub"><?= htmlspecialchars($clientPhone) ?></div><?php endif; ?>
        </div>
        <div class="meta-card">
          <div class="eyebrow">Invoice Details</div>
          <div class="date-row"><span>Invoice No.</span><span><?= htmlspecialchars($invNo) ?></span></div>
          <div class="date-row"><span>Issue Date</span><span><?= htmlspecialchars($issueDate) ?></span></div>
          <div class="date-row"><span>Due Date</span><span><?= htmlspecialchars($dueDate) ?></span></div>
        </div>
      </div>

      <!-- Line Item Table -->
      <table>
        <thead>
          <tr>
            <th>Service / Description</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <div class="item-title"><?= htmlspecialchars($title) ?></div>
              <div class="item-desc">Professional digital service delivered by <?= htmlspecialchars($siteName) ?>.</div>
            </td>
            <td><?= $currency . number_format($amount > 0 ? $amount : $total, 2) ?></td>
          </tr>
        </tbody>
      </table>

      <!-- Totals -->
      <div class="summary-wrap">
        <div class="summary-box">
          <div class="sum-row"><span>Subtotal</span><span><?= $currency . number_format($amount > 0 ? $amount : $total, 2) ?></span></div>
          <?php if ($tax > 0): ?>
            <div class="sum-row"><span>Tax / GST</span><span><?= $currency . number_format($tax, 2) ?></span></div>
          <?php endif; ?>
          <?php if ($discount > 0): ?>
            <div class="sum-row"><span>Discount</span><span>- <?= $currency . number_format($discount, 2) ?></span></div>
          <?php endif; ?>
          <div class="sum-row total"><span>Total Due</span><span><?= $currency . number_format($total, 2) ?></span></div>
        </div>
      </div>

      <!-- Footer -->
      <div class="inv-footer">
        <div style="max-width: 65%;">
          <strong>Notes & Terms</strong><br>
          <?= nl2br(htmlspecialchars($notes)) ?>
        </div>
        <div class="sign-box">
          <div class="sign-line"></div>
          <strong>Authorized Signatory</strong><br>
          <?= htmlspecialchars($siteName) ?>
        </div>
      </div>

    </div>
  </div>

  <?php if ($autoPrint): ?>
  <script>
    window.addEventListener('load', () => setTimeout(() => window.print(), 300));
  </script>
  <?php endif; ?>

<script type="module" src="/assets/js/light-aurora.js?v=6"></script>
<script type="module" src="/assets/js/dark-3d-engine.js?v=6"></script>
</body>
</html>
