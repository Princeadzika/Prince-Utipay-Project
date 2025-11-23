<?php
/**
 * Validation Helper
 * Input validation and sanitization functions
 */

class Validator {
    
    /**
     * Validate email address
     */
    public static function email($email) {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
    }
    
    /**
     * Validate phone number
     */
    public static function phone($phone) {
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        return (strlen($phone) >= 10 && strlen($phone) <= 15) ? $phone : false;
    }
    
    /**
     * Validate amount (currency)
     */
    public static function amount($amount) {
        $amount = filter_var($amount, FILTER_VALIDATE_FLOAT);
        return ($amount !== false && $amount > 0) ? round($amount, 2) : false;
    }
    
    /**
     * Validate currency code
     */
    public static function currency($code) {
        $valid_currencies = ['USD', 'GHS', 'NGN', 'KES', 'UGX', 'ZAR', 'GBP', 'EUR', 'BTC', 'ETH', 'USDT'];
        $code = strtoupper(trim($code));
        return in_array($code, $valid_currencies) ? $code : false;
    }
    
    /**
     * Validate required field
     */
    public static function required($value, $field_name = 'Field') {
        if (empty($value) && $value !== '0') {
            return ['valid' => false, 'error' => "{$field_name} is required"];
        }
        return ['valid' => true, 'value' => $value];
    }
    
    /**
     * Sanitize string
     */
    public static function sanitizeString($string) {
        return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate account number
     */
    public static function accountNumber($account) {
        $account = preg_replace('/[^0-9A-Za-z]/', '', $account);
        return (strlen($account) >= 8 && strlen($account) <= 34) ? $account : false;
    }
    
    /**
     * Validate card number (basic Luhn check)
     */
    public static function cardNumber($number) {
        $number = preg_replace('/\D/', '', $number);
        
        if (strlen($number) < 13 || strlen($number) > 19) {
            return false;
        }
        
        // Luhn algorithm
        $sum = 0;
        $length = strlen($number);
        
        for ($i = $length - 1; $i >= 0; $i--) {
            $digit = (int)$number[$i];
            
            if (($length - $i) % 2 === 0) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            
            $sum += $digit;
        }
        
        return ($sum % 10 === 0) ? $number : false;
    }
    
    /**
     * Validate CVV
     */
    public static function cvv($cvv) {
        $cvv = preg_replace('/\D/', '', $cvv);
        return (strlen($cvv) === 3 || strlen($cvv) === 4) ? $cvv : false;
    }
    
    /**
     * Validate date (Y-m-d format)
     */
    public static function date($date) {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return ($d && $d->format('Y-m-d') === $date) ? $date : false;
    }
    
    /**
     * Validate crypto wallet address (basic)
     */
    public static function walletAddress($address, $type = null) {
        $address = trim($address);
        
        // Basic length check
        if (strlen($address) < 26 || strlen($address) > 62) {
            return false;
        }
        
        // Bitcoin (BTC)
        if ($type === 'BTC' && preg_match('/^[13][a-km-zA-HJ-NP-Z1-9]{25,34}$/', $address)) {
            return $address;
        }
        
        // Ethereum (ETH)
        if ($type === 'ETH' && preg_match('/^0x[a-fA-F0-9]{40}$/', $address)) {
            return $address;
        }
        
        // Generic validation for other types
        if (preg_match('/^[a-zA-Z0-9]{26,62}$/', $address)) {
            return $address;
        }
        
        return false;
    }
    
    /**
     * Validate country code (ISO 3166-1 alpha-2)
     */
    public static function countryCode($code) {
        $code = strtoupper(trim($code));
        $valid_codes = ['GH', 'NG', 'KE', 'UG', 'ZA', 'US', 'GB', 'DE', 'FR', 'CA'];
        return in_array($code, $valid_codes) ? $code : false;
    }
    
    /**
     * Validate transaction type
     */
    public static function transactionType($type) {
        $valid_types = ['payment', 'transfer', 'refund', 'withdrawal'];
        $type = strtolower(trim($type));
        return in_array($type, $valid_types) ? $type : false;
    }
    
    /**
     * Validate payment method
     */
    public static function paymentMethod($method) {
        $valid_methods = ['bank', 'momo', 'card', 'crypto', 'wallet'];
        $method = strtolower(trim($method));
        return in_array($method, $valid_methods) ? $method : false;
    }
}
