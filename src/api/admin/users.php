<?php
/**
 * Admin Users API Endpoint
 * Admin-only access to user list and counts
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

// Prevent caching for admin data
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

session_start();

// Require admin auth
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Admin access required.']);
    exit;
}

require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../helpers/Response.php';

// Allow GET for list/count and POST for destructive actions
$action = $_GET['action'] ?? ($_POST['action'] ?? 'list');

try {
    $userModel = new User();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Delete user
        if ($action === 'delete') {
            $payload = json_decode(file_get_contents('php://input'), true) ?? [];
            $id = isset($payload['id']) ? (int)$payload['id'] : 0;
            if ($id <= 0) { Response::validationError(['id' => 'User ID is required']); }
            $ok = $userModel->delete($id);
            if (!$ok) { Response::serverError('Failed to delete user'); }
            Response::success('User deleted', ['id' => $id]);
        } else {
            Response::validationError(['action' => 'Invalid action']);
        }
        exit;
    }

    // GET actions
    switch ($action) {
        case 'list':
            $page = (int)($_GET['page'] ?? 1);
            $perPage = (int)($_GET['per_page'] ?? 50);
            $offset = ($page - 1) * $perPage;
            $search = trim($_GET['search'] ?? '');

            $users = $userModel->getAll($perPage, $offset);
            // Optional client-side search filter
            if ($search !== '') {
                $s = mb_strtolower($search);
                $users = array_values(array_filter($users, function($u) use ($s) {
                    return (strpos(mb_strtolower($u['email'] ?? ''), $s) !== false) ||
                           (strpos(mb_strtolower($u['full_name'] ?? ''), $s) !== false);
                }));
            }
            $total = $userModel->count();

            Response::paginated($users, $total, $page, $perPage);
            break;

        case 'count':
            $count = $userModel->count();
            Response::success('User count', ['count' => $count]);
            break;

        default:
            Response::validationError(['action' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log('Admin Users API error: ' . $e->getMessage());
    Response::serverError('An error occurred while retrieving users');
}
