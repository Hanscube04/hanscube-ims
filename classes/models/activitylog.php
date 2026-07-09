<?php
/**
 * ActivityLog Model (OOP: Inheritance, Encapsulation)
 * Tracks all admin actions in the system.
 */
class ActivityLog extends Model {

    protected string $table = 'activity_logs';

    // Log a new activity 

    public function log(
        int    $userId,
        string $username,
        string $action,
        string $module,
        string $description
    ): void {
        $this->create([
            'user_id'     => $userId,
            'username'    => $username,
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ]);
    }

    //  Get all logs (paginated)

    public function getAllLogs(int $limit = 50, int $offset = 0): array {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?";
        return $this->db->query($sql, [$limit, $offset])->fetchAll();
    }

    //  Get logs by module 

    public function getByModule(string $module): array {
        $sql = "SELECT * FROM {$this->table}
                WHERE module = ?
                ORDER BY created_at DESC";
        return $this->db->query($sql, [$module])->fetchAll();
    }

    // Get logs by user 

    public function getByUser(int $userId): array {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = ?
                ORDER BY created_at DESC";
        return $this->db->query($sql, [$userId])->fetchAll();
    }

    //  Search logs 

    public function search(string $keyword): array {
        $sql = "SELECT * FROM {$this->table}
                WHERE username LIKE ?
                OR module LIKE ?
                OR description LIKE ?
                OR action LIKE ?
                ORDER BY created_at DESC";
        $kw  = '%' . $keyword . '%';
        return $this->db->query($sql, [$kw, $kw, $kw, $kw])->fetchAll();
    }

    // Count all logs 

    public function countAll(): int {
        return $this->count();
    }
}