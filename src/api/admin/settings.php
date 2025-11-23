<?php
/**
 * Admin Settings API
 * Stores notification and email preferences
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
// Prevent caching of admin settings responses
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
session_start();
if(!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }
require_once __DIR__ . '/../../models/Setting.php';
require_once __DIR__ . '/../../helpers/Response.php';
$setting = new Setting();
$action = $_GET['action'] ?? 'get';
try {
    switch($action){
        case 'get':
            $keys = ['notif_email','notif_completed','notif_pending','notif_failed','sms_notifications_enabled'];
            $values = $setting->getMany($keys);
            // Normalize defaults
            $data = [
                'notif_email' => $values['notif_email'] ?? '',
                'notif_completed' => ($values['notif_completed'] ?? '1') === '1',
                'notif_pending' => ($values['notif_pending'] ?? '0') === '1',
                'notif_failed' => ($values['notif_failed'] ?? '1') === '1',
                'email_from_name' => $setting->get('email_from_name') ?? '',
                'email_from_address' => $setting->get('email_from_address') ?? '',
                'sms_notifications_enabled' => ($values['sms_notifications_enabled'] ?? '0') === '1'
            ];
            Response::success('Settings retrieved', $data);
            break;
        case 'save':
            if($_SERVER['REQUEST_METHOD'] !== 'POST'){ Response::error('Method not allowed', null, 405); }
            $payload = json_decode(file_get_contents('php://input'), true) ?? [];
            $email = trim($payload['email'] ?? '');
            $fromName = trim($payload['fromName'] ?? '');
            $fromAddr = trim($payload['fromAddress'] ?? '');
            $completed = !empty($payload['onCompleted']);
            $pending = !empty($payload['onPending']);
            $failed = !empty($payload['onFailed']);
            $smsEnabled = !empty($payload['smsEnabled']);
            if($email && !filter_var($email, FILTER_VALIDATE_EMAIL)){
                Response::validationError(['email'=>'Invalid email']);
            }
            if($fromAddr && !filter_var($fromAddr, FILTER_VALIDATE_EMAIL)){
                Response::validationError(['fromAddress'=>'Invalid from address']);
            }
            $setting->set('notif_email', $email);
            $setting->set('notif_completed', $completed ? '1':'0');
            $setting->set('notif_pending', $pending ? '1':'0');
            $setting->set('notif_failed', $failed ? '1':'0');
            $setting->set('sms_notifications_enabled', $smsEnabled ? '1':'0');
            if($fromName) { $setting->set('email_from_name', $fromName); }
            if($fromAddr) { $setting->set('email_from_address', $fromAddr); }
            Response::success('Settings saved', [
                'email'=>$email,
                'fromName'=>$fromName,
                'fromAddress'=>$fromAddr,
                'onCompleted'=>$completed,
                'onPending'=>$pending,
                'onFailed'=>$failed,
                'smsEnabled'=>$smsEnabled
            ]);
            break;
        default:
            Response::validationError(['action'=>'Invalid action']);
    }
} catch(Exception $e){
    error_log('Admin settings error: '.$e->getMessage());
    Response::serverError('Could not process settings');
}
