<?php
// Usage:
//   php test/status_smoke.php <transaction_id|latest> <status>
// Example:
//   php test/status_smoke.php latest processing
//   php test/status_smoke.php 123 completed

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Transaction.php';

function out($msg){
    fwrite(STDOUT, $msg . PHP_EOL);
}

if ($argc < 3) {
    out('Usage: php test/status_smoke.php <transaction_id|latest> <pending|processing|completed|failed>');
    exit(1);
}

$idArg = $argv[1];
$status = strtolower(trim($argv[2]));

$allowed = ['pending','processing','completed','failed'];
if (!in_array($status, $allowed, true)) {
    out('Error: invalid status. Allowed: ' . implode(',', $allowed));
    exit(1);
}

$db = Database::getInstance();

if ($idArg === 'latest') {
    $row = $db->fetchOne('SELECT id FROM transactions ORDER BY id DESC LIMIT 1');
    if (!$row) {
        out('No transactions found. Create one via the UI/API first.');
        exit(2);
    }
    $transactionId = (int)$row['id'];
} else {
    if (!ctype_digit($idArg)) {
        out('Error: transaction_id must be a number or "latest".');
        exit(1);
    }
    $transactionId = (int)$idArg;
}

$txModel = new Transaction();
$existing = $txModel->findById($transactionId);
if (!$existing) {
    out("Transaction {$transactionId} not found.");
    exit(3);
}

out("Updating transaction {$transactionId} to status '{$status}'...");
$ok = $txModel->updateStatus($transactionId, $status);

if ($ok) {
    out('Status updated and notifications attempted (best-effort).');
    $after = $txModel->findById($transactionId);
    out('New status: ' . ($after['status'] ?? 'unknown'));
    exit(0);
} else {
    out('Failed to update status. Check logs for details.');
    exit(4);
}
