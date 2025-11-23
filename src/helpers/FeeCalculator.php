<?php
/**
 * Fee Calculator Helper
 * Calculates fees for different transaction types
 */

class FeeCalculator {
    
    // Fee rates
    const BANK_FEE_RATE = 0.015;      // 1.5%
    const MOMO_FEE_RATE = 0.0175;     // 1.75%
    const CARD_FEE_RATE = 0.029;      // 2.9%
    const CRYPTO_FEE_RATE = 0.01;     // 1%
    const EXCHANGE_FEE_RATE = 0.01;   // 1% for currency conversion
    
    // Minimum and maximum fees
    const MIN_BANK_FEE = 0.50;
    const MIN_MOMO_FEE = 0.25;
    const MIN_CARD_FEE = 0.30;
    const MIN_CRYPTO_FEE = 1.00;
    
    const MAX_BANK_FEE = 25.00;
    const MAX_MOMO_FEE = 15.00;
    const MAX_CARD_FEE = 50.00;
    
    /**
     * Calculate bank transfer fee
     */
    public static function bankFee($amount, $currency = 'USD') {
        $fee = $amount * self::BANK_FEE_RATE;
        $fee = max($fee, self::MIN_BANK_FEE);
        $fee = min($fee, self::MAX_BANK_FEE);
        return round($fee, 2);
    }
    
    /**
     * Calculate mobile money fee
     */
    public static function momoFee($amount, $currency = 'USD') {
        $fee = $amount * self::MOMO_FEE_RATE;
        $fee = max($fee, self::MIN_MOMO_FEE);
        $fee = min($fee, self::MAX_MOMO_FEE);
        return round($fee, 2);
    }
    
    /**
     * Calculate card payment fee
     */
    public static function cardFee($amount, $currency = 'USD') {
        $fee = $amount * self::CARD_FEE_RATE;
        $fee = max($fee, self::MIN_CARD_FEE);
        $fee = min($fee, self::MAX_CARD_FEE);
        return round($fee, 2);
    }
    
    /**
     * Calculate crypto transaction fee
     */
    public static function cryptoFee($amount, $network = null) {
        // Network-specific fees
        $networkFees = [
            'Bitcoin' => 2.50,
            'Ethereum' => 5.00,
            'USDT' => 1.00,
            'BNB' => 0.50
        ];
        
        if ($network && isset($networkFees[$network])) {
            return $networkFees[$network];
        }
        
        $fee = $amount * self::CRYPTO_FEE_RATE;
        $fee = max($fee, self::MIN_CRYPTO_FEE);
        return round($fee, 2);
    }
    
    /**
     * Calculate exchange/conversion fee
     */
    public static function exchangeFee($amount, $fromCurrency, $toCurrency) {
        if ($fromCurrency === $toCurrency) {
            return 0;
        }
        
        $fee = $amount * self::EXCHANGE_FEE_RATE;
        return round($fee, 2);
    }
    
    /**
     * Calculate total fees for a transaction
     */
    public static function calculateTotal($amount, $paymentMethod, $fromCurrency = 'USD', $toCurrency = 'USD', $network = null) {
        $processingFee = 0;
        
        switch (strtolower($paymentMethod)) {
            case 'bank':
                $processingFee = self::bankFee($amount, $fromCurrency);
                break;
            case 'momo':
            case 'mobile_money':
                $processingFee = self::momoFee($amount, $fromCurrency);
                break;
            case 'card':
                $processingFee = self::cardFee($amount, $fromCurrency);
                break;
            case 'crypto':
                $processingFee = self::cryptoFee($amount, $network);
                break;
            default:
                $processingFee = 0;
        }
        
        $exchangeFee = self::exchangeFee($amount, $fromCurrency, $toCurrency);
        $totalAmount = $amount + $processingFee + $exchangeFee;
        
        return [
            'amount' => round($amount, 2),
            'processing_fee' => round($processingFee, 2),
            'exchange_fee' => round($exchangeFee, 2),
            'total' => round($totalAmount, 2)
        ];
    }
    
    /**
     * Calculate utility payment fee (flat fee)
     */
    public static function utilityFee($amount, $utilityType = null) {
        // Flat fees for utility payments
        $fees = [
            'electricity' => 0.50,
            'water' => 0.25,
            'internet' => 0.30,
            'tv' => 0.30,
            'phone' => 0.20,
            'gas' => 0.40
        ];
        
        if ($utilityType && isset($fees[strtolower($utilityType)])) {
            return $fees[strtolower($utilityType)];
        }
        
        return 0.50; // Default utility fee
    }
}
