<?php
class Booking extends Model {

    protected string $table          = 'bookings';
    protected array  $encryptedFields = ['customer_name', 'customer_phone'];

    const BOOKING_HOURS = 72;

    // Create a new booking 

    public function createBooking(array $data): int {
        $product = new Product();
        $prod    = $product->find((int) $data['product_id']);

        if (!$prod) {
            throw new RuntimeException('Product not found.');
        }
        if ($prod['quantity'] < $data['quantity']) {
            throw new RuntimeException('Not enough stock available. Only ' . $prod['quantity'] . ' unit(s) left.');
        }

        $existing = $this->findOne([
            'user_id'    => $data['user_id'],
            'product_id' => $data['product_id'],
            'status'     => 'pending',
        ]);
        if ($existing) {
            throw new RuntimeException('You already have an active booking for this product.');
        }

        $this->db->beginTransaction();
        try {
            $product->decreaseStock((int) $data['product_id'], (int) $data['quantity']);
            $data['expires_at'] = date('Y-m-d H:i:s', strtotime('+' . self::BOOKING_HOURS . ' hours'));
            $data['status']     = 'pending';
            $id = $this->create($data);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    //  Cancel a booking (return stock) 

    public function cancelBooking(int $bookingId, int $userId): bool {
        $booking = $this->find($bookingId);

        if (!$booking) throw new RuntimeException('Booking not found.');
        if ($booking['status'] !== 'pending') throw new RuntimeException('This booking cannot be cancelled.');

        // Only the owner or admin can cancel
        $user    = (new User())->find($userId);  // ← U kubwa (User sio user)
        $isAdmin = $user && $user['role'] === 'admin';

        if ($booking['user_id'] !== $userId && !$isAdmin) {
            throw new RuntimeException('You do not have permission to cancel this booking.');
        }
        // ← bracket ya ziada iliondolewa hapa

        $this->db->beginTransaction();
        try {
            (new Product())->increaseStock((int) $booking['product_id'], (int) $booking['quantity']);
            $this->update($bookingId, ['status' => 'cancelled']);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    //  Expire all overdue pending bookings 

    public function expireOldBookings(): void {
        $sql  = "SELECT * FROM {$this->table}
                 WHERE status = 'pending' AND expires_at < NOW()";
        $rows = $this->db->query($sql, [])->fetchAll();

        foreach ($rows as $booking) {
            $this->db->beginTransaction();
            try {
                (new Product())->increaseStock((int) $booking['product_id'], (int) $booking['quantity']);
                $this->update((int) $booking['id'], ['status' => 'expired']);
                $this->db->commit();
            } catch (Throwable $e) {
                $this->db->rollBack();
            }
        }
    }

    // Get bookings for a specific user 

    public function getByUser(int $userId): array {
        $sql  = "SELECT b.*, p.name AS product_name, p.sku, p.image, p.selling_price
                 FROM {$this->table} b
                 JOIN products p ON b.product_id = p.id
                 WHERE b.user_id = ?
                 ORDER BY b.created_at DESC";
        $rows = $this->db->query($sql, [$userId])->fetchAll();
        return $this->decryptRows($rows);
    }

    //  Get all bookings (admin) 

    public function getAllWithDetails(): array {
        $sql  = "SELECT b.*, p.name AS product_name, p.sku, p.selling_price, u.username
                 FROM {$this->table} b
                 JOIN products p ON b.product_id = p.id
                 JOIN users u    ON b.user_id    = u.id
                 ORDER BY b.created_at DESC";
        $rows = $this->db->query($sql, [])->fetchAll();
        return $this->decryptRows($rows);
    }

    //  Time remaining helpers 

    public static function hoursRemaining(string $expiresAt): float {
        $diff = strtotime($expiresAt) - time();
        return max(0, round($diff / 3600, 1));
    }

    public static function timeRemainingLabel(string $expiresAt): string {
        $secs = strtotime($expiresAt) - time();
        if ($secs <= 0) return 'Expired';
        $h = floor($secs / 3600);
        $m = floor(($secs % 3600) / 60);
        return "{$h}h {$m}m remaining";
    }
}