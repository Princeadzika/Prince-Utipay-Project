<?php
/**
 * Currency Converter Helper
 * Handles currency exchange rate calculations
 */

class CurrencyConverter {
    
    // Base exchange rates (relative to USD)
    // In production, fetch from external API like exchangerate-api.com or fixer.io
    private static $rates = [
        'USD' => 1.00,
        'GHS' => 12.50,      // Ghana Cedi
        'NGN' => 750.00,     // Nigerian Naira
        'KES' => 130.00,     // Kenyan Shilling
        'UGX' => 3700.00,    // Ugandan Shilling
        'ZAR' => 18.50,      // South African Rand
        'GBP' => 0.79,       // British Pound
        'EUR' => 0.92,       // Euro
        'BTC' => 0.000023,   // Bitcoin
        'ETH' => 0.00041,    // Ethereum
        'USDT' => 1.00       // Tether
    ];
    
    /**
     * Convert amount from one currency to another
     */
    public static function convert($amount, $fromCurrency, $toCurrency) {
        if ($fromCurrency === $toCurrency) {
            return round($amount, 2);
        }
        
        $fromCurrency = strtoupper($fromCurrency);
        $toCurrency = strtoupper($toCurrency);
        
        if (!isset(self::$rates[$fromCurrency]) || !isset(self::$rates[$toCurrency])) {
            return false;
        }
        
        // Convert to USD first, then to target currency
        $amountInUSD = $amount / self::$rates[$fromCurrency];
        $convertedAmount = $amountInUSD * self::$rates[$toCurrency];
        
        return round($convertedAmount, 2);
    }
    
    /**
     * Get exchange rate between two currencies
     */
    public static function getRate($fromCurrency, $toCurrency) {
        if ($fromCurrency === $toCurrency) {
            return 1.00;
        }
        
        $fromCurrency = strtoupper($fromCurrency);
        $toCurrency = strtoupper($toCurrency);
        
        if (!isset(self::$rates[$fromCurrency]) || !isset(self::$rates[$toCurrency])) {
            return false;
        }
        
        $rate = self::$rates[$toCurrency] / self::$rates[$fromCurrency];
        return round($rate, 6);
    }
    
    /**
     * Get all supported currencies
     */
    public static function getSupportedCurrencies() {
        return array_keys(self::$rates);
    }
    
    /**
     * Check if currency is supported
     */
    public static function isSupported($currency) {
        return isset(self::$rates[strtoupper($currency)]);
    }
    
    /**
     * Format currency amount with symbol
     */
    public static function format($amount, $currency) {
        $symbols = [
            'USD' => '$',
            'GHS' => 'GH₵',
            'NGN' => '₦',
            'KES' => 'KSh',
            'UGX' => 'USh',
            'ZAR' => 'R',
            'GBP' => '£',
            'EUR' => '€',
            'BTC' => '₿',
            'ETH' => 'Ξ',
            'USDT' => 'USDT'
        ];
        
        $currency = strtoupper($currency);
        $symbol = $symbols[$currency] ?? $currency;
        $formatted = number_format($amount, 2, '.', ',');
        
        return "{$symbol} {$formatted}";
    }
    
    /**
     * Get currency symbol
     */
    public static function getSymbol($currency) {
        $symbols = [
            'USD' => '$',
            'GHS' => 'GH₵',
            'NGN' => '₦',
            'KES' => 'KSh',
            'UGX' => 'USh',
            'ZAR' => 'R',
            'GBP' => '£',
            'EUR' => '€',
            'BTC' => '₿',
            'ETH' => 'Ξ',
            'USDT' => 'USDT'
        ];
        
        return $symbols[strtoupper($currency)] ?? $currency;
    }
    
    /**
     * Get currency name
     */
    public static function getName($currency) {
        $names = [
            'USD' => 'US Dollar',
            'GHS' => 'Ghana Cedi',
            'NGN' => 'Nigerian Naira',
            'KES' => 'Kenyan Shilling',
            'UGX' => 'Ugandan Shilling',
            'ZAR' => 'South African Rand',
            'GBP' => 'British Pound',
            'EUR' => 'Euro',
            'BTC' => 'Bitcoin',
            'ETH' => 'Ethereum',
            'USDT' => 'Tether'
        ];
        
        return $names[strtoupper($currency)] ?? $currency;
    }
    
    /**
     * Update exchange rates (for production use with external API)
     */
    public static function updateRates($apiKey = null) {
        // In production, fetch from external API
        // Example: https://api.exchangerate-api.com/v4/latest/USD
        
        if (!$apiKey) {
            return false;
        }
        
        try {
            $url = "https://api.exchangerate-api.com/v4/latest/USD";
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data && isset($data['rates'])) {
                self::$rates = array_merge(self::$rates, $data['rates']);
                return true;
            }
        } catch (Exception $e) {
            error_log("Currency rate update error: " . $e->getMessage());
        }
        
        return false;
    }
}
