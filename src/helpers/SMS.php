<?php
/**
 * SMS Helper
 * Send SMS notifications via external provider
 */

class SMS {
    private $apiKey;
    private $senderId;
    private $provider; // 'hubtel', 'twilio', 'arkesel', etc.
    
    public function __construct() {
        // Load from environment or settings
        $this->apiKey = getenv('SMS_API_KEY') ?: '';
        $this->senderId = getenv('SMS_SENDER_ID') ?: 'UtiPay';
        $this->provider = getenv('SMS_PROVIDER') ?: 'hubtel';
    }
    
    /**
     * Send SMS
     * @param string $phone Phone number with country code (e.g., +233240000000)
     * @param string $message Message text (max 160 chars recommended)
     * @return array ['success' => bool, 'message' => string, 'data' => mixed]
     */
    public function send($phone, $message) {
        if (empty($phone) || empty($message)) {
            return ['success' => false, 'message' => 'Phone and message required'];
        }
        
        // Sanitize phone number
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        
        if (empty($this->apiKey)) {
            error_log("SMS: API key not configured. Would send to {$phone}: {$message}");
            // In development, log instead of failing
            return ['success' => true, 'message' => 'SMS logged (no API key)', 'data' => null];
        }
        
        switch ($this->provider) {
            case 'hubtel':
                return $this->sendViaHubtel($phone, $message);
            case 'twilio':
                return $this->sendViaTwilio($phone, $message);
            case 'arkesel':
                return $this->sendViaArkesel($phone, $message);
            default:
                return $this->sendViaHubtel($phone, $message);
        }
    }
    
    /**
     * Send SMS via Hubtel (Ghana)
     */
    private function sendViaHubtel($phone, $message) {
        $url = 'https://api.hubtel.com/v1/messages/send';
        
        $data = [
            'From' => $this->senderId,
            'To' => $phone,
            'Content' => $message
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . base64_encode($this->apiKey)
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'message' => 'SMS sent via Hubtel', 'data' => json_decode($response, true)];
        }
        
        error_log("Hubtel SMS error: {$response}");
        return ['success' => false, 'message' => 'Failed to send SMS', 'data' => $response];
    }
    
    /**
     * Send SMS via Twilio (International)
     */
    private function sendViaTwilio($phone, $message) {
        $accountSid = getenv('TWILIO_ACCOUNT_SID') ?: '';
        $authToken = getenv('TWILIO_AUTH_TOKEN') ?: '';
        $fromNumber = getenv('TWILIO_FROM_NUMBER') ?: '';
        
        if (empty($accountSid) || empty($authToken)) {
            return ['success' => false, 'message' => 'Twilio credentials not configured'];
        }
        
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$accountSid}/Messages.json";
        
        $data = [
            'From' => $fromNumber,
            'To' => $phone,
            'Body' => $message
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_USERPWD, "{$accountSid}:{$authToken}");
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'message' => 'SMS sent via Twilio', 'data' => json_decode($response, true)];
        }
        
        error_log("Twilio SMS error: {$response}");
        return ['success' => false, 'message' => 'Failed to send SMS', 'data' => $response];
    }
    
    /**
     * Send SMS via Arkesel (Ghana)
     */
    private function sendViaArkesel($phone, $message) {
        $url = 'https://sms.arkesel.com/api/v2/sms/send';
        
        $data = [
            'sender' => $this->senderId,
            'recipients' => [$phone],
            'message' => $message
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'api-key: ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return ['success' => true, 'message' => 'SMS sent via Arkesel', 'data' => json_decode($response, true)];
        }
        
        error_log("Arkesel SMS error: {$response}");
        return ['success' => false, 'message' => 'Failed to send SMS', 'data' => $response];
    }
    
    /**
     * Format transaction SMS message
     */
    public static function formatTransactionMessage($transaction, $userName = '') {
        $status = strtoupper($transaction['status'] ?? 'PENDING');
        $amount = number_format($transaction['total_amount'] ?? 0, 2);
        $currency = $transaction['currency'] ?? 'GHS';
        $type = ucfirst($transaction['transaction_type'] ?? 'transaction');
        $ref = $transaction['reference_id'] ?? '';
        
        $greeting = $userName ? "Hi {$userName}, " : "Hi, ";
        
        if ($status === 'COMPLETED') {
            return "{$greeting}Your {$type} of {$currency} {$amount} was successful. Ref: {$ref}. Thank you for using UtiPay!";
        } elseif ($status === 'FAILED') {
            return "{$greeting}Your {$type} of {$currency} {$amount} failed. Ref: {$ref}. Please contact support if you need help.";
        } else {
            return "{$greeting}Your {$type} of {$currency} {$amount} is {$status}. Ref: {$ref}. We'll notify you when complete.";
        }
    }
}
