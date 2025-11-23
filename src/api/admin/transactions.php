<?php
/**
 * Admin Transactions API Endpoint
 * Admin-only access to all transactions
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
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Prevent caching for admin transactions endpoints
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_start();

// Check admin authentication
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized. Admin access required.'
    ]);
    exit;
}

require_once __DIR__ . '/../../models/Transaction.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Response.php';

// Allow GET and POST (for status updates)
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

if ($method === 'POST' && $action === 'update_status') {
    try {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $id = $payload['id'] ?? null;
        $status = $payload['status'] ?? null;
        if(!$id || !$status) {
            Response::validationError(['id'=>'Required','status'=>'Required']);
        }
        $valid = ['pending','completed','failed'];
        if(!in_array($status, $valid, true)) {
            Response::validationError(['status'=>'Invalid status value']);
        }
        $transactionModel = new Transaction();
        $ok = $transactionModel->updateStatus($id, $status);
        if(!$ok) {
            Response::serverError('Failed to update status');
        }
        Response::success('Status updated', ['id'=>$id,'status'=>$status]);
    } catch(Exception $e) {
        error_log('Admin status update error: '.$e->getMessage());
        Response::serverError('Error updating status');
    }
    exit;
}

if ($method !== 'GET') {
    Response::error('Method not allowed', null, 405);
}

try {
    $transactionModel = new Transaction();
    
    switch ($action) {
        case 'list':
            // Get all transactions (admin view)
            $page = (int)($_GET['page'] ?? 1);
            $perPage = (int)($_GET['per_page'] ?? 100);
            $offset = ($page - 1) * $perPage;
            
            $filters = [
                'type' => $_GET['type'] ?? null,
                'status' => $_GET['status'] ?? null
            ];
            
            $transactions = $transactionModel->getAll($perPage, $offset, $filters);
            $total = $transactionModel->count();
            
            Response::paginated($transactions, $total, $page, $perPage);
            break;
            
        case 'stats':
            // Get overall platform statistics
            $sql = "SELECT 
                        COUNT(*) as total_transactions,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
                        SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END) as total_volume,
                        SUM(CASE WHEN status = 'completed' AND transaction_type = 'deposit' THEN total_amount ELSE 0 END) as total_deposits,
                        SUM(CASE WHEN status = 'completed' AND transaction_type = 'payment' THEN total_amount ELSE 0 END) as total_payments,
                        SUM(CASE WHEN status = 'completed' AND transaction_type = 'transfer' THEN total_amount ELSE 0 END) as total_transfers
                    FROM transactions";
            
            $db = Database::getInstance();
            $stats = $db->fetchOne($sql);
            
            Response::success('Statistics retrieved', $stats);
            break;
            
        default:
            Response::validationError(['action' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Admin Transactions API error: " . $e->getMessage());
    Response::serverError('An error occurred while retrieving transactions');
}
