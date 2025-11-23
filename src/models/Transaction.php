<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Transaction Model
 * Handles all financial transactions
 */
class Transaction {
    private $db;
    private $table = 'transactions';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new transaction
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (user_id, transaction_type, category, amount, currency, fee, exchange_fee, 
                 total_amount, status, payment_method, reference_id, description, metadata) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['user_id'],
            $data['transaction_type'],
            $data['category'] ?? null,
            $data['amount'],
            $data['currency'] ?? 'USD',
            $data['fee'] ?? 0,
            $data['exchange_fee'] ?? 0,
            $data['total_amount'],
            $data['status'] ?? 'pending',
            $data['payment_method'] ?? null,
            $data['reference_id'] ?? $this->generateReferenceId(),
            $data['description'] ?? null,
            isset($data['metadata']) ? json_encode($data['metadata']) : null
        ];
        
        try {
            $this->db->execute($sql, $params);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Transaction creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate unique reference ID
     */
    private function generateReferenceId() {
        return 'TXN' . strtoupper(uniqid() . substr(md5(microtime()), 0, 6));
    }
    
    /**
     * Find transaction by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Find transaction by reference ID
     */
    public function findByReference($reference_id) {
        $sql = "SELECT * FROM {$this->table} WHERE reference_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$reference_id]);
    }
    
    /**
     * Update transaction status
     */
    public function updateStatus($id, $status) {
        $completed_at = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
        $sql = "UPDATE {$this->table} SET status = ?, completed_at = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";

        try {
            $this->db->execute($sql, [$status, $completed_at, $id]);

            // Log status change
            $this->logStatusChange($id, $status);

            // Notifications policy
            require_once __DIR__ . '/../helpers/Notifier.php';
            if ($status === 'processing') {
                Notifier::notifyTransactionStatus($id, ['email' => true, 'sms' => false]);
            } elseif (in_array($status, ['completed', 'failed'])) {
                // Keep existing SMS behavior
                $this->sendSMSNotification($id, $status);
                // Also send email without duplicating SMS
                Notifier::notifyTransactionStatus($id, ['email' => true, 'sms' => false]);
            }

            return true;
        } catch (Exception $e) {
            error_log('[Transaction::updateStatus] Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Send SMS notification for transaction status change
     */
    private function sendSMSNotification($transaction_id, $new_status) {
        try {
            require_once __DIR__ . '/../helpers/SMS.php';
            require_once __DIR__ . '/../models/User.php';
            require_once __DIR__ . '/../models/Setting.php';
            
            // Check if SMS notifications are enabled
            $setting = new Setting();
            $smsEnabled = $setting->get('sms_notifications_enabled');
            if ($smsEnabled !== '1') {
                return; // SMS disabled
            }
            
            // Get transaction details
            $transaction = $this->findById($transaction_id);
            if (!$transaction) return;
            
            // Get user phone number
            $userModel = new User();
            $user = $userModel->findById($transaction['user_id']);
            if (!$user || empty($user['phone'])) {
                error_log("SMS: No phone number for user {$transaction['user_id']}");
                return;
            }
            
            // Only send SMS for specific status changes
            if (!in_array($new_status, ['completed', 'failed'])) {
                return;
            }
            
            // Format and send SMS
            $sms = new SMS();
            $userName = $user['full_name'] ?? '';
            $message = SMS::formatTransactionMessage($transaction, $userName);
            $result = $sms->send($user['phone'], $message);
            
            if ($result['success']) {
                error_log("SMS sent to {$user['phone']} for transaction {$transaction_id}");
            } else {
                error_log("SMS failed for transaction {$transaction_id}: {$result['message']}");
            }
            
        } catch (Exception $e) {
            error_log("SMS notification error: " . $e->getMessage());
        }
    }
    
    /**
     * Log status change
     */
    private function logStatusChange($transaction_id, $new_status, $message = null) {
        $sql = "INSERT INTO transaction_logs (transaction_id, status_to, message, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?)";
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        try {
            $this->db->execute($sql, [$transaction_id, $new_status, $message, $ip, $user_agent]);
        } catch (Exception $e) {
            error_log("Log error: " . $e->getMessage());
        }
    }
    
    /**
     * Get user transactions with pagination
     */
    public function getUserTransactions($user_id, $limit = 50, $offset = 0, $filters = []) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $params = [$user_id];
        
        // Add filters
        if (!empty($filters['type'])) {
            $sql .= " AND transaction_type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND created_at >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND created_at <= ?";
            $params[] = $filters['date_to'];
        }
        
        // Important: avoid binding placeholders for LIMIT/OFFSET when emulation is disabled
        $limit = max(1, (int)$limit);
        $offset = max(0, (int)$offset);
        $sql .= " ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get transaction stats for user
     */
    public function getUserStats($user_id) {
        $sql = "SELECT 
                    COUNT(*) as total_transactions,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
                    SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END) as total_volume,
                    currency
                FROM {$this->table} 
                WHERE user_id = ?
                GROUP BY currency";
        
        return $this->db->fetchAll($sql, [$user_id]);
    }
    
    /**
     * Get all transactions (admin)
     */
    public function getAll($limit = 100, $offset = 0, $filters = []) {
        $sql = "SELECT t.*, u.email, u.full_name 
                FROM {$this->table} t 
                LEFT JOIN users u ON t.user_id = u.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['status'])) {
            $sql .= " AND t.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['type'])) {
            $sql .= " AND t.transaction_type = ?";
            $params[] = $filters['type'];
        }
        
        $limit = max(1, (int)$limit);
        $offset = max(0, (int)$offset);
        $sql .= " ORDER BY t.created_at DESC LIMIT {$limit} OFFSET {$offset}";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Count transactions
     */
    public function count($user_id = null) {
        if ($user_id) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ?";
            $result = $this->db->fetchOne($sql, [$user_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM {$this->table}";
            $result = $this->db->fetchOne($sql);
        }
        
        return $result['count'] ?? 0;
    }
}
