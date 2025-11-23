<?php
// src/api/account_verify.php
// Verifies external broker/crypto account and fetches balance (mock implementation)

header('Content-Type: application/json');
require_once __DIR__ . '/../helpers/Auth.php';
Auth::require();

$userId = Auth::id();
$type = $_GET['type'] ?? $_POST['type'] ?? null;
$platform = $_GET['platform'] ?? $_POST['platform'] ?? null;
$accountId = $_GET['accountId'] ?? $_POST['accountId'] ?? null;

if (!$type || !$platform || !$accountId) {
    http_response_code(400);
    echo json_encode(['success'=>false, 'message'=>'Missing required parameters']);
    exit;
}

// MOCK: Simulate external API call
$valid = true;
$balance = 0;
$currency = 'USD';

if ($type === 'broker') {
    // Simulate broker account check
    $valid = preg_match('/^[a-zA-Z0-9@.]+$/', $accountId);
    $balance = 1000.00 + rand(0, 10000) / 100.0;
    $currency = 'USD';
} elseif ($type === 'crypto') {
    // Simulate crypto wallet check
    $valid = preg_match('/^[a-zA-Z0-9]{20,}$/', $accountId);
    $balance = 0.5 + rand(0, 1000) / 1000.0;
    $currency = $platform === 'Binance' ? 'BNB' : 'BTC';
}

if ($valid) {
    echo json_encode([
        'success' => true,
        'valid' => true,
        'balance' => $balance,
        'currency' => $currency,
        'message' => 'Account verified',
    ]);
} else {
    echo json_encode([
        'success' => false,
        'valid' => false,
        'balance' => 0,
        'currency' => $currency,
        'message' => 'Invalid account ID',
    ]);
}
