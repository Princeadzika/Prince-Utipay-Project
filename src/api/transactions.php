<?php
/**
 * Transactions API Endpoint
 * Retrieve transaction history and details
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
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Prevent caching to ensure latest transaction updates are shown
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::error('Method not allowed', null, 405);
}

// Check authentication
Auth::require();

$userId = Auth::id();
$action = $_GET['action'] ?? 'list';

try {
    $transactionModel = new Transaction();
    
    switch ($action) {
        case 'list':
            // Get transaction list
            $page = (int)($_GET['page'] ?? 1);
            $perPage = (int)($_GET['per_page'] ?? 20);
            $offset = ($page - 1) * $perPage;
            
            $filters = [
                'type' => $_GET['type'] ?? null,
                'status' => $_GET['status'] ?? null,
                'date_from' => $_GET['date_from'] ?? null,
                'date_to' => $_GET['date_to'] ?? null
            ];
            
            $transactions = $transactionModel->getUserTransactions($userId, $perPage, $offset, $filters);
            $total = $transactionModel->count($userId);
            
            Response::paginated($transactions, $total, $page, $perPage);
            break;
            
        case 'details':
            // Get single transaction details
            $transactionId = $_GET['id'] ?? null;
            
            if (!$transactionId) {
                Response::validationError(['id' => 'Transaction ID is required']);
            }
            
            $transaction = $transactionModel->findById($transactionId);
            
            if (!$transaction || $transaction['user_id'] != $userId) {
                Response::notFound('Transaction not found');
            }
            
            Response::success('Transaction retrieved', $transaction);
            break;
            
        case 'stats':
            // Get transaction statistics
            $stats = $transactionModel->getUserStats($userId);
            Response::success('Statistics retrieved', $stats);
            break;
            
        default:
            Response::validationError(['action' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Transactions API error: " . $e->getMessage());
    Response::serverError('An error occurred while retrieving transactions');
}
