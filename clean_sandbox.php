<?php
require __DIR__ . '/config/config.php';
$deleted = $pdo->exec("DELETE FROM domain_orders WHERE razorpay_payment_id LIKE 'SANDBOX_%' OR amount_inr = 0");
echo "Done! Deleted {$deleted} old sandbox orders. Ab is file ko delete kar do.";
