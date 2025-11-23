<?php
/**
 * Deposit API Endpoint
 * Handles user funding (bank, momo, card, crypto) into wallet.
 */
header('Content-Type: application/json');
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$hostOrigin = $scheme . '://' . $_SERVER['HTTP_HOST'];
$origin = (isset($_SERVER['HTTP_ORIGIN']) && stripos($_SERVER['HTTP_ORIGIN'], $_SERVER['HTTP_HOST']) !== false)
    ? $_SERVER['HTTP_ORIGIN']
    : $hostOrigin;
header('Access-Control-Allow-Origin: ' . $origin);
header('Access-Control-Allow-Credentials: true');
header('Vary: Origin');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/FeeCalculator.php';
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/LinkedSource.php';
require_once __DIR__ . '/../helpers/Notifier.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('Method not allowed', null, 405);
}

Auth::require();
$userId = Auth::id();

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    Response::validationError(['request' => 'Invalid JSON body']);
}

// CSRF token check if provided
if (isset($data['csrf_token']) && !Auth::verifyCsrfToken($data['csrf_token'])) {
    Response::forbidden('Invalid CSRF token');
}

$amount = Validator::amount($data['amount'] ?? 0);
$currency = Validator::currency($data['currency'] ?? 'GHS');
$sourceType = strtolower($data['source_type'] ?? '');
$note = Validator::sanitizeString($data['note'] ?? '');
$sourceId = $data['source_id'] ?? null;

$errors = [];
if (!$amount) { $errors['amount'] = 'Invalid amount'; }
if (!$currency) { $errors['currency'] = 'Invalid currency'; }
if (!$sourceType || !in_array($sourceType, ['bank','momo','card','crypto'])) {
    $errors['source_type'] = 'Invalid source_type';
}
if (!empty($errors)) {
    Response::validationError($errors);
}

// Optional: verify linked source belongs to user
if ($sourceId) {
    $srcModel = new LinkedSource();
    $src = $srcModel->findById($sourceId, $userId);
    if (!$src) {
        Response::validationError(['source_id' => 'Linked source not found']);
    }
}

// Compute fees based on source type
$processingFee = 0;
switch ($sourceType) {
    case 'bank':   $processingFee = FeeCalculator::bankFee($amount, $currency); break;
    case 'momo':   $processingFee = FeeCalculator::momoFee($amount, $currency); break;
    case 'card':   $processingFee = FeeCalculator::cardFee($amount, $currency); break;
    case 'crypto': $processingFee = FeeCalculator::cryptoFee($amount, $data['network'] ?? null); break;
}
// For deposits we can waive fees; pass flag fee_waived to allow UI clarity
$feeWaived = (bool)($data['fee_waived'] ?? true);
if ($feeWaived) { $processingFee = 0; }

$totalReceived = $amount - $processingFee;
if ($totalReceived < 0) { $totalReceived = 0; }

$transactionData = [
    'user_id' => $userId,
    'transaction_type' => 'deposit',
    'category' => $sourceType,
    'amount' => $amount,
    'currency' => $currency,
    'fee' => $processingFee,
    'exchange_fee' => 0,
    'total_amount' => $amount, // original gross amount
    'status' => 'completed',
    'payment_method' => $sourceType,
    'description' => ucfirst($sourceType) . ' deposit' . ($note ? (': '.$note) : '')
];

try {
    $txModel = new Transaction();
    $transactionId = $txModel->create($transactionData);
    if (!$transactionId) {
        Response::error('Failed to record deposit');
    }

    // Notify user in real-time (email + SMS)
    Notifier::notifyTransactionStatus($transactionId, ['email'=>true,'sms'=>true]);

    Response::success('Deposit recorded', [
        'transaction_id' => $transactionId,
        'amount' => $amount,
        'fee' => $processingFee,
        'net_amount' => $totalReceived,
        'currency' => $currency
    ], 201);
} catch (Exception $e) {
    error_log('Deposit error: '.$e->getMessage());
    Response::serverError('Could not process deposit');
}
