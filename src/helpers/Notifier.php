<?php
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Setting.php';
require_once __DIR__ . '/SMS.php';

class Notifier {
    /**
     * Send notifications (email/SMS) to user about a transaction status
     * @param int $transactionId
     * @param array $opts ['email'=>bool, 'sms'=>bool]
     */
    public static function notifyTransactionStatus($transactionId, $opts = []){
        $sendEmail = array_key_exists('email',$opts) ? (bool)$opts['email'] : true;
        $sendSms   = array_key_exists('sms',$opts)   ? (bool)$opts['sms']   : true;

        $txModel = new Transaction();
        $tx = $txModel->findById($transactionId);
        if(!$tx){ return; }

        $userModel = new User();
        $user = $userModel->findById($tx['user_id']);
        if(!$user){ return; }

        $setting = new Setting();
        $status = strtolower($tx['status'] ?? 'pending');
        $type   = strtolower($tx['transaction_type'] ?? 'transaction');
        $amount = number_format((float)($tx['total_amount'] ?? $tx['amount'] ?? 0), 2);
        $currency = $tx['currency'] ?? 'GHS';
        $ref = $tx['reference_id'] ?? '';

        $niceType = ucfirst($type);
        $niceStatus = ucfirst($status);
        $subject = "{$niceType} {$niceStatus}: {$currency} {$amount} (Ref {$ref})";

        $greetName = $user['full_name'] ?: ($user['email'] ?: 'Customer');
        $html = '<div style="font-family:Inter,Segoe UI,Arial,sans-serif;color:#111;">'
              . "<h2 style='margin:0 0 10px'>{$niceType} {$niceStatus}</h2>"
              . "<p style='margin:0 0 16px'>Hi {$greetName},</p>"
              . "<p style='margin:0 0 12px'>Your {$niceType} of <strong>{$currency} {$amount}</strong> is <strong>{$niceStatus}</strong>.</p>"
              . ( $ref ? ("<p style='margin:0 0 8px'>Reference: <strong>{$ref}</strong></p>") : '' )
              . ( $tx['description'] ? ("<p style='margin:0 0 8px'>Details: ".htmlentities($tx['description'])."</p>") : '' )
              . "<p style='margin:18px 0 0;color:#666'>Thank you for using UtiPay.</p>"
              . '</div>';

        // Email
        if($sendEmail){
            $emailEnabled = $setting->get('email_notifications_enabled');
            if($emailEnabled === null){ $emailEnabled = '1'; } // default on
            if($emailEnabled === '1'){
                self::sendEmail($user['email'], $subject, $html);
            }
        }

        // SMS
        if($sendSms){
            $smsEnabled = $setting->get('sms_notifications_enabled');
            if($smsEnabled === '1' && !empty($user['phone'])){
                $msg = SMS::formatTransactionMessage($tx, $user['full_name'] ?? '');
                $sms = new SMS();
                $sms->send($user['phone'], $msg);
            }
        }
    }

    private static function sendEmail($to, $subject, $html){
        if(!$to){ return; }
        $setting = new Setting();
        $fromName = $setting->get('email_from_name') ?? 'UtiPay';
        $fromAddr = $setting->get('email_from_address');
        if(!$fromAddr){
            $host = $_SERVER['HTTP_HOST'] ?? 'utipay.local';
            $host = preg_replace('/[^a-z0-9\.-]/i','', $host) ?: 'utipay.local';
            $fromAddr = 'no-reply@' . $host;
        }
        $headers = "MIME-Version: 1.0\r\n".
                   "Content-Type: text/html; charset=UTF-8\r\n".
                   'From: ' . sprintf('%s <%s>', $fromName, $fromAddr) . "\r\n";
        @mail($to, $subject, $html, $headers);
    }
}
