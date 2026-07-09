<?php
/**
 * Model — Abstract base class (OOP: Abstraction + Encapsulation)
 * All concrete models extend this class and inherit generic CRUD operations.
 * Child classes only need to declare $table (and optionally $encryptedFields).
 */
abstract class Model {

    public Database $db;
    protected string   $table      = '';
    protected string   $primaryKey = 'id';

    /** Fields that must be AES-256 encrypted before being written to DB */
    protected array $encryptedFields = [];

    protected EncryptionHelper $enc;

    public function __construct() {
        $this->db  = Database::getInstance();
        $this->enc = new EncryptionHelper();
    }

    // Read 

    public function findAll(array $conditions = [], string $orderBy = '', string $limit = ''): array {
        [$sql, $params] = $this->buildSelect($conditions, $orderBy, $limit);
        $rows = $this->db->query($sql, $params)->fetchAll();
        return $this->decryptRows($rows);
    }

    public function find(int $id): array|false {
        $sql  = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $row  = $this->db->query($sql, [$id])->fetch();
        return $row ? $this->decryptRow($row) : false;
    }

    public function findOne(array $conditions = []): array|false {
        [$sql, $params] = $this->buildSelect($conditions, '', '1');
        $row = $this->db->query($sql, $params)->fetch();
        return $row ? $this->decryptRow($row) : false;
    }

    public function count(array $conditions = []): int {
        $sql    = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            [$whereClause, $params] = $this->buildWhere($conditions);
            $sql .= " WHERE $whereClause";
        }

        $result = $this->db->query($sql, $params)->fetch();
        return (int) $result['total'];
    }

    // Write 

    public function create(array $data): int {
        $data   = $this->encryptRow($data);
        $fields = array_keys($data);
        $ph     = implode(', ', array_fill(0, count($fields), '?'));
        $sql    = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES ($ph)";
        $this->db->query($sql, array_values($data));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $data   = $this->encryptRow($data);
        $set    = implode(', ', array_map(fn($f) => "$f = ?", array_keys($data)));
        $params = [...array_values($data), $id];
        $sql    = "UPDATE {$this->table} SET $set WHERE {$this->primaryKey} = ?";
        $this->db->query($sql, $params);
        return true;
    }

    public function delete(int $id): bool {
        $this->db->query("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id]);
        return true;
    }

    // Encryption helpers

    protected function encryptRow(array $data): array {
        return $this->enc->encryptFields($data, $this->encryptedFields);
    }

    protected function decryptRow(array $row): array {
        return $this->enc->decryptFields($row, $this->encryptedFields);
    }

    protected function decryptRows(array $rows): array {
        return $this->enc->decryptRows($rows, $this->encryptedFields);
    }

    //  SQL builder helpers 

    private function buildWhere(array $conditions): array {
        $parts  = [];
        $params = [];
        foreach ($conditions as $key => $value) {
            $parts[]  = "$key = ?";
            $params[] = $value;
        }
        return [implode(' AND ', $parts), $params];
    }

    private function buildSelect(array $conditions, string $orderBy, string $limit): array {
        $sql    = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            [$where, $params] = $this->buildWhere($conditions);
            $sql .= " WHERE $where";
        }
        if ($orderBy) $sql .= " ORDER BY $orderBy";
        if ($limit)   $sql .= " LIMIT $limit";

        return [$sql, $params];
    }
}
