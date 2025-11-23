<?php
/**
 * Profile API Endpoint
 * GET: returns authenticated user basic profile
 * POST: updates allowed profile fields (full_name, phone, country)
 * PUT: change password (current_password, new_password)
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
header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Prevent caching so profile data is always current
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../models/User.php';

Auth::require();
$userId = Auth::id();
$userModel = new User();

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $user = $userModel->findById($userId);
        if(!$user) { Response::notFound('User not found'); }
        unset($user['password_hash']);
        Response::success('Profile retrieved', $user);
    }
    elseif ($method === 'POST') {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if(!$data) { Response::validationError(['request'=>'Invalid JSON']); }
        if(isset($data['csrf_token']) && !Auth::verifyCsrfToken($data['csrf_token'])){ Response::forbidden('Invalid CSRF token'); }
        $updates = [];
        if(isset($data['full_name'])) { $updates['full_name'] = Validator::sanitizeString($data['full_name']); }
        if(isset($data['phone'])) { $updates['phone'] = Validator::phone($data['phone']) ?: null; }
        if(isset($data['country'])) { $updates['country'] = Validator::country($data['country']) ?: null; }
        if(empty($updates)) { Response::validationError(['fields'=>'No updatable fields provided']); }
        $ok = $userModel->update($userId, $updates);
        if($ok){ Response::success('Profile updated', $updates); } else { Response::error('Failed to update profile'); }
    }
    elseif ($method === 'PUT') {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if(!$data) { Response::validationError(['request'=>'Invalid JSON']); }
        if(!isset($data['current_password']) || !isset($data['new_password'])) { Response::validationError(['password'=>'Missing fields']); }
        $user = $userModel->findById($userId);
        if(!$user) { Response::notFound('User not found'); }
        if(!password_verify($data['current_password'], $user['password_hash'])) { Response::validationError(['current_password'=>'Incorrect current password']); }
        $new = $data['new_password'];
        if(strlen($new) < 8){ Response::validationError(['new_password'=>'Password too short']); }
        $hash = password_hash($new, PASSWORD_BCRYPT, ['cost'=>12]);
        $sql = "UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?";
        Database::getInstance()->execute($sql, [$hash, $userId]);
        Response::success('Password updated');
    }
    else {
        Response::error('Method not allowed', null, 405);
    }
} catch(Exception $e){
    error_log('Profile endpoint error: '.$e->getMessage());
    Response::serverError('Profile operation failed');
}
