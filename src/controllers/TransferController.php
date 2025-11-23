<?php
require_once __DIR__ . '/../models/Transaction.php';
require_once __DIR__ . '/../models/Transfer.php';
require_once __DIR__ . '/../models/LinkedSource.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/FeeCalculator.php';
require_once __DIR__ . '/../helpers/CurrencyConverter.php';
require_once __DIR__ . '/../helpers/Auth.php';
require_once __DIR__ . '/../helpers/Notifier.php';

/**
 * Transfer Controller
 * Handles money transfers (bank, mobile money, crypto)
 */
class TransferController {
    
    private $transactionModel;
    private $transferModel;
    private $sourceModel;
    
    public function __construct() {
        $this->transactionModel = new Transaction();
        $this->transferModel = new Transfer();
        $this->sourceModel = new LinkedSource();
    }
    
    /**
     * Process bank transfer
     */
    public function processBankTransfer($data) {
        $errors = [];
        
        // Validate fields
        $amount = Validator::amount($data['amount'] ?? 0);
        if (!$amount) {
            $errors['amount'] = 'Invalid amount';
        }
        
        $recipientName = Validator::sanitizeString($data['recipient_name'] ?? '');
        if (empty($recipientName)) {
            $errors['recipient_name'] = 'Recipient name is required';
        }
        
        $accountNumber = Validator::accountNumber($data['account_number'] ?? '');
        if (!$accountNumber) {
            $errors['account_number'] = 'Invalid account number';
        }
        
        $bankName = Validator::sanitizeString($data['bank_name'] ?? '');
        if (empty($bankName)) {
            $errors['bank_name'] = 'Bank name is required';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        $userId = Auth::id();
        if (!$userId) {
            return ['success' => false, 'error' => 'User not authenticated'];
        }
        
        // Calculate fees
        $sourceCurrency = $data['source_currency'] ?? 'USD';
        $recipientCurrency = $data['recipient_currency'] ?? 'USD';
        
        $processingFee = FeeCalculator::bankFee($amount, $sourceCurrency);
        $exchangeFee = FeeCalculator::exchangeFee($amount, $sourceCurrency, $recipientCurrency);
        $exchangeRate = CurrencyConverter::getRate($sourceCurrency, $recipientCurrency);
        $totalAmount = $amount + $processingFee + $exchangeFee;
        
        // Create transaction
        $transactionData = [
            'user_id' => $userId,
            'transaction_type' => 'transfer',
            'category' => 'bank',
            'amount' => $amount,
            'currency' => $sourceCurrency,
            'fee' => $processingFee,
            'exchange_fee' => $exchangeFee,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => 'bank',
            'description' => 'Bank transfer to ' . $recipientName
        ];
        
        try {
            $transactionId = $this->transactionModel->create($transactionData);
            
            if (!$transactionId) {
                return ['success' => false, 'error' => 'Failed to create transaction'];
            }
            
            // Create transfer record
            $transferData = [
                'transaction_id' => $transactionId,
                'user_id' => $userId,
                'transfer_type' => 'bank',
                'source_id' => $data['source_id'] ?? null,
                'recipient_name' => $recipientName,
                'recipient_account' => $accountNumber,
                'recipient_bank' => $bankName,
                'recipient_country' => $data['recipient_country'] ?? null,
                'amount' => $amount,
                'source_currency' => $sourceCurrency,
                'recipient_currency' => $recipientCurrency,
                'exchange_rate' => $exchangeRate,
                'note' => $data['note'] ?? null,
                'status' => 'pending'
            ];
            
            $transferId = $this->transferModel->create($transferData);
            
            if (!$transferId) {
                return ['success' => false, 'error' => 'Failed to create transfer'];
            }
            
            // Process transfer
            $this->transactionModel->updateStatus($transactionId, 'processing');
            
            // In production, integrate with banking API
            // For now, mark as completed
            $this->transactionModel->updateStatus($transactionId, 'completed');
            $this->transferModel->updateStatus($transferId, 'completed');

            // Notifications are sent inside Transaction::updateStatus
            
            return [
                'success' => true,
                'message' => 'Transfer processed successfully',
                'transaction_id' => $transactionId,
                'transfer_id' => $transferId,
                'amount' => $amount,
                'fee' => $processingFee,
                'exchange_fee' => $exchangeFee,
                'total' => $totalAmount
            ];
            
        } catch (Exception $e) {
            error_log("Bank transfer error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Transfer processing failed'];
        }
    }
    
    /**
     * Process mobile money transfer
     */
    public function processMobileMoneyTransfer($data) {
        $errors = [];
        
        $amount = Validator::amount($data['amount'] ?? 0);
        if (!$amount) {
            $errors['amount'] = 'Invalid amount';
        }
        
        $recipientName = Validator::sanitizeString($data['recipient_name'] ?? '');
        if (empty($recipientName)) {
            $errors['recipient_name'] = 'Recipient name is required';
        }
        
        $recipientPhone = Validator::phone($data['recipient_phone'] ?? '');
        if (!$recipientPhone) {
            $errors['recipient_phone'] = 'Invalid phone number';
        }
        
        $network = Validator::sanitizeString($data['network'] ?? '');
        if (empty($network)) {
            $errors['network'] = 'Network is required';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        $userId = Auth::id();
        if (!$userId) {
            return ['success' => false, 'error' => 'User not authenticated'];
        }
        
        $sourceCurrency = $data['source_currency'] ?? 'USD';
        $recipientCurrency = $data['recipient_currency'] ?? 'USD';
        
        $processingFee = FeeCalculator::momoFee($amount, $sourceCurrency);
        $exchangeFee = FeeCalculator::exchangeFee($amount, $sourceCurrency, $recipientCurrency);
        $exchangeRate = CurrencyConverter::getRate($sourceCurrency, $recipientCurrency);
        $totalAmount = $amount + $processingFee + $exchangeFee;
        
        $transactionData = [
            'user_id' => $userId,
            'transaction_type' => 'transfer',
            'category' => 'mobile_money',
            'amount' => $amount,
            'currency' => $sourceCurrency,
            'fee' => $processingFee,
            'exchange_fee' => $exchangeFee,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => 'momo',
            'description' => 'Mobile money transfer to ' . $recipientName
        ];
        
        try {
            $transactionId = $this->transactionModel->create($transactionData);
            
            $transferData = [
                'transaction_id' => $transactionId,
                'user_id' => $userId,
                'transfer_type' => 'momo',
                'source_id' => $data['source_id'] ?? null,
                'recipient_name' => $recipientName,
                'recipient_phone' => $recipientPhone,
                'recipient_network' => $network,
                'recipient_country' => $data['recipient_country'] ?? null,
                'amount' => $amount,
                'source_currency' => $sourceCurrency,
                'recipient_currency' => $recipientCurrency,
                'exchange_rate' => $exchangeRate,
                'note' => $data['note'] ?? null,
                'status' => 'pending'
            ];
            
            $transferId = $this->transferModel->create($transferData);
            
            $this->transactionModel->updateStatus($transactionId, 'processing');
            $this->transactionModel->updateStatus($transactionId, 'completed');
            $this->transferModel->updateStatus($transferId, 'completed');

            // Notifications are sent inside Transaction::updateStatus
            
            return [
                'success' => true,
                'message' => 'Mobile money transfer processed successfully',
                'transaction_id' => $transactionId,
                'transfer_id' => $transferId,
                'amount' => $amount,
                'total' => $totalAmount
            ];
            
        } catch (Exception $e) {
            error_log("Mobile money transfer error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Transfer processing failed'];
        }
    }
    
    /**
     * Process crypto wallet transfer
     */
    public function processCryptoTransfer($data) {
        $errors = [];
        
        $amount = Validator::amount($data['amount'] ?? 0);
        if (!$amount) {
            $errors['amount'] = 'Invalid amount';
        }
        
        $walletAddress = Validator::walletAddress($data['wallet_address'] ?? '', $data['crypto_currency'] ?? null);
        if (!$walletAddress) {
            $errors['wallet_address'] = 'Invalid wallet address';
        }
        
        $cryptoCurrency = Validator::currency($data['crypto_currency'] ?? '');
        if (!$cryptoCurrency) {
            $errors['crypto_currency'] = 'Invalid cryptocurrency';
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        $userId = Auth::id();
        if (!$userId) {
            return ['success' => false, 'error' => 'User not authenticated'];
        }
        
        $sourceCurrency = $data['source_currency'] ?? 'USD';
        $network = $data['network'] ?? 'Ethereum';
        
        $processingFee = FeeCalculator::cryptoFee($amount, $network);
        $exchangeFee = FeeCalculator::exchangeFee($amount, $sourceCurrency, $cryptoCurrency);
        $exchangeRate = CurrencyConverter::getRate($sourceCurrency, $cryptoCurrency);
        $totalAmount = $amount + $processingFee + $exchangeFee;
        
        $transactionData = [
            'user_id' => $userId,
            'transaction_type' => 'transfer',
            'category' => 'crypto',
            'amount' => $amount,
            'currency' => $sourceCurrency,
            'fee' => $processingFee,
            'exchange_fee' => $exchangeFee,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => 'crypto',
            'description' => 'Crypto transfer'
        ];
        
        try {
            $transactionId = $this->transactionModel->create($transactionData);
            
            $transferData = [
                'transaction_id' => $transactionId,
                'user_id' => $userId,
                'transfer_type' => 'crypto',
                'source_id' => $data['source_id'] ?? null,
                'recipient_name' => 'Crypto Wallet',
                'recipient_wallet_address' => $walletAddress,
                'recipient_network' => $network,
                'amount' => $amount,
                'source_currency' => $sourceCurrency,
                'recipient_currency' => $cryptoCurrency,
                'exchange_rate' => $exchangeRate,
                'note' => $data['note'] ?? null,
                'status' => 'pending'
            ];
            
            $transferId = $this->transferModel->create($transferData);
            
            $this->transactionModel->updateStatus($transactionId, 'processing');
            $this->transactionModel->updateStatus($transactionId, 'completed');
            $this->transferModel->updateStatus($transferId, 'completed');

            // Notifications are sent inside Transaction::updateStatus
            
            return [
                'success' => true,
                'message' => 'Crypto transfer processed successfully',
                'transaction_id' => $transactionId,
                'transfer_id' => $transferId,
                'amount' => $amount,
                'total' => $totalAmount
            ];
            
        } catch (Exception $e) {
            error_log("Crypto transfer error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Transfer processing failed'];
        }
    }
    
    /**
     * Get user transfer history
     */
    public function getTransferHistory($userId, $page = 1, $perPage = 20) {
        $offset = ($page - 1) * $perPage;
        $transfers = $this->transferModel->getUserTransfers($userId, $perPage, $offset);
        
        return [
            'success' => true,
            'data' => $transfers
        ];
    }
}
