<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Utility Payment Model
 * Handles utility bill payments
 */
class UtilityPayment {
    private $db;
    private $table = 'utility_payments';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new utility payment
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (transaction_id, user_id, utility_type, utility_name, account_number, 
                 meter_number, amount, currency, status, due_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['transaction_id'],
            $data['user_id'],
            $data['utility_type'],
            $data['utility_name'],
            $data['account_number'] ?? null,
            $data['meter_number'] ?? null,
            $data['amount'],
            $data['currency'] ?? 'USD',
            $data['status'] ?? 'pending',
            $data['due_date'] ?? null
        ];
        
        try {
            $this->db->execute($sql, $params);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Utility payment creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find utility payment by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Find by transaction ID
     */
    public function findByTransactionId($transaction_id) {
        $sql = "SELECT * FROM {$this->table} WHERE transaction_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$transaction_id]);
    }
    
    /**
     * Update payment status
     */
    public function updateStatus($id, $status) {
        $payment_date = ($status === 'paid') ? date('Y-m-d H:i:s') : null;
        
        $sql = "UPDATE {$this->table} SET status = ?, payment_date = ? WHERE id = ?";
        
        try {
            $this->db->execute($sql, [$status, $payment_date, $id]);
            return true;
        } catch (Exception $e) {
            error_log("Utility payment status update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user utility payments with pagination
     */
    public function getUserPayments($user_id, $limit = 50, $offset = 0, $filters = []) {
        $sql = "SELECT up.*, t.reference_id, t.payment_method, t.created_at as transaction_date 
                FROM {$this->table} up 
                LEFT JOIN transactions t ON up.transaction_id = t.id 
                WHERE up.user_id = ?";
        $params = [$user_id];
        
        if (!empty($filters['utility_type'])) {
            $sql .= " AND up.utility_type = ?";
            $params[] = $filters['utility_type'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND up.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY up.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get utility payment statistics
     */
    public function getStats($user_id) {
        $sql = "SELECT 
                    utility_type,
                    COUNT(*) as count,
                    SUM(amount) as total_amount,
                    currency
                FROM {$this->table} 
                WHERE user_id = ? AND status = 'paid'
                GROUP BY utility_type, currency";
        
        return $this->db->fetchAll($sql, [$user_id]);
    }
    
    /**
     * Get pending payments
     */
    public function getPendingPayments($user_id) {
        $sql = "SELECT up.*, t.reference_id 
                FROM {$this->table} up 
                LEFT JOIN transactions t ON up.transaction_id = t.id 
                WHERE up.user_id = ? AND up.status = 'pending' 
                ORDER BY up.due_date ASC, up.created_at DESC";
        
        return $this->db->fetchAll($sql, [$user_id]);
    }
    
    /**
     * Get all utility payments (admin)
     */
    public function getAll($limit = 100, $offset = 0, $filters = []) {
        $sql = "SELECT up.*, u.email, u.full_name, t.reference_id 
                FROM {$this->table} up 
                LEFT JOIN users u ON up.user_id = u.id 
                LEFT JOIN transactions t ON up.transaction_id = t.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['utility_type'])) {
            $sql .= " AND up.utility_type = ?";
            $params[] = $filters['utility_type'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND up.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY up.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
}
