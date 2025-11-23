<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Admin Model
 * Handles admin authentication and management
 */
class Admin {
    private $db;
    private $table = 'admins';
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->ensureTableExists();
    }
    
    /**
     * Ensure admins table exists
     */
    private function ensureTableExists() {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table} (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) UNIQUE NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(255) NOT NULL,
            role ENUM('super_admin', 'admin', 'manager', 'support') DEFAULT 'admin',
            status ENUM('active', 'suspended', 'pending') DEFAULT 'active',
            permissions JSON,
            last_login TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_username (username),
            INDEX idx_email (email),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $this->db->execute($sql);
        } catch (Exception $e) {
            error_log("Admin table creation error: " . $e->getMessage());
        }
    }
    
    /**
     * Create new admin
     */
    public function create($username, $email, $password, $fullName, $role = 'admin') {
        $sql = "INSERT INTO {$this->table} (username, email, password_hash, full_name, role) 
                VALUES (?, ?, ?, ?, ?)";
        
        $password_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        
        try {
            $this->db->execute($sql, [$username, $email, $password_hash, $fullName, $role]);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Admin creation error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find admin by username
     */
    public function findByUsername($username) {
        $sql = "SELECT * FROM {$this->table} WHERE username = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$username]);
    }
    
    /**
     * Find admin by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$email]);
    }
    
    /**
     * Find admin by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Verify admin credentials
     */
    public function verifyCredentials($usernameOrEmail, $password) {
        // Try username first
        $admin = $this->findByUsername($usernameOrEmail);
        
        // If not found, try email
        if (!$admin) {
            $admin = $this->findByEmail($usernameOrEmail);
        }
        
        if (!$admin) {
            return false;
        }
        
        if (password_verify($password, $admin['password_hash'])) {
            return $admin;
        }
        
        return false;
    }
    
    /**
     * Update admin profile
     */
    public function update($id, $data) {
        $allowed = ['full_name', 'email', 'role', 'status'];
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
            error_log("Admin update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update password
     */
    public function updatePassword($id, $newPassword) {
        $password_hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $sql = "UPDATE {$this->table} SET password_hash = ? WHERE id = ?";
        
        try {
            $this->db->execute($sql, [$password_hash, $id]);
            return true;
        } catch (Exception $e) {
            error_log("Password update error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update last login time
     */
    public function updateLastLogin($id) {
        $sql = "UPDATE {$this->table} SET last_login = CURRENT_TIMESTAMP WHERE id = ?";
        try {
            $this->db->execute($sql, [$id]);
        } catch (Exception $e) {
            error_log("Last login update error: " . $e->getMessage());
        }
    }
    
    /**
     * Check if username exists
     */
    public function usernameExists($username) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE username = ?";
        $result = $this->db->fetchOne($sql, [$username]);
        return $result['count'] > 0;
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
     * Get all admins
     */
    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT id, username, email, full_name, role, status, last_login, created_at 
                FROM {$this->table} 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }
    
    /**
     * Count total admins
     */
    public function count() {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $result = $this->db->fetchOne($sql);
        return $result['count'] ?? 0;
    }
    
    /**
     * Delete admin
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        try {
            $this->db->execute($sql, [$id]);
            return true;
        } catch (Exception $e) {
            error_log("Admin delete error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update permissions
     */
    public function updatePermissions($id, $permissions) {
        $sql = "UPDATE {$this->table} SET permissions = ? WHERE id = ?";
        try {
            $this->db->execute($sql, [json_encode($permissions), $id]);
            return true;
        } catch (Exception $e) {
            error_log("Permissions update error: " . $e->getMessage());
            return false;
        }
    }
}
