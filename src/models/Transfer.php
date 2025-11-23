<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Transfer Model
 * Handles money transfers (bank, mobile money, crypto)
 */
class Transfer {
    private $db;
    private $table = 'transfers';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new transfer
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (transaction_id, user_id, transfer_type, source_id, recipient_name, 
                 recipient_account, recipient_phone, recipient_wallet_address, 
                 recipient_network, recipient_bank, recipient_country, amount, 
                 source_currency, recipient_currency, exchange_rate, note, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['transaction_id'],
            $data['user_id'],
            $data['transfer_type'],
            $data['source_id'] ?? null,
            $data['recipient_name'],
            $data['recipient_account'] ?? null,
            $data['recipient_phone'] ?? null,
            $data['recipient_wallet_address'] ?? null,
            $data['recipient_network'] ?? null,
            $data['recipient_bank'] ?? null,
            $data['recipient_country'] ?? null,
            $data['amount'],
            $data['source_currency'] ?? 'USD',
            $data['recipient_currency'] ?? 'USD',
            $data['exchange_rate'] ?? 1.0,
            $data['note'] ?? null,
            $data['status'] ?? 'pending'
        ];
        
        try {
            $this->db->execute($sql, $params);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Transfer creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find transfer by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Find transfer by transaction ID
     */
    public function findByTransactionId($transaction_id) {
        $sql = "SELECT * FROM {$this->table} WHERE transaction_id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$transaction_id]);
    }
    
    /**
     * Update transfer status
     */
    public function updateStatus($id, $status) {
        $completed_at = ($status === 'completed') ? date('Y-m-d H:i:s') : null;
        
        $sql = "UPDATE {$this->table} SET status = ?, completed_at = ? WHERE id = ?";
        
        try {
            $this->db->execute($sql, [$status, $completed_at, $id]);
            return true;
        } catch (Exception $e) {
            error_log("Transfer status update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user transfers with pagination
     */
    public function getUserTransfers($user_id, $limit = 50, $offset = 0, $filters = []) {
        $sql = "SELECT t.*, tr.reference_id, tr.created_at as transaction_date 
                FROM {$this->table} t 
                LEFT JOIN transactions tr ON t.transaction_id = tr.id 
                WHERE t.user_id = ?";
        $params = [$user_id];
        
        if (!empty($filters['type'])) {
            $sql .= " AND t.transfer_type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND t.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY t.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get transfer statistics
     */
    public function getStats($user_id) {
        $sql = "SELECT 
                    transfer_type,
                    COUNT(*) as count,
                    SUM(amount) as total_amount,
                    source_currency
                FROM {$this->table} 
                WHERE user_id = ? AND status = 'completed'
                GROUP BY transfer_type, source_currency";
        
        return $this->db->fetchAll($sql, [$user_id]);
    }
    
    /**
     * Get all transfers (admin)
     */
    public function getAll($limit = 100, $offset = 0, $filters = []) {
        $sql = "SELECT t.*, u.email, u.full_name, tr.reference_id 
                FROM {$this->table} t 
                LEFT JOIN users u ON t.user_id = u.id 
                LEFT JOIN transactions tr ON t.transaction_id = tr.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($filters['type'])) {
            $sql .= " AND t.transfer_type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND t.status = ?";
            $params[] = $filters['status'];
        }
        
        $sql .= " ORDER BY t.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->db->fetchAll($sql, $params);
    }
}
