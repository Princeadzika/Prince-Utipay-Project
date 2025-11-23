<?php
// Simple email sending endpoint (placeholder). In production replace mail() with PHPMailer or transactional API.
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

function respond($arr){ echo json_encode($arr); exit; }

require_once __DIR__ . '/../models/Setting.php';
$setting = new Setting();

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data){ respond(['ok'=>false,'error'=>'Invalid JSON']); }

// Use configured notification email if 'to' not provided
$to = filter_var($data['to'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$to) {
    $fallbackTo = $setting->get('notif_email');
    $to = $fallbackTo ? filter_var($fallbackTo, FILTER_VALIDATE_EMAIL) : null;
}

$subject = trim($data['subject'] ?? '');
$html = $data['html'] ?? '';
$text = $data['text'] ?? strip_tags($html);
if(!$to || !$subject){ respond(['ok'=>false,'error'=>'Missing to/subject']); }

// Basic header formation with settings
$fromName = $setting->get('email_from_name') ?? 'UtiPay';
$fromAddr = $setting->get('email_from_address');
if(!$fromAddr){
    $host = $_SERVER['HTTP_HOST'] ?? 'utipay.local';
    // sanitize host
    $host = preg_replace('/[^a-z0-9\.-]/i','', $host) ?: 'utipay.local';
    $fromAddr = 'no-reply@' . $host;
}

$headers = "MIME-Version: 1.0\r\n".
           "Content-Type: text/html; charset=UTF-8\r\n".
           'From: ' . sprintf('%s <%s>', $fromName, $fromAddr) . "\r\n";

$sent = @mail($to, $subject, $html ?: nl2br(htmlentities($text)), $headers);
respond(['ok'=>$sent,'error'=>$sent?null:'mail_send_failed','to'=>$to,'from'=>['name'=>$fromName,'address'=>$fromAddr]]);
