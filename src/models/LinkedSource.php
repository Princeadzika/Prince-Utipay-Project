<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Linked Source Model
 * Handles bank accounts, mobile money, and card sources
 */
class LinkedSource {
    private $db;
    private $table = 'linked_sources';
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new linked source
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} 
                (user_id, source_type, nickname, bank_name, account_number, account_holder, 
                 routing_number, swift_code, momo_network, momo_phone, card_last4, card_brand, 
                 card_exp_month, card_exp_year, currency, country, is_verified, is_active) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['user_id'],
            $data['source_type'],
            $data['nickname'] ?? null,
            $data['bank_name'] ?? null,
            $data['account_number'] ?? null,
            $data['account_holder'] ?? null,
            $data['routing_number'] ?? null,
            $data['swift_code'] ?? null,
            $data['momo_network'] ?? null,
            $data['momo_phone'] ?? null,
            $data['card_last4'] ?? null,
            $data['card_brand'] ?? null,
            $data['card_exp_month'] ?? null,
            $data['card_exp_year'] ?? null,
            $data['currency'] ?? 'USD',
            $data['country'] ?? null,
            $data['is_verified'] ?? false,
            $data['is_active'] ?? true
        ];
        
        try {
            $this->db->execute($sql, $params);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Linked source creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find source by ID
     */
    public function findById($id, $user_id = null) {
        if ($user_id) {
            $sql = "SELECT * FROM {$this->table} WHERE id = ? AND user_id = ? LIMIT 1";
            return $this->db->fetchOne($sql, [$id, $user_id]);
        } else {
            $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
            return $this->db->fetchOne($sql, [$id]);
        }
    }
    
    /**
     * Get user sources by type
     */
    public function getUserSources($user_id, $source_type = null, $active_only = true) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $params = [$user_id];
        
        if ($source_type) {
            $sql .= " AND source_type = ?";
            $params[] = $source_type;
        }
        
        if ($active_only) {
            $sql .= " AND is_active = 1";
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Update source
     */
    public function update($id, $user_id, $data) {
        $allowed = ['nickname', 'is_verified', 'is_active'];
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowed)) {
                $fields[] = "{$key} = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $values[] = $user_id;
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ? AND user_id = ?";
        
        try {
            $this->db->execute($sql, $values);
            return true;
        } catch (Exception $e) {
            error_log("Linked source update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete (deactivate) source
     */
    public function delete($id, $user_id) {
        $sql = "UPDATE {$this->table} SET is_active = 0 WHERE id = ? AND user_id = ?";
        
        try {
            $this->db->execute($sql, [$id, $user_id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Verify source
     */
    public function verify($id, $user_id) {
        $sql = "UPDATE {$this->table} SET is_verified = 1 WHERE id = ? AND user_id = ?";
        
        try {
            $this->db->execute($sql, [$id, $user_id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Count user sources
     */
    public function countUserSources($user_id, $source_type = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ? AND is_active = 1";
        $params = [$user_id];
        
        if ($source_type) {
            $sql .= " AND source_type = ?";
            $params[] = $source_type;
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result['count'] ?? 0;
    }
}
