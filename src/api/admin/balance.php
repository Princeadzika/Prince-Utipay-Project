<?php
/**
 * Admin Balance API Endpoint
 * Returns aggregated net balance for a specified user (admin-only)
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

// Prevent caching for admin balance endpoint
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

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    Response::error('Method not allowed', null, 405);
}

$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
if ($userId <= 0) {
    Response::validationError(['user_id' => 'User ID is required']);
}

try {
    $db = Database::getInstance();

    // Count verified, active linked sources for this user
    $cntSql = "SELECT COUNT(*) AS cnt FROM linked_sources WHERE user_id = ? AND is_active = 1 AND is_verified = 1";
    $cntRow = $db->fetchOne($cntSql, [$userId]);
    $linkedCount = (int)($cntRow['cnt'] ?? 0);

    $byCurrency = [];
    if ($linkedCount > 0) {
        // Net amounts: add deposits/refunds; subtract payments/transfers/withdrawals
        $sql = "SELECT currency,
                       SUM(CASE WHEN status = 'completed'
                                THEN CASE WHEN transaction_type IN ('payment','transfer','withdrawal')
                                          THEN -total_amount ELSE total_amount END
                                ELSE 0 END) AS available,
                       SUM(CASE WHEN status = 'pending'
                                THEN CASE WHEN transaction_type IN ('payment','transfer','withdrawal')
                                          THEN -total_amount ELSE total_amount END
                                ELSE 0 END) AS pending
                FROM transactions
                WHERE user_id = ?
                GROUP BY currency";
        $rows = $db->fetchAll($sql, [$userId]);
        foreach ($rows as $r) {
            $c = $r['currency'] ?: 'GHS';
            $avail = (float)($r['available'] ?? 0);
            $pend  = (float)($r['pending'] ?? 0);
            $byCurrency[$c] = [
                'available' => $avail,
                'pending'   => $pend,
                'total'     => $avail + $pend
            ];
        }
    }

    $prefer = isset($byCurrency['GHS']) ? 'GHS' : ((count($byCurrency) > 0) ? array_keys($byCurrency)[0] : 'GHS');
    $selected = $byCurrency[$prefer] ?? ['available' => 0.0, 'pending' => 0.0, 'total' => 0.0];

    $payload = [
        'currency'      => $prefer,
        'available'     => (float)$selected['available'],
        'pending'       => (float)$selected['pending'],
        'total'         => (float)$selected['total'],
        'by_currency'   => $byCurrency,
        'linked_count'  => $linkedCount
    ];

    Response::success('User balance retrieved', $payload);
} catch (Exception $e) {
    error_log('Admin Balance API error: ' . $e->getMessage());
    Response::serverError('An error occurred while retrieving user balance');
}
