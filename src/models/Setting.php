<?php
require_once __DIR__ . '/../config/database.php';

class Setting {
    private $db;
    private $table = 'settings';

    public function __construct() { $this->db = Database::getInstance(); }

    // Ensure table exists (simple migration helper)
    public function ensureTable() {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table} (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) UNIQUE NOT NULL,
            value TEXT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->execute($sql);
    }

    public function set($name, $value) {
        $this->ensureTable();
        $exists = $this->get($name);
        if ($exists !== null) {
            $sql = "UPDATE {$this->table} SET value = ? WHERE name = ?";
            $this->db->execute($sql, [$value, $name]);
        } else {
            $sql = "INSERT INTO {$this->table} (name, value) VALUES (?, ?)";
            $this->db->execute($sql, [$name, $value]);
        }
        return true;
    }

    public function get($name) {
        $this->ensureTable();
        $sql = "SELECT value FROM {$this->table} WHERE name = ? LIMIT 1";
        $row = $this->db->fetchOne($sql, [$name]);
        return $row ? $row['value'] : null;
    }

    public function getMany(array $names) {
        $this->ensureTable();
        if(empty($names)) return [];
        $placeholders = rtrim(str_repeat('?,', count($names)), ',');
        $sql = "SELECT name, value FROM {$this->table} WHERE name IN ($placeholders)";
        $rows = $this->db->fetchAll($sql, $names);
        $map = [];
        foreach($rows as $r){ $map[$r['name']] = $r['value']; }
        return $map;
    }
}
