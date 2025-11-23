<?php
require_once __DIR__ . '/../config/database.php';

/**
 * User Model
 * Handles user authentication and management
 */
class User {
    private $db;
    private $table = 'users';
    
    public $id;
    public $email;
    public $full_name;
    public $phone;
    public $country;
    public $status;
    public $created_at;
    public $updated_at;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new user
     */
    public function create($email, $password, $full_name, $phone = null, $country = null) {
        $sql = "INSERT INTO {$this->table} (email, password_hash, full_name, phone, country) 
                VALUES (?, ?, ?, ?, ?)";
        
        $password_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        try {
            $this->db->execute($sql, [$email, $password_hash, $full_name, $phone, $country]);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("User creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$email]);
    }
    
    /**
     * Find user by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Verify user password
     */
    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        if (password_verify($password, $user['password_hash'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Update user profile
     */
    public function update($id, $data) {
        $allowed = ['full_name', 'phone', 'country'];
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
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        
        try {
            $this->db->execute($sql, $values);
            return true;
        } catch (Exception $e) {
            error_log("User update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update user status
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET status = ? WHERE id = ?";
        
        try {
            $this->db->execute($sql, [$status, $id]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = ?";
        $result = $this->db->fetchOne($sql, [$email]);
        return $result['count'] > 0;
    }
    
    /**
     * Get all users with pagination
     */
    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT id, email, full_name, phone, country, status, created_at 
                FROM {$this->table} 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Count total users
     */
    public function count() {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }

    /**
     * Delete a user (cascades to related tables via FK constraints)
     */
    public function delete($id) {
        try {
            $this->db->beginTransaction();
            $sql = "DELETE FROM {$this->table} WHERE id = ?";
            $stmt = $this->db->execute($sql, [$id]);
            $rows = $stmt->rowCount();
            $this->db->commit();
            return $rows > 0;
        } catch (Exception $e) {
            error_log('User delete error: '.$e->getMessage());
            try { $this->db->rollback(); } catch (Exception $e2) {}
            return false;
        }
    }
}
