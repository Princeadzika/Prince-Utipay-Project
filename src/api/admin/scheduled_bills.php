<?php
/**
 * Admin Scheduled Bills API Endpoint
 * Admin-only access to scheduled bills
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

// Prevent caching for admin scheduled bills endpoints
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

require_once __DIR__ . '/../../models/ScheduledBill.php';
require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';

if ($method === 'POST') {
    try {
        $payload = json_decode(file_get_contents('php://input'), true) ?? [];
        $id = isset($payload['id']) ? (int)$payload['id'] : null;
        if (!$id) { Response::validationError(['id' => 'Required']); }
        $scheduled = new ScheduledBill();
        // Admin cancel
        if (($payload['op'] ?? '') === 'cancel') {
            // Admin cancel does not need user_id; reuse cancel with dummy 0 then override query
            // Simpler approach: run a direct update scoped by id
            $db = Database::getInstance();
            $sql = "UPDATE scheduled_bills SET status='cancelled', cancelled_at=NOW(), updated_at=NOW() WHERE id = ? AND status <> 'cancelled'";
            $res = $db->execute($sql, [$id]);
            if ($res->rowCount() < 1) { Response::error('Already cancelled or not found'); }
            Response::success('Schedule cancelled', ['id'=>$id]);
        }
        // Admin status update (scheduled|processing|completed|failed)
        $status = $payload['status'] ?? null;
        $valid = ['scheduled','processing','completed','failed','cancelled'];
        if (!$status || !in_array($status, $valid, true)) {
            Response::validationError(['status' => 'Invalid status value']);
        }
        $db = Database::getInstance();
        $sql = "UPDATE scheduled_bills SET status = ?, updated_at = NOW() WHERE id = ?";
        $db->execute($sql, [$status, $id]);
        Response::success('Status updated', ['id'=>$id, 'status'=>$status]);
    } catch (Exception $e) {
        error_log('Admin schedules update error: '.$e->getMessage());
        Response::serverError('Error updating schedule');
    }
    exit;
}

if ($method !== 'GET') {
    Response::error('Method not allowed', null, 405);
}

try {
    switch ($action) {
        case 'list':
            // Filters and pagination
            $page = (int)($_GET['page'] ?? 1);
            $perPage = (int)($_GET['per_page'] ?? 100);
            $offset = ($page - 1) * $perPage;
            $filters = [];
            if (!empty($_GET['status'])) { $filters['status'] = strtolower(trim($_GET['status'])); }
            if (!empty($_GET['recurrence'])) { $filters['recurrence'] = strtolower(trim($_GET['recurrence'])); }

            $db = Database::getInstance();
            $where = 'WHERE 1=1';
            $params = [];
            if (!empty($filters['status'])) { $where .= ' AND sb.status = ?'; $params[] = $filters['status']; }
            if (!empty($filters['recurrence'])) { $where .= ' AND sb.recurrence = ?'; $params[] = $filters['recurrence']; }

                // Note: Binding LIMIT/OFFSET can fail when emulate prepares is off.
                // Sanitize and interpolate integers directly to avoid driver issues.
                $limit = max(1, (int)$perPage);
                $off = max(0, (int)$offset);
                $sql = "SELECT sb.*, u.email AS user_email, u.full_name AS user_name
                    FROM scheduled_bills sb
                    LEFT JOIN users u ON sb.user_id = u.id
                    $where
                    ORDER BY sb.next_run_at ASC
                    LIMIT $limit OFFSET $off";
                $rows = $db->fetchAll($sql, $params);
            // Normalize fields for frontend (ISO dates, numeric types)
            foreach ($rows as &$row) {
                if (isset($row['amount'])) { $row['amount'] = (float)$row['amount']; }
                $dateFields = ['scheduled_at','next_run_at','last_run_at','cancelled_at','created_at','updated_at'];
                foreach ($dateFields as $df) {
                    if (!empty($row[$df])) {
                        $dt = new DateTime($row[$df]);
                        $row[$df] = $dt->format(DateTime::ATOM);
                    }
                }
            }

            $countSql = "SELECT COUNT(*) as cnt FROM scheduled_bills sb $where";
            $countRow = $db->fetchOne($countSql, $params);
            $total = (int)($countRow['cnt'] ?? 0);

            Response::paginated($rows, $total, $page, $perPage);
            break;

        case 'details':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id <= 0) { Response::validationError(['id'=>'Schedule ID required']); }
            $db = Database::getInstance();
            $sql = "SELECT sb.*, u.email AS user_email, u.full_name AS user_name
                    FROM scheduled_bills sb
                    LEFT JOIN users u ON sb.user_id = u.id
                    WHERE sb.id = ? LIMIT 1";
            $row = $db->fetchOne($sql, [$id]);
            if (!$row) { Response::notFound('Schedule not found'); }
            if (isset($row['amount'])) { $row['amount'] = (float)$row['amount']; }
            $dateFields = ['scheduled_at','next_run_at','last_run_at','cancelled_at','created_at','updated_at'];
            foreach ($dateFields as $df) {
                if (!empty($row[$df])) {
                    $dt = new DateTime($row[$df]);
                    $row[$df] = $dt->format(DateTime::ATOM);
                }
            }
            Response::success('Schedule retrieved', $row);
            break;

        default:
            Response::validationError(['action' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log('Admin schedules API error: '.$e->getMessage());
    Response::serverError('An error occurred while retrieving schedules');
}
