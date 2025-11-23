<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Scheduled Bill Model
 * Handles CRUD operations for scheduled bill payments
 */
class ScheduledBill {
    private $db;
    private $table = 'scheduled_bills';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Create a new scheduled bill
     */
    public function create(int $userId, array $data) {
        $sql = "INSERT INTO {$this->table} 
                (user_id, source_id, bill_type, bill_label, amount, currency, recurrence, schedule_date,
                 schedule_time, scheduled_at, next_run_at, status, metadata, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

        $metadata = $this->encodeMetadata($data['metadata'] ?? []);
        $params = [
            $userId,
            $data['source_id'] ?? null,
            $data['bill_type'],
            $data['bill_label'] ?? null,
            $data['amount'],
            $data['currency'] ?? 'GHS',
            $data['recurrence'] ?? 'once',
            $data['schedule_date'],
            $data['schedule_time'],
            $data['scheduled_at'],
            $data['next_run_at'],
            $data['status'] ?? 'scheduled',
            $metadata
        ];

        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }

    /**
     * Update an existing scheduled bill
     */
    public function update(int $id, int $userId, array $data) {
        $sql = "UPDATE {$this->table}
                SET source_id = ?, bill_type = ?, bill_label = ?, amount = ?, currency = ?, recurrence = ?,
                    schedule_date = ?, schedule_time = ?, scheduled_at = ?, next_run_at = ?, status = ?,
                    metadata = ?, updated_at = NOW()
                WHERE id = ? AND user_id = ?";

        $metadata = $this->encodeMetadata($data['metadata'] ?? []);
        $params = [
            $data['source_id'] ?? null,
            $data['bill_type'],
            $data['bill_label'] ?? null,
            $data['amount'],
            $data['currency'] ?? 'GHS',
            $data['recurrence'] ?? 'once',
            $data['schedule_date'],
            $data['schedule_time'],
            $data['scheduled_at'],
            $data['next_run_at'],
            $data['status'] ?? 'scheduled',
            $metadata,
            $id,
            $userId
        ];

        $result = $this->db->execute($sql, $params);
        return $result->rowCount() > 0;
    }

    /**
     * Cancel (soft delete) a scheduled bill
     */
    public function cancel(int $id, int $userId) {
        $sql = "UPDATE {$this->table}
                SET status = 'cancelled', cancelled_at = NOW(), updated_at = NOW()
                WHERE id = ? AND user_id = ? AND status != 'cancelled'";

        $result = $this->db->execute($sql, [$id, $userId]);
        return $result->rowCount() > 0;
    }

    /**
     * Get scheduled bills for a user
     */
    public function listForUser(int $userId, array $filters = []) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $params = [$userId];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['recurrence'])) {
            $sql .= " AND recurrence = ?";
            $params[] = $filters['recurrence'];
        }

        $sql .= " ORDER BY next_run_at ASC";

        $rows = $this->db->fetchAll($sql, $params);
        return array_map([$this, 'mapRow'], $rows);
    }

    /**
     * Find a specific scheduled bill for a user
     */
    public function findForUser(int $id, int $userId) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? AND user_id = ? LIMIT 1";
        $row = $this->db->fetchOne($sql, [$id, $userId]);
        return $row ? $this->mapRow($row) : null;
    }

    /**
     * Map DB row to API-friendly structure
     */
    private function mapRow(array $row) {
        $row['amount'] = (float)$row['amount'];
        if (array_key_exists('source_id', $row)) {
            $row['source_id'] = $row['source_id'] !== null ? (int)$row['source_id'] : null;
        }
        $row['metadata'] = $this->decodeMetadata($row['metadata'] ?? null);
        $row['scheduled_at'] = $this->formatDate($row['scheduled_at']);
        $row['next_run_at'] = $this->formatDate($row['next_run_at']);
        $row['created_at'] = $this->formatDate($row['created_at']);
        $row['updated_at'] = $this->formatDate($row['updated_at']);
        if (isset($row['cancelled_at'])) {
            $row['cancelled_at'] = $this->formatDate($row['cancelled_at']);
        }
        if (isset($row['last_run_at'])) {
            $row['last_run_at'] = $this->formatDate($row['last_run_at']);
        }
        return $row;
    }

    private function encodeMetadata($metadata) {
        if (empty($metadata)) {
            return null;
        }
        return json_encode($metadata, JSON_UNESCAPED_UNICODE);
    }

    private function decodeMetadata($metadata) {
        if (!$metadata) {
            return [];
        }
        $decoded = json_decode($metadata, true);
        return is_array($decoded) ? $decoded : [];
    }

    private function formatDate($value) {
        if (!$value) {
            return null;
        }
        $dt = new DateTime($value);
        return $dt->format(DateTime::ATOM);
    }
}
