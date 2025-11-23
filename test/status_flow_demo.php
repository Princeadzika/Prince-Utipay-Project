<?php
// Status Flow Demo
// Creates a dummy transaction for a user and transitions it through
// processing -> completed (or failed), triggering notifications.
//
// Usage:
//   php test/status_flow_demo.php <user_id|latest|create> <deposit|payment|transfer> <amount> <completed|failed> [currency] [delaySec]
// Example:
//   php test/status_flow_demo.php latest transfer 75 completed USD 1

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Transaction.php';
require_once __DIR__ . '/../src/models/User.php';

function out($m){ fwrite(STDOUT, $m.PHP_EOL); }

if ($argc < 5) {
    out('Usage: php test/status_flow_demo.php <user_id|latest|create> <deposit|payment|transfer> <amount> <completed|failed> [currency] [delaySec]');
    exit(1);
}

$userArg  = $argv[1];
$typeArg  = strtolower(trim($argv[2]));
$amount   = (float)$argv[3];
$final    = strtolower(trim($argv[4]));
$currency = $argv[5] ?? 'USD';
$delaySec = isset($argv[6]) ? (int)$argv[6] : 0;

$allowedTypes = ['deposit','payment','transfer'];
$allowedFinal = ['completed','failed'];
if (!in_array($typeArg, $allowedTypes, true)) {
    out('Error: type must be one of: '.implode(',', $allowedTypes));
    exit(1);
}
if (!in_array($final, $allowedFinal, true)) {
    out('Error: final status must be one of: '.implode(',', $allowedFinal));
    exit(1);
}
if (!($amount > 0)) {
    out('Error: amount must be a positive number');
    exit(1);
}

$db = Database::getInstance();

// Resolve user id
if ($userArg === 'latest') {
    $row = $db->fetchOne('SELECT id FROM users ORDER BY id DESC LIMIT 1');
    if (!$row) {
        out('No users found. Use "create" to create a test user.');
        exit(2);
    }
    $userId = (int)$row['id'];
} elseif ($userArg === 'create') {
    $userModel = new User();
    $email = 'test+'.time().'@example.com';
    $uid = $userModel->create($email, 'Test123!@#', 'Test User');
    if (!$uid) {
        out('Failed to create user');
        exit(3);
    }
    $userId = (int)$uid;
    out('Created user '.$email.' with id '.$userId);
} else {
    if (!ctype_digit($userArg)) {
        out('Error: user_id must be a number, or "latest", or "create"');
        exit(1);
    }
    $userId = (int)$userArg;
}

$txModel = new Transaction();

// Prepare dummy transaction
$base = [
    'user_id' => $userId,
    'transaction_type' => $typeArg === 'deposit' ? 'deposit' : ($typeArg === 'payment' ? 'payment' : 'transfer'),
    'amount' => $amount,
    'currency' => $currency,
    'fee' => 0,
    'exchange_fee' => 0,
    'total_amount' => $amount,
    'status' => 'pending',
];

if ($typeArg === 'deposit') {
    $data = $base + [
        'category' => 'bank',
        'payment_method' => 'bank',
        'description' => 'Flow demo bank deposit',
    ];
} elseif ($typeArg === 'payment') {
    $data = $base + [
        'category' => 'utility',
        'payment_method' => 'momo',
        'description' => 'Flow demo utility payment',
        'metadata' => [ 'utilities' => ['power','water'], 'utility_count' => 2 ],
    ];
} else { // transfer
    $data = $base + [
        'category' => 'bank',
        'payment_method' => 'bank',
        'description' => 'Flow demo bank transfer',
    ];
}

// Create and transition
$id = $txModel->create($data);
if (!$id) {
    out('Failed to create demo transaction');
    exit(4);
}
out('Created transaction id: '.$id);

out('→ Updating to processing...');
$ok1 = $txModel->updateStatus($id, 'processing');
if (!$ok1) { out('Failed to set processing'); exit(5); }
if ($delaySec > 0) { sleep($delaySec); }

out('→ Updating to '.$final.'...');
$ok2 = $txModel->updateStatus($id, $final);
if (!$ok2) { out('Failed to set final status'); exit(6); }

$after = $txModel->findById($id);
out('Done. Current status: '.($after['status'] ?? 'unknown'));
out('Notifications attempted (best-effort). Check email/SMS and logs.');
exit(0);
