<?php
/**
 * Linked Sources API Endpoint
 * Manage payment sources (bank accounts, mobile money, cards)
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
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Prevent caching for GET responses to reflect latest sources
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../models/LinkedSource.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Validator.php';

// Check authentication
Auth::require();

$userId = Auth::id();
$method = $_SERVER['REQUEST_METHOD'];

try {
    $sourceModel = new LinkedSource();
    
    switch ($method) {
        case 'GET':
            // Get user's linked sources
            $type = $_GET['type'] ?? null;
            $sources = $sourceModel->getUserSources($userId, $type);
            Response::success('Sources retrieved', $sources);
            break;
            
        case 'POST':
            // Add new source
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);
            
            if (!$data) {
                Response::validationError(['request' => 'Invalid JSON data']);
            }
            
            // Verify CSRF token
            if (isset($data['csrf_token']) && !Auth::verifyCsrfToken($data['csrf_token'])) {
                Response::forbidden('Invalid CSRF token');
            }
            
            // Validate source type
            $sourceType = Validator::paymentMethod($data['source_type'] ?? '');
            if (!$sourceType) {
                Response::validationError(['source_type' => 'Invalid source type']);
            }
            
            // Add user_id
            $data['user_id'] = $userId;
            
            // Create source
            $sourceId = $sourceModel->create($data);
            
            if ($sourceId) {
                Response::created('Payment source added successfully', ['id' => $sourceId]);
            } else {
                Response::error('Failed to add payment source');
            }
            break;
            
        case 'PUT':
            // Update source
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);
            
            if (!$data || !isset($data['id'])) {
                Response::validationError(['id' => 'Source ID is required']);
            }
            
            $sourceId = $data['id'];
            unset($data['id']);
            
            $updated = $sourceModel->update($sourceId, $userId, $data);
            
            if ($updated) {
                Response::success('Payment source updated successfully');
            } else {
                Response::error('Failed to update payment source');
            }
            break;
            
        case 'DELETE':
            // Delete (deactivate) source
            $rawInput = file_get_contents('php://input');
            $data = json_decode($rawInput, true);
            
            if (!$data || !isset($data['id'])) {
                Response::validationError(['id' => 'Source ID is required']);
            }
            
            $deleted = $sourceModel->delete($data['id'], $userId);
            
            if ($deleted) {
                Response::success('Payment source removed successfully');
            } else {
                Response::error('Failed to remove payment source');
            }
            break;
            
        default:
            Response::error('Method not allowed', null, 405);
    }
    
} catch (Exception $e) {
    error_log("Linked sources API error: " . $e->getMessage());
    Response::serverError('An error occurred while managing payment sources');
}
