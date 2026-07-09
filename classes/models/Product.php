<?php
/**
 * Product Model (OOP: Inheritance, Encapsulation)
 * Manages inventory products.
 * Encrypted field: supplier_name (sensitive supplier info)
 */
class Product extends Model {

    protected string $table = 'products';
    protected array $encryptedFields = ['supplier_name'];

    //Search with category filter

    public function search(string $keyword, string $category = ''): array {
        $sql    = "SELECT * FROM {$this->table}
                   WHERE (name LIKE ? OR description LIKE ? OR sku LIKE ?)";
        $params = ["%$keyword%", "%$keyword%", "%$keyword%"];

        if ($category !== '') {
            $sql    .= " AND category_id = ?";
            $params[] = $category;
        }
        $sql .= " ORDER BY name ASC";

        $rows = $this->db->query($sql, $params)->fetchAll();
        return $this->decryptRows($rows);
    }

    //  Paginated list 

    public function getPaginated(int $limit, int $offset, string $category = ''): array {
        $sql    = "SELECT p.*, c.name AS category_name
                   FROM {$this->table} p
                   LEFT JOIN categories c ON p.category_id = c.id";
        $params = [];

        if ($category !== '') {
            $sql    .= " WHERE p.category_id = ?";
            $params[] = $category;
        }
        $sql .= " ORDER BY p.name ASC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $rows = $this->db->query($sql, $params)->fetchAll();
        return $this->decryptRows($rows);
    }

    //  Low-stock alert 
    public function getLowStock(int $threshold = 10): array {
        $sql  = "SELECT p.*, c.name AS category_name
                 FROM {$this->table} p
                 LEFT JOIN categories c ON p.category_id = c.id
                 WHERE p.quantity <= ?
                 ORDER BY p.quantity ASC";
        $rows = $this->db->query($sql, [$threshold])->fetchAll();
        return $this->decryptRows($rows);
    }

    // Adjust stock (for sales) 
    public function decreaseStock(int $productId, int $qty): bool {
        $sql  = "UPDATE {$this->table}
                 SET quantity = quantity - ?
                 WHERE id = ? AND quantity >= ?";
        $stmt = $this->db->query($sql, [$qty, $productId, $qty]);
        return $stmt->rowCount() > 0;
    }

    public function increaseStock(int $productId, int $qty): bool {
        $sql = "UPDATE {$this->table}
                SET quantity = quantity + ?
                WHERE id = ?";
        $this->db->query($sql, [$qty, $productId]);
        return true;
    }

    // With joined category name 
    public function findWithCategory(int $id): array|false {
        $sql = "SELECT p.*, c.name AS category_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = ?";
        $row = $this->db->query($sql, [$id])->fetch();
        return $row ? $this->decryptRow($row) : false;
    }
}
