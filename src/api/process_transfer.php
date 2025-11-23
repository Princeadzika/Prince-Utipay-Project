<?php
/**
 * Transfer API Endpoint
 * Handles money transfer requests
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

require_once __DIR__ . '/../controllers/TransferController.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('Method not allowed', null, 405);
}

// Check authentication
Auth::require();

// Get request data
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    Response::validationError(['request' => 'Invalid JSON data']);
}

// Verify CSRF token (if provided)
if (isset($data['csrf_token'])) {
    if (!Auth::verifyCsrfToken($data['csrf_token'])) {
        Response::forbidden('Invalid CSRF token');
    }
}

// Determine transfer type
$transferType = $data['transfer_type'] ?? null;

if (!$transferType) {
    Response::validationError(['transfer_type' => 'Transfer type is required']);
}

try {
    $controller = new TransferController();
    $result = null;
    
    switch ($transferType) {
        case 'bank':
        case 'card':
            $result = $controller->processBankTransfer($data);
            break;
            
        case 'momo':
        case 'mobile_money':
            $result = $controller->processMobileMoneyTransfer($data);
            break;
            
        case 'crypto':
        case 'wallet':
            $result = $controller->processCryptoTransfer($data);
            break;
            
        default:
            Response::validationError(['transfer_type' => 'Invalid transfer type']);
    }
    
    if ($result && $result['success']) {
        Response::success($result['message'], [
            'transaction_id' => $result['transaction_id'],
            'transfer_id' => $result['transfer_id'],
            'amount' => $result['amount'],
            'total' => $result['total']
        ]);
    } else {
        if (isset($result['errors'])) {
            Response::validationError($result['errors']);
        } else {
            Response::error($result['error'] ?? 'Transfer processing failed');
        }
    }
    
} catch (Exception $e) {
    error_log("Transfer API error: " . $e->getMessage());
    Response::serverError('An error occurred while processing your transfer');
}
