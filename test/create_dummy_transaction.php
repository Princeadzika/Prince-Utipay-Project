<?php
// Usage:
//   php test/create_dummy_transaction.php <user_id|latest|create> <deposit|payment|transfer> <amount> [currency]

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Transaction.php';
require_once __DIR__ . '/../src/models/User.php';

function out($m){ fwrite(STDOUT, $m.PHP_EOL); }

if ($argc < 4) {
    out('Usage: php test/create_dummy_transaction.php <user_id|latest|create> <deposit|payment|transfer> <amount> [currency]');
    exit(1);
}

$userArg = $argv[1];
$typeArg = strtolower(trim($argv[2]));
$amount  = (float)$argv[3];
$currency = $argv[4] ?? 'USD';

$allowedTypes = ['deposit','payment','transfer'];
if (!in_array($typeArg, $allowedTypes, true)) {
    out('Error: type must be one of: '.implode(',', $allowedTypes));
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
        'description' => 'Dummy bank deposit',
    ];
} elseif ($typeArg === 'payment') {
    $data = $base + [
        'category' => 'utility',
        'payment_method' => 'momo',
        'description' => 'Dummy utility payment',
        'metadata' => [ 'utilities' => ['power','water'], 'utility_count' => 2 ],
    ];
} else { // transfer
    $data = $base + [
        'category' => 'bank',
        'payment_method' => 'bank',
        'description' => 'Dummy bank transfer',
    ];
}

$id = $txModel->create($data);
if (!$id) {
    out('Failed to create dummy transaction');
    exit(4);
}

out('Created transaction id: '.$id);
exit(0);
