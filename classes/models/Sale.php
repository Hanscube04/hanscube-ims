<?php
/**
 * Sale Model (OOP: Inheritance, Encapsulation)
 * Manages sales transactions.
 * Encrypted fields: customer_name, customer_phone
 */
class Sale extends Model {

    protected string $table          = 'sales';
    protected array  $encryptedFields = ['customer_name', 'customer_phone'];

    //  Create a full sale with items (transactional) 
    public function createSale(array $saleData, array $items): int {
        $product = new Product();

        $this->db->beginTransaction();
        try {
            $saleId = $this->create($saleData);

            foreach ($items as $item) {
                $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, subtotal)
                        VALUES (?, ?, ?, ?, ?)";
                $this->db->query($sql, [
                    $saleId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['unit_price'],
                    $item['subtotal'],
                ]);

                if (!$product->decreaseStock($item['product_id'], $item['quantity'])) {
                    throw new RuntimeException("Insufficient stock for product ID {$item['product_id']}.");
                }
            }

            $this->db->commit();
            return $saleId;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Get single sale with its line items 
    public function getWithItems(int $saleId): array|false {
        $sale = $this->find($saleId);
        if (!$sale) return false;

        $sql   = "SELECT si.*, p.name AS product_name, p.sku
                  FROM sale_items si
                  JOIN products p ON si.product_id = p.id
                  WHERE si.sale_id = ?";
        $items = $this->db->query($sql, [$saleId])->fetchAll();

        $sale['items'] = $items;
        return $sale;
    }

    // Recent sales list (admin - all) 

    public function getRecent(int $limit = 10): array {
        $sql  = "SELECT s.*, u.username AS cashier
                 FROM {$this->table} s
                 JOIN users u ON s.user_id = u.id
                 ORDER BY s.sale_date DESC
                 LIMIT ?";
        $rows = $this->db->query($sql, [$limit])->fetchAll();
        return $this->decryptRows($rows);
    }

    //  Recent sales kwa user mmoja 

    public function getRecentByUser(int $limit, int $userId): array {
        $sql  = "SELECT s.*, u.username AS cashier
                 FROM {$this->table} s
                 JOIN users u ON s.user_id = u.id
                 WHERE s.user_id = ?
                 ORDER BY s.sale_date DESC
                 LIMIT ?";
        $rows = $this->db->query($sql, [$userId, $limit])->fetchAll();
        return $this->decryptRows($rows);
    }

    // Daily summary (admin - system yote) 

    public function getDailySummary(string $date): array {
        $sql = "SELECT
                    COUNT(*)          AS total_transactions,
                    SUM(total_amount) AS total_revenue
                FROM {$this->table}
                WHERE DATE(sale_date) = ?";
        return $this->db->query($sql, [$date])->fetch() ?: [];
    }

    //  Daily summary kwa user mmoja 

    public function getDailySummaryByUser(string $date, int $userId): array {
        $sql = "SELECT
                    COUNT(*)                       AS total_transactions,
                    COALESCE(SUM(total_amount), 0) AS total_revenue
                FROM {$this->table}
                WHERE DATE(sale_date) = ?
                AND user_id = ?";
        $row = $this->db->query($sql, [$date, $userId])->fetch();
        return $row ?: ['total_transactions' => 0, 'total_revenue' => 0];
    }

    //  Day-by-day breakdown for a given month 

    public function getMonthlySummary(int $year, int $month): array {
        $sql = "SELECT
                    DAY(sale_date)    AS day,
                    COUNT(*)          AS transactions,
                    SUM(total_amount) AS revenue
                FROM {$this->table}
                WHERE YEAR(sale_date) = ? AND MONTH(sale_date) = ?
                GROUP BY DAY(sale_date)
                ORDER BY day";
        return $this->db->query($sql, [$year, $month])->fetchAll();
    }

    //  Top selling products (all time) 

    public function getTopProducts(int $limit = 5): array {
        $sql = "SELECT p.name, p.sku, p.image,
                    SUM(si.quantity) AS total_sold,
                    SUM(si.subtotal) AS total_revenue
                FROM sale_items si
                JOIN products p ON si.product_id = p.id
                GROUP BY si.product_id
                ORDER BY total_sold DESC
                LIMIT ?";
        return $this->db->query($sql, [$limit])->fetchAll();
    }

    //  Profit & Loss breakdown per product for a given month 

    public function getProfitLoss(int $year, int $month): array {
        $sql = "SELECT
                    p.name,
                    p.sku,
                    SUM(si.quantity)                                  AS qty_sold,
                    SUM(si.quantity * p.buying_price)                 AS total_cost,
                    SUM(si.subtotal)                                  AS total_revenue,
                    SUM(si.subtotal - (si.quantity * p.buying_price)) AS profit
                FROM sale_items si
                JOIN products p ON si.product_id = p.id
                JOIN sales s    ON si.sale_id    = s.id
                WHERE YEAR(s.sale_date) = ? AND MONTH(s.sale_date) = ?
                GROUP BY si.product_id
                ORDER BY profit DESC";
        return $this->db->query($sql, [$year, $month])->fetchAll();
    }

    // Monthly revenue for all 12 months of a year 
    public function getYearlyTrend(int $year): array {
        $sql = "SELECT
                    MONTH(sale_date)  AS month,
                    COUNT(*)          AS transactions,
                    SUM(total_amount) AS revenue
                FROM {$this->table}
                WHERE YEAR(sale_date) = ?
                GROUP BY MONTH(sale_date)
                ORDER BY month";
        return $this->db->query($sql, [$year])->fetchAll();
    }

    // Best performing month of the year

    public function getBestMonth(int $year): array|false {
        $sql = "SELECT
                    MONTH(sale_date)  AS month,
                    SUM(total_amount) AS revenue
                FROM {$this->table}
                WHERE YEAR(sale_date) = ?
                GROUP BY MONTH(sale_date)
                ORDER BY revenue DESC
                LIMIT 1";
        return $this->db->query($sql, [$year])->fetch();
    }

    //  All-time business totals

    public function getAllTimeTotals(): array {
        $sql = "SELECT
                    COUNT(*)                       AS total_sales,
                    COALESCE(SUM(total_amount), 0) AS total_revenue,
                    COALESCE(AVG(total_amount), 0) AS avg_order_value,
                    MIN(sale_date)                 AS first_sale,
                    MAX(sale_date)                 AS last_sale
                FROM {$this->table}";
        return $this->db->query($sql, [])->fetch() ?: [];
    }

    // Payment method breakdown for a given month

    public function getPaymentBreakdown(int $year, int $month): array {
        $sql = "SELECT
                    payment_method,
                    COUNT(*)          AS count,
                    SUM(total_amount) AS total
                FROM {$this->table}
                WHERE YEAR(sale_date) = ? AND MONTH(sale_date) = ?
                GROUP BY payment_method
                ORDER BY total DESC";
        return $this->db->query($sql, [$year, $month])->fetchAll();
    }

    //  Revenue for a specific month 

    public function getMonthRevenue(int $year, int $month): float {
        $sql = "SELECT COALESCE(SUM(total_amount), 0) AS total
                FROM {$this->table}
                WHERE YEAR(sale_date) = ? AND MONTH(sale_date) = ?";
        $row = $this->db->query($sql, [$year, $month])->fetch();
        return (float) ($row['total'] ?? 0);
    }
}