<?php
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/UtilityPayment.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/FeeCalculator.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Notifier.php';
require_once __DIR__ . '/../models/LinkedSource.php';

/**
 * Payment Controller
 * Handles utility bill payments
 */
class PaymentController {
    
    private $transactionModel;
    private $utilityModel;
    
    public function __construct() {
        $this->transactionModel = new Transaction();
        $this->utilityModel = new UtilityPayment();
    }
    
    /**
     * Process utility payment
     */
    public function processUtilityPayment($data) {
        // Validate required fields
        $errors = [];
        
        if (!isset($data['utilities']) || empty($data['utilities'])) {
            $errors['utilities'] = 'Please select at least one utility';
        }
        
        $amount = Validator::amount($data['amount'] ?? 0);
        if (!$amount) {
            $errors['amount'] = 'Invalid amount';
        }
        
        $currency = Validator::currency($data['currency'] ?? 'USD');
        if (!$currency) {
            $errors['currency'] = 'Invalid currency';
        }
        
        $paymentMethod = Validator::paymentMethod($data['payment_method'] ?? '');
        if (!$paymentMethod) {
            $errors['payment_method'] = 'Invalid payment method';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        // Get authenticated user
        $userId = Auth::id();
        if (!$userId) {
            return ['success' => false, 'error' => 'User not authenticated'];
        }
        
        // Optional linked source
        $linkedSource = null;
        if (!empty($data['source_id'])) {
            $lsModel = new LinkedSource();
            $linkedSource = $lsModel->findById((int)$data['source_id'], $userId);
            if (!$linkedSource) {
                return ['success' => false, 'error' => 'Linked source not found'];
            }
            // Validate source matches the method when applicable
            $stype = strtolower($linkedSource['source_type'] ?? '');
            if ($paymentMethod === 'momo' && $stype !== 'momo') {
                return ['success' => false, 'error' => 'Selected source is not a Mobile Money account'];
            }
            if ($paymentMethod === 'bank' && $stype !== 'bank') {
                return ['success' => false, 'error' => 'Selected source is not a Bank account'];
            }
            if ($paymentMethod === 'card' && $stype !== 'card') {
                return ['success' => false, 'error' => 'Selected source is not a Card'];
            }
        }

        // Calculate fees
        $processingFee = 0;
        $utilities = $data['utilities'];
        
        foreach ($utilities as $utility) {
            $processingFee += FeeCalculator::utilityFee($amount, $utility);
        }
        
        // Add payment method fee
        $methodFee = $this->calculateMethodFee($amount, $paymentMethod, $currency);
        $totalFee = $processingFee + $methodFee;
        $totalAmount = $amount + $totalFee;
        
        // Create transaction
        $transactionData = [
            'user_id' => $userId,
            'transaction_type' => 'payment',
            'category' => 'utility',
            'amount' => $amount,
            'currency' => $currency,
            'fee' => $totalFee,
            'exchange_fee' => 0,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => $paymentMethod,
            'description' => 'Utility payment',
            'metadata' => [
                'utilities' => $utilities,
                'utility_count' => count($utilities)
            ]
        ];

        if ($linkedSource) {
            $transactionData['source_id'] = (int)$linkedSource['id'];
            $transactionData['metadata']['linked_source'] = [
                'id' => (int)$linkedSource['id'],
                'type' => $linkedSource['source_type'] ?? null,
                'network' => $linkedSource['momo_network'] ?? null,
                'masked' => isset($linkedSource['momo_phone']) ? substr($linkedSource['momo_phone'],0,3) . '••••' . substr($linkedSource['momo_phone'], -3) : null
            ];
        }
        
        try {
            $transactionId = $this->transactionModel->create($transactionData);
            
            if (!$transactionId) {
                return ['success' => false, 'error' => 'Failed to create transaction'];
            }
            
            // Create utility payment records
            foreach ($utilities as $utility) {
                $utilityData = [
                    'transaction_id' => $transactionId,
                    'user_id' => $userId,
                    'utility_type' => $utility,
                    'utility_name' => ucfirst($utility),
                    'amount' => $amount / count($utilities),
                    'currency' => $currency,
                    'status' => 'pending'
                ];
                
                $this->utilityModel->create($utilityData);
            }
            
            // Update transaction status to processing
            $this->transactionModel->updateStatus($transactionId, 'processing');
            
            // In production, process payment with payment gateway here
            // For now, mark as completed
            $this->transactionModel->updateStatus($transactionId, 'completed');
            
            // Update utility payment statuses
            $utilityPayment = $this->utilityModel->findByTransactionId($transactionId);
            if ($utilityPayment) {
                $this->utilityModel->updateStatus($utilityPayment['id'], 'paid');
            }

            // Notifications are sent inside Transaction::updateStatus
            
            return [
                'success' => true,
                'message' => 'Payment processed successfully',
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'fee' => $totalFee,
                'total' => $totalAmount
            ];
            
        } catch (Exception $e) {
            error_log("Payment processing error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Payment processing failed'];
        }
    }
    
    /**
     * Calculate method-specific fee
     */
    private function calculateMethodFee($amount, $method, $currency) {
        switch ($method) {
            case 'bank':
                return FeeCalculator::bankFee($amount, $currency);
            case 'momo':
                return FeeCalculator::momoFee($amount, $currency);
            case 'card':
                return FeeCalculator::cardFee($amount, $currency);
            case 'crypto':
                return FeeCalculator::cryptoFee($amount);
            default:
                return 0;
        }
    }
    
    /**
     * Get user payment history
     */
    public function getPaymentHistory($userId, $page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        $payments = $this->utilityModel->getUserPayments($userId, $perPage, $offset);
        $total = count($payments); // In production, get actual count
        
        return [
            'success' => true,
            'data' => $payments,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total
            ]
        ];
    }
    
    /**
     * Get payment statistics
     */
    public function getStats($userId) {
        $stats = $this->utilityModel->getStats($userId);
        
        return [
            'success' => true,
            'data' => $stats
        ];
    }
}
